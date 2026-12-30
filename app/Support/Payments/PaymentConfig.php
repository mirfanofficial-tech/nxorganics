<?php
namespace App\Support\Payments;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

/**
 * Admin-managed payment method settings.
 *
 * Every method is stored as one JSON setting (pay_jazzcash, pay_easypaisa, ...). Secret values are encrypted
 * with the app key. An online method is only offered at checkout when it is enabled, complete AND verified;
 * "verified" is a signature of the current credentials, so changing any credential (or the sandbox/live mode)
 * automatically withdraws the method until it passes a test payment again.
 */
class PaymentConfig
{
    public const METHODS = ['jazzcash', 'easypaisa', 'card', 'manual', 'cod'];
    public const ONLINE = ['jazzcash', 'easypaisa', 'card'];

    private const DEFAULTS = [
        'jazzcash' => ['label' => 'JazzCash', 'description' => 'Pay securely with your JazzCash mobile account or card.', 'mode' => 'sandbox'],
        'easypaisa' => ['label' => 'Easypaisa', 'description' => 'Pay securely with your Easypaisa account.', 'mode' => 'sandbox'],
        'card' => ['label' => 'Credit / Debit Card', 'description' => 'Visa and Mastercard. You enter your card on the bank\'s secure page.', 'provider' => 'jazzcash'],
        'manual' => ['label' => 'Bank / Wallet Transfer', 'description' => 'Send the amount to our account and enter the transaction ID.', 'account_details' => '', 'instructions' => ''],
        'cod' => ['label' => 'Cash on Delivery', 'description' => 'Pay in cash to the courier at your doorstep. No advance payment needed.'],
    ];
    /** Fields stored encrypted (saved as <field>_enc). */
    public const SECRETS = ['jazzcash' => ['password', 'salt'], 'easypaisa' => ['hash_key']];
    private const REQUIRED = ['jazzcash' => ['merchant_id', 'password', 'salt'], 'easypaisa' => ['store_id', 'hash_key'], 'manual' => ['account_details']];

    public static function raw(string $m): array
    {
        $v = Setting::get('pay_'.$m, []);
        return is_array($v) ? $v : [];
    }

    /** Saved config merged over defaults (secrets stay encrypted). */
    public static function get(string $m): array
    {
        $c = self::raw($m) + (self::DEFAULTS[$m] ?? []);
        $c['enabled'] = array_key_exists('enabled', self::raw($m)) ? (bool) $c['enabled'] : $m === 'cod';
        foreach (['label', 'description'] as $k) if (!filled($c[$k] ?? null)) $c[$k] = self::DEFAULTS[$m][$k];
        return $c;
    }

    public static function label(?string $m): string
    {
        return $m && isset(self::DEFAULTS[$m]) ? self::get($m)['label'] : ($m ? ucfirst($m) : 'Cash on Delivery');
    }

    public static function secret(string $m, string $field): string
    {
        $enc = self::raw($m)[$field.'_enc'] ?? null;
        if (!$enc) return '';
        try { return Crypt::decryptString($enc); } catch (\Throwable) { return ''; }
    }

    public static function hasSecret(string $m, string $field): bool
    {
        return filled(self::raw($m)[$field.'_enc'] ?? null);
    }

    /** Save the public fields and any newly typed secrets; a blank secret keeps the stored one. */
    public static function save(string $m, array $public, array $secrets = []): void
    {
        $cfg = self::raw($m);
        foreach ($public as $k => $v) $cfg[$k] = is_string($v) ? trim($v) : $v;
        foreach ($secrets as $k => $v) if (filled($v)) $cfg[$k.'_enc'] = Crypt::encryptString(trim($v));
        Setting::set('pay_'.$m, json_encode($cfg));
        Setting::flush();
    }

    /** The online provider behind a method ('jazzcash' | 'easypaisa'), or null for manual / cod. */
    public static function gateway(string $m): ?string
    {
        if ($m === 'card') {
            $p = self::get('card')['provider'] ?? 'jazzcash';
            return in_array($p, ['jazzcash', 'easypaisa'], true) ? $p : 'jazzcash';
        }
        return in_array($m, ['jazzcash', 'easypaisa'], true) ? $m : null;
    }

    /** Decrypted credentials used to talk to the gateway. */
    public static function credentials(string $gateway): array
    {
        $c = self::get($gateway);
        $out = ['mode' => ($c['mode'] ?? 'sandbox') === 'live' ? 'live' : 'sandbox'];
        foreach (self::REQUIRED[$gateway] ?? [] as $f) {
            $out[$f] = in_array($f, self::SECRETS[$gateway] ?? [], true) ? self::secret($gateway, $f) : trim((string) ($c[$f] ?? ''));
        }
        return $out;
    }

    public static function mode(string $m): string
    {
        $g = self::gateway($m);
        return $g ? self::credentials($g)['mode'] : 'live';
    }

    /** All required credentials are filled in. */
    public static function complete(string $m): bool
    {
        if ($m === 'card') return self::complete(self::gateway('card'));
        if ($m === 'cod') return true;
        if ($m === 'manual') return filled(self::get('manual')['account_details'] ?? null);
        $creds = self::credentials($m);
        foreach (self::REQUIRED[$m] ?? [] as $f) if (!filled($creds[$f] ?? null)) return false;
        return true;
    }

    /** Fingerprint of the credentials + mode a test payment was run with. */
    public static function signature(string $m): string
    {
        $g = self::gateway($m);
        if (!$g) return 'n/a';
        $creds = self::credentials($g);
        ksort($creds);
        $base = $g.'|'.json_encode($creds).($m === 'card' ? '|card' : '');
        return hash_hmac('sha256', $base, (string) config('app.key'));
    }

    public static function isVerified(string $m): bool
    {
        if (in_array($m, ['cod', 'manual'], true)) return self::complete($m);
        return self::complete($m) && hash_equals(self::signature($m), (string) (self::raw($m)['verified_sig'] ?? ''));
    }

    public static function markVerified(string $m): void
    {
        $cfg = self::raw($m);
        $cfg['verified_sig'] = self::signature($m);
        $cfg['verified_at'] = now()->toDateTimeString();
        $cfg['last_error'] = null;
        Setting::set('pay_'.$m, json_encode($cfg));
        Setting::flush();
    }

    public static function markFailed(string $m, string $why): void
    {
        $cfg = self::raw($m);
        $cfg['last_error'] = mb_substr($why, 0, 300);
        $cfg['last_error_at'] = now()->toDateTimeString();
        Setting::set('pay_'.$m, json_encode($cfg));
        Setting::flush();
    }

    /** off | incomplete | untested | verified */
    public static function status(string $m): string
    {
        if (!self::get($m)['enabled']) return 'off';
        if (!self::complete($m)) return 'incomplete';
        return self::isVerified($m) ? 'verified' : 'untested';
    }

    public static function isOnline(?string $m): bool
    {
        return in_array($m, self::ONLINE, true);
    }

    /**
     * Methods a customer may choose right now, keyed by method. Sandbox methods are only offered to a
     * signed-in admin so they can rehearse the flow without real customers hitting a test gateway.
     * If nothing else is available, Cash on Delivery is always offered.
     */
    public static function available(): array
    {
        $out = [];
        foreach (self::METHODS as $m) {
            $c = self::get($m);
            if (!$c['enabled'] || !self::isVerified($m)) continue;
            if (self::isOnline($m) && self::mode($m) === 'sandbox' && !auth()->check()) continue;
            $out[$m] = $c;
        }
        return $out ?: ['cod' => self::get('cod')];
    }
}
