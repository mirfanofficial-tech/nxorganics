<?php
namespace App\Support\Payments;

use Illuminate\Support\Facades\Http;

/** Easypaisa "Easypay" hosted checkout. The customer pays on Easypaisa's page; a second step confirms the result. */
class EasypaisaGateway
{
    private const BASE = ['sandbox' => 'https://easypaystg.easypaisa.com.pk/easypay/', 'live' => 'https://easypay.easypaisa.com.pk/easypay/'];

    private static function base(array $cred): string
    {
        return rtrim(config('payments.easypaisa_url') ?: self::BASE[$cred['mode']], '/').'/';
    }

    public static function newRef(): string
    {
        return 'E'.now('Asia/Karachi')->format('YmdHis').random_int(100, 999);
    }

    /** AES-ECB encrypted "k=v&k=v" string of the sorted, non-empty fields, keyed with the Hash Key. */
    public static function hash(array $fields, string $key): string
    {
        $fields = array_filter($fields, fn ($v) => $v !== '' && $v !== null);
        ksort($fields, SORT_STRING);
        $pairs = [];
        foreach ($fields as $k => $v) $pairs[] = $k.'='.$v;
        $cipher = 'aes-'.(strlen($key) * 8).'-ecb';
        return base64_encode((string) openssl_encrypt(implode('&', $pairs), $cipher, $key, OPENSSL_RAW_DATA));
    }

    public static function keyIsValid(string $key): bool
    {
        return in_array(strlen($key), [16, 24, 32], true);
    }

    public static function request(array $cred, string $ref, float $amount, string $returnUrl, string $paymentMethod = '', string $email = '', string $phone = ''): array
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($digits, '92')) $digits = '0'.substr($digits, 2);
        $f = [
            'storeId' => $cred['store_id'], 'amount' => number_format($amount, 1, '.', ''), 'postBackURL' => $returnUrl,
            'orderRefNum' => $ref, 'expiryDate' => now('Asia/Karachi')->addDay()->format('Ymd His'), 'autoRedirect' => '1',
            'paymentMethod' => $paymentMethod, 'emailAddr' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '',
            'mobileNum' => preg_match('/^03\d{9}$/', $digits) ? $digits : '',
        ];
        $f['merchantHashedReq'] = self::hash($f, $cred['hash_key']);
        return ['url' => self::base($cred).'Index.jsf', 'method' => 'POST', 'fields' => array_filter($f, fn ($v) => $v !== '')];
    }

    /**
     * Step 1 returns an auth_token (the browser must then be sent to Confirm.jsf); step 2 returns the result.
     * NOTE: Easypaisa's final browser return carries no signature, so a paid result is flagged "verify in portal".
     */
    public static function parse(array $cred, array $in, string $returnUrl): array
    {
        if (!empty($in['auth_token']) && !isset($in['status'])) {
            return ['confirm' => ['url' => self::base($cred).'Confirm.jsf', 'method' => 'POST', 'fields' => ['auth_token' => $in['auth_token'], 'postBackURL' => $returnUrl]]];
        }
        $status = (string) ($in['status'] ?? $in['responseCode'] ?? '');
        return [
            'valid' => $status !== '', 'ok' => $status === '0000',
            'ref' => (string) ($in['orderRefNumber'] ?? $in['orderRefNum'] ?? ''), 'amount' => null, 'code' => $status,
            'message' => (string) ($in['desc'] ?? $in['description'] ?? ($status === '0000' ? 'Paid' : 'Payment was not completed.')),
            'unsigned' => true,
        ];
    }

    public static function check(array $cred): array
    {
        if (!self::keyIsValid($cred['hash_key'])) return [false, 'The Hash Key must be exactly 16, 24 or 32 characters (it is '.strlen($cred['hash_key']).').'];
        $req = self::request($cred, self::newRef(), 10, url('/payment/easypaisa/return'));
        if (empty($req['fields']['merchantHashedReq'])) return [false, 'Could not encrypt a request with this Hash Key.'];
        // Customers' browsers talk to Easypaisa directly, so this server not reaching it is only a note, not an error.
        $note = '';
        try {
            $r = Http::timeout(8)->get(self::base($cred).'Index.jsf');
            $note = $r->status() < 500 ? ' Easypaisa ('.$cred['mode'].') is reachable from this server.' : ' Easypaisa answered with HTTP '.$r->status().'.';
        } catch (\Throwable $e) {
            $note = ' (This server could not reach Easypaisa to double-check - customers\' browsers connect directly, so this is usually fine.)';
        }
        return [true, 'Keys are filled in and signing works.'.$note.' Now run the test payment to prove the keys are accepted.'];
    }
}
