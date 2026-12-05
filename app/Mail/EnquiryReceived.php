<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Notification sent to the business when someone submits the contact or quote form.
 * Replying to the email goes straight to the person who enquired.
 */
class EnquiryReceived extends Mailable
{
    /**
     * @param  array{mode: string, name: string, email: string, phone: string, service: string, device_type: string, device_model: string, message: string, budget: string, timeline: string}  $enquiry
     */
    public function __construct(
        public array $enquiry,
        public string $serviceLabel,
    ) {}

    public function envelope(): Envelope
    {
        $kind = $this->enquiry['mode'] === 'quote' ? 'Quote request' : 'New enquiry';
        $name = trim((string) preg_replace('/\s+/', ' ', $this->enquiry['name']));

        return new Envelope(
            replyTo: [new Address($this->enquiry['email'], $name)],
            subject: "{$kind}: {$this->serviceLabel} ({$name})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.enquiry',
            text: 'emails.enquiry-text',
        );
    }
}
