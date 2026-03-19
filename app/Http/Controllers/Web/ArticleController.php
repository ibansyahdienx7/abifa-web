<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Stichoza\GoogleTranslate\GoogleTranslate;

class ArticleController extends Controller
{
    public function index(): View
    {
        $hardcoded = $this->getHardcodedArticles();
        $dbArticles = Article::query()
            ->published()
            ->with(['category', 'attachments'])
            ->latest('published_at')
            ->get();
        $all = $hardcoded->concat($dbArticles);

        $perPage = 4;
        $currentPage = max(1, (int) request('page', 1));
        $offset = ($currentPage - 1) * $perPage;
        $paged = $all->slice($offset, $perPage)->values();
        $articles = new \Illuminate\Pagination\LengthAwarePaginator(
            $paged,
            $all->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $categories = ArticleCategory::query()
            ->whereHas('articles', fn ($q) => $q->published())
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $asideArticles = $all->take(8);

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
            'numberOfItems' => $all->count(),
            'itemListElement' => $paged->values()->map(function ($item, $index) use ($baseUrl, $articles) {
                $position = ($articles->currentPage() - 1) * $articles->perPage() + $index + 1;
                $isHardcoded = isset($item->is_hardcoded) && $item->is_hardcoded;
                $url = $isHardcoded
                    ? $baseUrl.'/articles/insight/'.$item->slug
                    : $baseUrl.'/articles/'.$item->slug;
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

    public function show(Article $article): View
    {
        $article->load(['category', 'attachments']);

        if (! $article->published_at || $article->published_at->isFuture()) {
            abort(404);
        }

        $asideArticles = Article::query()
            ->published()
            ->with('category')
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

    public function insight(string $slug): View
    {
        $hardcoded = $this->getHardcodedArticles();
        $item = $hardcoded->firstWhere('slug', $slug);
        if (! $item) {
            abort(404);
        }

        $asideArticles = $this->getHardcodedArticles()->take(5)
            ->concat(
                Article::query()->published()->with('category')->latest('published_at')->take(5)->get()
            )
            ->take(8);

        $categories = ArticleCategory::query()
            ->whereHas('articles', fn ($q) => $q->published())
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        if (str_replace('_', '-', app()->getLocale()) === 'en') {
            $this->translateArticleForDisplay($item);
            foreach ($asideArticles as $asideItem) {
                $this->translateArticleForDisplay($asideItem);
            }
            $this->translateCategoriesForDisplay($categories);
        }

        $canonicalUrl = route('articles.insight', $item->slug);
        $imageUrl = $this->getArticleImageUrl($item);
        $seoDescription = $this->seoDescriptionFromText($item->excerpt ?? $item->body ?? $item->title ?? '', 100);
        $publishedAt = $item->published_at instanceof \Carbon\Carbon ? $item->published_at : null;
        $insightBodyHtml = $this->sanitizeArticleBody((string) ($item->body ?? ''));

        $seoArticleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $item->title,
            'description' => $seoDescription,
            'image' => $imageUrl,
            'url' => $canonicalUrl,
            'datePublished' => $publishedAt?->toIso8601String(),
            'author' => ['@type' => 'Organization', 'name' => config('app.brand'), 'url' => rtrim(config('app.url'), '/')],
            'publisher' => ['@type' => 'Organization', 'name' => config('app.brand'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('assets/img/iconlogo.png')]],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonicalUrl],
        ];

        return view('layout.layout', [
            'currentRoute' => 'articles.insight',
            'insightArticle' => $item,
            'articleBodyHtml' => $insightBodyHtml,
            'asideArticles' => $asideArticles,
            'articleCategories' => $categories,
            'seoTitle' => $item->title.' | '.config('app.brand'),
            'seoDescription' => $seoDescription,
            'seoImage' => $imageUrl,
            'seoImageAlt' => $item->title,
            'canonicalUrl' => $canonicalUrl,
            'seoOgType' => 'article',
            'seoArticlePublishedTime' => $publishedAt?->toIso8601String(),
            'seoArticleSection' => $item->category->name ?? null,
            'seoArticleAuthor' => config('app.brand'),
            'seoArticleSchema' => $seoArticleSchema,
        ]);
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
        if (isset($article->is_hardcoded) && $article->is_hardcoded) {
            return;
        }
        if (isset($article->_articleTranslated) && $article->_articleTranslated) {
            return;
        }
        if (isset($article->title) && (string) $article->title !== '') {
            $article->title = $this->translateArticleField((string) $article->title);
        }
        if (isset($article->excerpt) && (string) $article->excerpt !== '') {
            $article->excerpt = $this->translateArticleField((string) $article->excerpt);
        }
        if (isset($article->body) && (string) $article->body !== '') {
            $article->body = $this->translateArticleField((string) $article->body, true);
        }
        if (isset($article->category) && $article->category !== null) {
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
