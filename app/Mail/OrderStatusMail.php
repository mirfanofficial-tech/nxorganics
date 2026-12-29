<?php
namespace App\Mail;

use App\Models\Order;
use App\Support\MailSettings;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderStatusMail extends Mailable
{
    public function __construct(public Order $order, public array $settings) {}

    private function vars(): array
    {
        return [
            'order_number' => $this->order->order_number,
            'total' => number_format($this->order->total),
            'customer_name' => $this->order->customer_name,
            'site_name' => $this->settings['site_name'] ?? config('app.name'),
            'status' => ucfirst($this->order->status),
        ];
    }

    public function envelope(): Envelope
    {
        $env = new Envelope(subject: MailSettings::fill((string) $this->settings['mail_status_subject'], $this->vars()));
        if (filled($this->settings['email'] ?? '')) $env->replyTo($this->settings['email']);
        return $env;
    }

    public function content(): Content
    {
        $steps = ['pending' => 'Received', 'confirmed' => 'Confirmed', 'packed' => 'Packed', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
        return new Content(view: 'emails.status', with: [
            'order' => $this->order->loadMissing('items'),
            'settings' => $this->settings,
            'statusText' => MailSettings::fill((string) ($this->settings['mail_msg_'.$this->order->status] ?? ''), $this->vars()),
            'steps' => $steps,
            'stepIndex' => array_search($this->order->status, array_keys($steps)),
        ]);
    }
}
