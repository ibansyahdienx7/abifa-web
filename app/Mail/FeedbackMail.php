<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeedbackMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $subjectLine,
        public string $description,
        public string $priority,
        public string $ticketNumber,
        public array $uploadedFiles = [],
        public array $ccRecipients = [],
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Feedback #' . $this->ticketNumber . '] ' . $this->subjectLine,
            replyTo: [$this->senderEmail],
            cc: $this->ccRecipients,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.feedback',
        );
    }

    /**
     * Attach uploaded files to the email.
     */
    public function attachments(): array
    {
        $result = [];
        foreach ($this->uploadedFiles as $file) {
            $path = $file['path'] ?? null;
            $filename = $file['filename'] ?? 'attachment';
            if (!$path) {
                continue;
            }
            $fullPath = storage_path('app/public/' . $path);
            if (file_exists($fullPath)) {
                $result[] = Attachment::fromPath($fullPath)->as($filename);
            }
        }
        return $result;
    }
}
