<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class ArticlePublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Article $article
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '['.config('app.brand').'] '.__('messages.articles_page.new_article_subject', ['title' => Str::limit($this->article->title, 50)]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.article-published',
        );
    }
}
