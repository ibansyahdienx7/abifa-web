<?php

namespace App\Observers;

use App\Mail\ArticlePublishedMail;
use App\Models\Article;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Mail;

class ArticleObserver
{
    public function created(Article $article): void
    {
        $this->notifyIfPublished($article);
    }

    public function updated(Article $article): void
    {
        if (! $article->wasChanged('published_at')) {
            return;
        }
        $this->notifyIfPublished($article);
    }

    protected function notifyIfPublished(Article $article): void
    {
        if (! $article->published_at || $article->published_at->isFuture()) {
            return;
        }

        $emails = Testimonial::query()
            ->distinct()
            ->pluck('email')
            ->filter()
            ->unique();

        foreach ($emails as $email) {
            Mail::to($email)->send(new ArticlePublishedMail($article));
        }
    }
}
