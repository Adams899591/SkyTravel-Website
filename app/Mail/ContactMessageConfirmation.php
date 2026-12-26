<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageConfirmation extends Mailable
{
    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $topic,
        public string $body,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We received your message - SkyTravel');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-confirmation');
    }
}
