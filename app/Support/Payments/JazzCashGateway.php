<?php
namespace App\Support\Payments;

use Illuminate\Support\Facades\Http;

/** JazzCash "Hosted Checkout" (page redirection). The customer pays on JazzCash's page with a mobile account or card. */
class JazzCashGateway
{
    private const URLS = [
        'sandbox' => 'https://sandbox.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/',
        'live' => 'https://payments.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/',
    ];

    public static function endpoint(array $cred): string
    {
        return config('payments.jazzcash_url') ?: self::URLS[$cred['mode']];
    }

    /** New unique transaction reference (JazzCash allows up to 20 characters). */
    public static function newRef(): string
    {
        return 'T'.now('Asia/Karachi')->format('YmdHis').random_int(100, 999);
    }

    /** HMAC-SHA256 over "<salt>&<values sorted by field name>", keyed with the integrity salt (empty values skipped). */
    public static function hash(array $fields, string $salt): string
    {
        unset($fields['pp_SecureHash']);
        ksort($fields, SORT_STRING);
        $str = $salt;
        foreach ($fields as $v) if ($v !== '' && $v !== null) $str .= '&'.$v;
        return strtoupper(hash_hmac('sha256', $str, $salt));
    }

    /** The signed form the customer's browser is sent to JazzCash with. */
    public static function request(array $cred, string $ref, float $amount, string $billRef, string $description, string $returnUrl): array
    {
        $now = now('Asia/Karachi');
        $f = [
            'pp_Version' => '1.1', 'pp_TxnType' => '', 'pp_Language' => 'EN',
            'pp_MerchantID' => $cred['merchant_id'], 'pp_SubMerchantID' => '', 'pp_Password' => $cred['password'],
            'pp_BankID' => 'TBANK', 'pp_ProductID' => 'RETL', 'pp_TxnRefNo' => $ref,
            'pp_Amount' => (string) (int) round($amount * 100), 'pp_TxnCurrency' => 'PKR',
            'pp_TxnDateTime' => $now->format('YmdHis'), 'pp_TxnExpiryDateTime' => $now->copy()->addDay()->format('YmdHis'),
            'pp_BillReference' => preg_replace('/[^A-Za-z0-9]/', '', $billRef),
            'pp_Description' => preg_replace('/[^A-Za-z0-9 ]/', '', $description),
            'pp_ReturnURL' => $returnUrl,
            'ppmpf_1' => '1', 'ppmpf_2' => '2', 'ppmpf_3' => '3', 'ppmpf_4' => '4', 'ppmpf_5' => '5',
        ];
        $f['pp_SecureHash'] = self::hash($f, $cred['salt']);
        return ['url' => self::endpoint($cred), 'method' => 'POST', 'fields' => $f];
    }

    /** Read JazzCash's answer. Only trust it when the signature matches. */
    public static function parse(array $cred, array $in): array
    {
        $signed = array_filter($in, fn ($k) => str_starts_with($k, 'pp'), ARRAY_FILTER_USE_KEY);
        $given = strtoupper((string) ($in['pp_SecureHash'] ?? ''));
        $valid = $given !== '' && hash_equals(self::hash($signed, $cred['salt']), $given);
        return [
            'valid' => $valid,
            'ok' => $valid && ($in['pp_ResponseCode'] ?? '') === '000',
            'ref' => (string) ($in['pp_TxnRefNo'] ?? ''),
            'bill' => (string) ($in['pp_BillReference'] ?? ''),
            'amount' => isset($in['pp_Amount']) ? ((float) $in['pp_Amount']) / 100 : null,
            'code' => (string) ($in['pp_ResponseCode'] ?? ''),
            'message' => $valid ? (string) ($in['pp_ResponseMessage'] ?? 'Payment was not completed.') : 'The payment response could not be verified.',
        ];
    }

    /** Quick sanity check of the saved settings: signing works and the gateway answers. Does not prove the keys are right. */
    public static function check(array $cred): array
    {
        $req = self::request($cred, self::newRef(), 10, 'CHECK', 'Settings check', url('/payment/jazzcash/return'));
        if (!hash_equals($req['fields']['pp_SecureHash'], self::hash($req['fields'], $cred['salt']))) return [false, 'Could not sign a request with these settings.'];
        // Customers' browsers talk to JazzCash directly, so this server not reaching it is only a note, not an error.
        $note = '';
        try {
            $r = Http::timeout(8)->get(self::endpoint($cred));
            $note = $r->status() < 500 ? ' JazzCash ('.$cred['mode'].') is reachable from this server.' : ' JazzCash answered with HTTP '.$r->status().'.';
        } catch (\Throwable $e) {
            $note = ' (This server could not reach JazzCash to double-check - customers\' browsers connect directly, so this is usually fine.)';
        }
        return [true, 'Keys are filled in and signing works.'.$note.' Now run the test payment to prove the keys are accepted.'];
    }
}
