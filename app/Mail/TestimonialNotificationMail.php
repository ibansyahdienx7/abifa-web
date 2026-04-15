<?php

namespace App\Mail;

use App\Models\Testimonial;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestimonialNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Testimonial $testimonial
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Testimonial] ' . $this->testimonial->name . ' - ' . $this->testimonial->rating . '/5 stars',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.testimonial',
        );
    }
}
