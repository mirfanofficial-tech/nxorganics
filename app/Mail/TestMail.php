<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TestMail extends Mailable
{
    public function envelope(): Envelope { return new Envelope(subject: 'Test email - your email settings work'); }
    public function content(): Content { return new Content(htmlString: '<p style="font-family:Arial,sans-serif">This is a test email sent from your website admin panel. Your email settings are working.</p>'); }
}
