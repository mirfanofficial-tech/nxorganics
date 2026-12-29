<?php
namespace App\Support;

use App\Mail\OrderPlacedMail;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class OrderNotifier
{
    /** Email the customer and the admin. Never throws: a mail problem must not break checkout. */
    public static function send(Order $order): void
    {
        $s = Setting::merged();
        MailSettings::apply($s);

        if (($s['mail_notify_customer'] ?? 'yes') !== 'no' && filled($order->customer_email)) {
            self::deliver($order->customer_email, new OrderPlacedMail($order, $s, false));
        }
        if (($s['mail_notify_admin'] ?? 'yes') !== 'no') {
            $to = collect(preg_split('/[\s,;]+/', (string) ($s['admin_notify_email'] ?: $s['email']), -1, PREG_SPLIT_NO_EMPTY))
                ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))->values()->all();
            if ($to) self::deliver($to, new OrderPlacedMail($order, $s, true));
        }
    }

    private static function deliver($to, $mailable): void
    {
        try {
            Mail::to($to)->send($mailable);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
