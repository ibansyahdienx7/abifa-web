<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Stichoza\GoogleTranslate\GoogleTranslate;
use App\Traits\MyHelper;

class ArticleController extends Controller
{
    use MyHelper;

    public function index(): View
    {
        $perPage = 4;
        $categorySlug = (string) request('category', '');
        $articlesQuery = Article::query()
            ->published()
            ->with(['category', 'attachments'])
            ->latest('published_at');
        if ($categorySlug !== '') {
            $articlesQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }
        $articles = $articlesQuery->paginate($perPage)->withQueryString();
        $paged = $articles->getCollection();

        $categories = ArticleCategory::query()
            ->whereHas('articles', fn ($q) => $q->published())
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $asideArticles = Article::query()
            ->published()
            ->with(['category', 'attachments'])
            ->latest('published_at')
            ->take(8)
            ->get();

        if (str_replace('_', '-', app()->getLocale()) === 'en') {
            foreach ($paged as $item) {
                $this->translateArticleForDisplay($item);
            }
            foreach ($asideArticles as $item) {
                $this->translateArticleForDisplay($item);
            }
            $this->translateCategoriesForDisplay($categories);
        }

        $baseUrl = rtrim(config('app.url'), '/');
        $seoArticlesListSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => __('messages.seo.articles_title'),
            'description' => \Illuminate\Support\Str::limit(__('messages.seo.articles_description'), 160),
            'url' => url()->current(),
            'numberOfItems' => $articles->total(),
            'itemListElement' => $paged->values()->map(function ($item, $index) use ($baseUrl, $articles) {
                $position = ($articles->currentPage() - 1) * $articles->perPage() + $index + 1;
                $url = $baseUrl.'/articles/'.$item->slug;
                $image = $this->getArticleImageUrl($item);

                return [
                    '@type' => 'ListItem',
                    'position' => $position,
                    'url' => $url,
                    'name' => $item->title,
                    'description' => \Illuminate\Support\Str::limit($item->excerpt ?? $item->title, 160),
                    'image' => $image,
                ];
            })->values()->all(),
        ];

        return view('layout.layout', [
            'currentRoute' => 'articles',
            'articleCategories' => $categories,
            'articles' => $articles,
            'asideArticles' => $asideArticles,
            'seoTitle' => __('messages.seo.articles_title').' | '.config('app.brand'),
            'seoDescription' => \Illuminate\Support\Str::limit(__('messages.seo.articles_description'), 155),
            // Canonical must not include query string and must follow app.url scheme/host.
            'canonicalUrl' => rtrim((string) config('app.url'), '/') . (request()->path() ? ('/' . ltrim(request()->path(), '/')) : ''),
            'seoArticlesListSchema' => $seoArticlesListSchema,
        ]);
    }

    public function like(Article $article, Request $request): RedirectResponse
    {
        $sessionId = $request->session()->getId();
        $cacheKey = 'liked_articles.' . $sessionId . '.' . $article->id;
        if (! cache()->get($cacheKey, false)) {
            $article->increment('likes_count');
            cache()->put($cacheKey, true, now()->addDays(365));
            $request->session()->put('liked_articles.' . $article->id, true);
        }

        return redirect()->back();
    }

    public function comment(Article $article, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['nullable', 'string', 'max:80'],
            'is_anonymous' => ['nullable', 'boolean'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $locale = str_replace('_', '-', app()->getLocale());
        $defaultName = $locale === 'en' ? 'Anonymous' : 'Anonim';
        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);
        $name = $isAnonymous ? $defaultName : trim((string) ($validated['author_name'] ?? ''));
        if (! $isAnonymous && $name === '') {
            return redirect()->back()->withErrors(['author_name' => $locale === 'en' ? 'Name is required unless Anonymous is checked.' : 'Nama wajib diisi jika tidak memilih Anonim.'])->withInput();
        }
        $body = trim((string) $validated['body']);

        $comment = ArticleComment::create([
            'article_id' => $article->id,
            'parent_id' => null,
            'user_id' => $isAnonymous ? null : Auth::id(),
            'author_name' => $name,
            'author_name_en' => $isAnonymous ? 'Anonymous' : $name,
            'body' => $body,
            'body_en' => $body,
        ]);

        $this->sendCommentNotification($article, $comment, 'New Comment');

        return redirect()->back();
    }

    public function reply(Article $article, ArticleComment $comment, Request $request): RedirectResponse
    {
        if ((int) $comment->article_id !== (int) $article->id) {
            abort(404);
        }

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $locale = str_replace('_', '-', app()->getLocale());
        $user = $request->user();

        $name = trim((string) ($validated['author_name'] ?? ''));
        if ($name === '') {
            return redirect()->back()->withErrors(['reply_author_name' => $locale === 'en' ? 'Name is required.' : 'Nama wajib diisi.'])->withInput();
        }

        $body = trim((string) $validated['body']);

        // For admin users, use their user_id. For regular users and guests, user_id is null
        $userId = null;
        if ($user && (string) ($user->rolecode ?? '') === '0001') {
            $userId = $user->id;
        }

        $reply = ArticleComment::create([
            'article_id' => $article->id,
            'parent_id' => $comment->id,
            'user_id' => $userId,
            'author_name' => $name,
            'author_name_en' => $name,
            'body' => $body,
            'body_en' => $body,
        ]);

        $this->sendCommentNotification($article, $reply, 'New Reply');

        return redirect()->back()->with('success', $locale === 'en' ? 'Reply posted successfully.' : 'Balasan berhasil dikirim.');
    }

    private function sendCommentNotification(Article $article, ArticleComment $comment, string $type): void
    {
        $adminEmails = [
            'admin@abi-fa.net',
            'ibansyahdienx7@gmail.com',
            'hello@abifateknikindonesia.com',
        ];

        $randomNumber = $this->randomNumberCodes();

        $subject = "[#" . $randomNumber . " - ABIFA] {$type} on: " . $article->title;
        $author = $comment->author_name;
        $content = $comment->body;
        $articleUrl = route('articles.show', $article);

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{$subject}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .header { background: #2596be; color: white; padding: 15px; border-radius: 6px 6px 0 0; margin: -20px -20px 20px -20px; }
        .content { background: #f8f9fa; padding: 15px; border-radius: 6px; margin: 15px 0; }
        .footer { margin-top: 20px; font-size: 12px; color: #666; }
        .btn { display: inline-block; padding: 10px 20px; background: #2596be; color: #fff; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0;">{$type}</h2>
        </div>
        <p><strong>Article:</strong> {$article->title}</p>
        <p><strong>User:</strong> {$author}</p>
        <div class="content">
            <p><strong>Message:</strong></p>
            <p>{$content}</p>
        </div>
        <p>
            <a href="{$articleUrl}" class="btn" style="color: #fff !important;">View on Website</a>
        </p>
        <div class="footer">
            <p>This notification was sent from ABIFA Teknik Indonesia website.</p>
        </div>
    </div>
</body>
</html>
HTML;

        try {
            Mail::html($html, function ($message) use ($adminEmails, $subject) {
                $message->to($adminEmails)
                    ->subject($subject)
                    ->from('noreply@abifateknikindonesia.com', 'ABIFA Website');
            });
        } catch (\Throwable $e) {
            // Silently fail - don't break user experience if email fails
        }
    }

    public function show(Article $article): View
    {
        $article->load(['category', 'attachments']);

        if (! $article->published_at || $article->published_at->isFuture()) {
            abort(404);
        }

        $rootComments = ArticleComment::query()
            ->where('article_id', $article->id)
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->latest()
            ->get();

        $asideArticles = Article::query()
            ->published()
            ->with(['category', 'attachments'])
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(8)
            ->get();

        $categories = ArticleCategory::query()
            ->whereHas('articles', fn ($q) => $q->published())
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        if (str_replace('_', '-', app()->getLocale()) === 'en') {
            $this->translateArticleForDisplay($article);
            foreach ($asideArticles as $item) {
                $this->translateArticleForDisplay($item);
            }
            $this->translateCategoriesForDisplay($categories);
        }

        $canonicalUrl = route('articles.show', $article);
        $imageUrl = $this->getArticleImageUrl($article);
        $seoDescription = $this->seoDescriptionFromText($article->excerpt ?? $article->body ?? '', 100);

        $seoArticleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $article->title,
            'description' => $seoDescription,
            'image' => $imageUrl,
            'url' => $canonicalUrl,
            'datePublished' => $article->published_at?->toIso8601String(),
            'dateModified' => $article->updated_at?->toIso8601String(),
            'author' => ['@type' => 'Organization', 'name' => config('app.brand'), 'url' => rtrim(config('app.url'), '/')],
            'publisher' => ['@type' => 'Organization', 'name' => config('app.brand'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('assets/img/iconlogo.png')]],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonicalUrl],
        ];

        $articleBodyHtml = $this->sanitizeArticleBody((string) ($article->body ?? ''));

        return view('layout.layout', [
            'currentRoute' => 'articles.show',
            'article' => $article,
            'articleBodyHtml' => $articleBodyHtml,
            'articleComments' => $rootComments,
            'asideArticles' => $asideArticles,
            'articleCategories' => $categories,
            'seoTitle' => $article->title.' | '.config('app.brand'),
            'seoDescription' => $seoDescription,
            'seoImage' => $imageUrl,
            'seoImageAlt' => $article->title,
            'canonicalUrl' => $canonicalUrl,
            'seoOgType' => 'article',
            'seoArticlePublishedTime' => $article->published_at?->toIso8601String(),
            'seoArticleModifiedTime' => $article->updated_at?->toIso8601String(),
            'seoArticleSection' => $article->category->name ?? null,
            'seoArticleAuthor' => config('app.brand'),
            'seoArticleSchema' => $seoArticleSchema,
        ]);
    }

    public function insight(string $slug): RedirectResponse
    {
        $article = Article::query()->where('slug', $slug)->first();
        if (! $article) {
            abort(404);
        }

        return redirect()->route('articles.show', $article, 301);
    }

    /**
     * SEO description: plain text, no line breaks, max words (for meta description).
     */
    protected function seoDescriptionFromText(string $text, int $maxWords = 100): string
    {
        $plain = strip_tags($text);
        $plain = preg_replace('/\s+/u', ' ', $plain);
        $plain = trim($plain);
        $words = $plain === '' ? [] : explode(' ', $plain);
        $slice = array_slice($words, 0, $maxWords);

        return \Illuminate\Support\Str::limit(implode(' ', $slice), 160);
    }

    /**
     * Sanitize body for display: allow CKEditor HTML tags, else plain text with nl2br.
     */
    protected function sanitizeArticleBody(string $body): string
    {
        $body = trim($body);
        if ($body === '') {
            return '';
        }
        $allowed = '<p><br><strong><b><em><i><u><a><ul><ol><li><h2><h3><h4><blockquote><span>';
        if (str_contains($body, '<')) {
            return strip_tags($body, $allowed);
        }

        return nl2br(e($body));
    }

    /**
     * @param  \App\Models\Article|object  $article
     */
    protected function getArticleImageUrl($article): string
    {
        $attachments = $article->attachments ?? collect();
        $first = $attachments->first();
        if (! $first) {
            return url(asset('assets/img/iconlogo.png'));
        }
        $path = is_object($first) ? $first->path : ($first['path'] ?? '');
        if (! $path) {
            return url(asset('assets/img/iconlogo.png'));
        }
        $url = str_starts_with($path, 'http') || str_starts_with($path, 'assets/') ? asset($path) : asset('storage/'.$path);

        return url($url);
    }

    /**
     * Translate text from Indonesian to English when app locale is 'en' (Stichoza).
     * Returns original text when locale is 'id', text is empty, or translation fails.
     */
    protected function translateArticleField(string $text, bool $chunkLong = false): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }
        $locale = str_replace('_', '-', app()->getLocale());
        if ($locale !== 'en') {
            return $text;
        }
        try {
            $tr = new GoogleTranslate;
            $tr->setSource('id');
            $tr->setTarget('en');
            if (! $chunkLong || mb_strlen($text) <= 2000) {
                return $tr->translate($text) ?: $text;
            }
            $chunks = $this->chunkTextForTranslate($text, 2000);
            $out = [];
            foreach ($chunks as $chunk) {
                $out[] = $tr->translate($chunk) ?: $chunk;
            }

            return implode(' ', $out);
        } catch (\Throwable $e) {
            return $text;
        }
    }

    /**
     * Chunk long text for Google Translate (max ~2000 chars per request).
     *
     * @return array<int, string>
     */
    protected function chunkTextForTranslate(string $text, int $maxLen = 2000): array
    {
        $chunks = [];
        $lines = preg_split('/\n+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $current = '';
        foreach ($lines as $line) {
            if (mb_strlen($current.$line) > $maxLen && $current !== '') {
                $chunks[] = trim($current);
                $current = $line;
            } else {
                $current .= ($current === '' ? '' : "\n").$line;
            }
        }
        if ($current !== '') {
            $chunks[] = trim($current);
        }

        return $chunks;
    }

    /**
     * Translate article (and category) fields for display when locale is 'en'.
     * Uses Stichoza Google Translate (id → en). Skips hardcoded items (already localized via __()).
     *
     * @param  \App\Models\Article|object  $article
     */
    protected function translateArticleForDisplay($article): void
    {
        if (isset($article->_articleTranslated) && $article->_articleTranslated) {
            return;
        }
        $hasEnTitle = false;
        $hasEnExcerpt = false;
        $hasEnBody = false;
        $hasEnCategory = false;
        if (str_replace('_', '-', app()->getLocale()) === 'en') {
            if (isset($article->title_en) && (string) $article->title_en !== '') {
                $article->title = (string) $article->title_en;
                $hasEnTitle = true;
            }
            if (isset($article->excerpt_en) && (string) $article->excerpt_en !== '') {
                $article->excerpt = (string) $article->excerpt_en;
                $hasEnExcerpt = true;
            }
            if (isset($article->body_en) && (string) $article->body_en !== '') {
                $article->body = (string) $article->body_en;
                $hasEnBody = true;
            }
            if (isset($article->category) && $article->category !== null) {
                $nameEn = $article->category->name_en ?? null;
                if ($nameEn !== null && (string) $nameEn !== '') {
                    $article->category->name = (string) $nameEn;
                    $hasEnCategory = true;
                }
            }
        }
        if (! $hasEnTitle && isset($article->title) && (string) $article->title !== '') {
            $article->title = $this->translateArticleField((string) $article->title);
        }
        if (! $hasEnExcerpt && isset($article->excerpt) && (string) $article->excerpt !== '') {
            $article->excerpt = $this->translateArticleField((string) $article->excerpt);
        }
        if (! $hasEnBody && isset($article->body) && (string) $article->body !== '') {
            $article->body = $this->translateArticleField((string) $article->body, true);
        }
        if (! $hasEnCategory && isset($article->category) && $article->category !== null) {
            $name = $article->category->name ?? null;
            if ($name !== null && (string) $name !== '') {
                $article->category->name = $this->translateArticleField((string) $name);
            }
        }
        $article->_articleTranslated = true;
    }

    /**
     * Translate category names for display when locale is 'en'.
     */
    protected function translateCategoriesForDisplay(Collection $categories): void
    {
        if (str_replace('_', '-', app()->getLocale()) !== 'en') {
            return;
        }
        foreach ($categories as $cat) {
            if (isset($cat->name_en) && (string) $cat->name_en !== '') {
                $cat->name = (string) $cat->name_en;
                continue;
            }
            if (isset($cat->name) && (string) $cat->name !== '') {
                $cat->name = $this->translateArticleField((string) $cat->name);
            }
        }
    }

    /**
     * @return Collection<int, object{is_hardcoded: true, slug: string, title: string, excerpt: string, body: string, category: object{name: string}, published_at: \Carbon\Carbon, attachments: Collection}>>
     */
    protected function getHardcodedArticles(): Collection
    {
        $items = __('messages.articles_page.hardcoded');
        if (! is_array($items)) {
            return collect();
        }
        $placeholders = ['assets/img/iconlogo.png', 'assets/img/mockup-3.png'];
        $baseDate = now()->subDays(60);

        return collect($items)->map(function ($data, $index) use ($placeholders, $baseDate) {
            $attachments = collect([
                (object) ['path' => $placeholders[$index % 2], 'original_name' => 'image.png'],
            ]);

            return (object) [
                'is_hardcoded' => true,
                'slug' => $data['slug'],
                'title' => $data['title'],
                'excerpt' => $data['excerpt'],
                'body' => $data['body'],
                'category' => (object) ['name' => $data['category']],
                'published_at' => $baseDate->copy()->subDays($index * 5),
                'attachments' => $attachments,
            ];
        })->values();
    }
}
