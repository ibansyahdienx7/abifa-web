<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeedbackConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $senderName,
        public string $subjectLine,
        public string $ticketNumber,
        public array $ccRecipients = [],
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[' . config('app.brand') . '] ' . __('messages.feedback.confirmation_subject') . ' #' . $this->ticketNumber,
            cc: $this->ccRecipients,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.feedback-confirmation',
        );
    }
}
