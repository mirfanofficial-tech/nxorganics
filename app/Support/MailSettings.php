<?php
namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

/** Applies the email configuration saved in the admin panel on top of the .env defaults. */
class MailSettings
{
    public static function password(): ?string
    {
        $enc = Setting::get('mail_password_enc');
        if (!$enc) return null;
        try { return Crypt::decryptString($enc); } catch (\Throwable $e) { return null; }
    }

    public static function apply(array $s): void
    {
        $mailer = $s['mail_mailer'] ?? 'env';
        if ($mailer !== 'env') {
            if ($mailer === 'smtp' && filled($s['mail_host'] ?? '')) {
                $enc = $s['mail_encryption'] ?? 'tls';
                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.host' => $s['mail_host'],
                    'mail.mailers.smtp.port' => (int) ($s['mail_port'] ?: 587),
                    'mail.mailers.smtp.username' => $s['mail_username'] ?: null,
                    'mail.mailers.smtp.password' => self::password(),
                    // implicit TLS (port 465) = smtps; "tls"/none = plain smtp (STARTTLS is negotiated automatically)
                    'mail.mailers.smtp.scheme' => $enc === 'ssl' ? 'smtps' : 'smtp',
                    'mail.mailers.smtp.timeout' => 15,
                ]);
                if ($enc === 'none') config(['mail.mailers.smtp.auto_tls' => false]);
            } elseif (in_array($mailer, ['sendmail', 'log'], true)) {
                config(['mail.default' => $mailer]);
            }
        }
        if (filled($s['mail_from_address'] ?? '')) {
            config(['mail.from.address' => $s['mail_from_address'], 'mail.from.name' => ($s['mail_from_name'] ?: ($s['site_name'] ?? config('app.name')))]);
        } elseif (filled($s['mail_from_name'] ?? '')) {
            config(['mail.from.name' => $s['mail_from_name']]);
        }
    }

    public static function fill(string $text, array $vars): string
    {
        return strtr($text, collect($vars)->mapWithKeys(fn ($v, $k) => ['{'.$k.'}' => $v])->all());
    }
}
