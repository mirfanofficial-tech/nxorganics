<?php
namespace App\Mail;

use App\Models\Order;
use App\Support\MailSettings;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderPlacedMail extends Mailable
{
    public function __construct(public Order $order, public array $settings, public bool $forAdmin = false) {}

    private function vars(): array
    {
        return [
            'order_number' => $this->order->order_number,
            'total' => number_format($this->order->total),
            'customer_name' => $this->order->customer_name,
            'site_name' => $this->settings['site_name'] ?? config('app.name'),
        ];
    }

    public function envelope(): Envelope
    {
        $tpl = $this->forAdmin ? $this->settings['mail_admin_subject'] : $this->settings['mail_customer_subject'];
        $env = new Envelope(subject: MailSettings::fill((string) $tpl, $this->vars()));
        if ($this->forAdmin && filled($this->order->customer_email)) {
            $env->replyTo($this->order->customer_email, $this->order->customer_name);
        } elseif (!$this->forAdmin && filled($this->settings['email'] ?? '')) {
            $env->replyTo($this->settings['email']);
        }
        return $env;
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order', with: [
            'order' => $this->order->loadMissing('items'),
            'settings' => $this->settings,
            'forAdmin' => $this->forAdmin,
            'intro' => MailSettings::fill((string) ($this->settings['mail_customer_intro'] ?? ''), $this->vars()),
        ]);
    }
}
