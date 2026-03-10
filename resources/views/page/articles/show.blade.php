@php
    $article = $article ?? null;
    if (!$article) return;
    $asideArticles = $asideArticles ?? collect();
    $articleCategories = $articleCategories ?? collect();
@endphp
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <!-- Category and title -->
        <span class="article-detail-category d-inline-block mb-2">{{ $article->category->name }}</span>
        <h1 class="mb-2">{{ $article->title }}</h1>
        <p class="mb-0 text-white-50"><time datetime="{{ $article->published_at?->toIso8601String() }}">{{ __('messages.articles_page.published_on') }} {{ $article->published_at?->translatedFormat('d F Y') }}</time></p>

        <!-- Back to list -->
        <nav aria-label="breadcrumb" class="article-breadcrumb mt-3">
            <a href="{{ route('articles') }}" class="article-back-btn">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>{{ __('messages.articles_page.back_to_list') }}</span>
            </a>
        </nav>
    </div>
</div>

<section class="article-detail section" aria-label="{{ $article->title }}">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <article class="col-lg-8" itemscope itemtype="https://schema.org/BlogPosting">
                <meta itemprop="headline" content="{{ $article->title }}">
                <meta itemprop="datePublished" content="{{ $article->published_at?->toIso8601String() }}">
                <meta itemprop="dateModified" content="{{ $article->updated_at?->toIso8601String() }}">
                @if($article->attachments->isNotEmpty())
                    @if($article->attachments->count() > 1)
                        <div class="article-detail-gallery swiper init-swiper mb-4" data-aos="fade-up">
                            <script type="application/json" class="swiper-config">
                            {"loop": true, "speed": 500, "autoplay": {"delay": 4000}, "slidesPerView": 1, "spaceBetween": 0, "pagination": {"el": ".article-detail-gallery-pagination", "clickable": true}, "navigation": {"nextEl": ".article-detail-gallery .swiper-button-next", "prevEl": ".article-detail-gallery .swiper-button-prev"}}
                            </script>
                            <div class="swiper-wrapper">
                                @foreach($article->attachments as $att)
                                    <div class="swiper-slide">
                                        <img src="{{ Str::startsWith($att->path, 'http') || Str::startsWith($att->path, 'assets/') ? asset($att->path) : asset('storage/' . $att->path) }}" alt="{{ $att->original_name ?? $article->title }}" class="article-detail-img rounded">
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-pagination article-detail-gallery-pagination"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    @else
                        <div class="article-detail-hero mb-4" data-aos="fade-up">
                            <img src="{{ Str::startsWith($article->attachments->first()->path, 'http') || Str::startsWith($article->attachments->first()->path, 'assets/') ? asset($article->attachments->first()->path) : asset('storage/' . $article->attachments->first()->path) }}" alt="{{ $article->title }}" class="article-detail-img rounded">
                        </div>
                    @endif
                @endif
                <div class="article-detail-body page-card-surface-alt rounded p-4 p-lg-5" data-aos="fade-up" data-aos-delay="100">
                    @if($article->excerpt)
                        <p class="article-detail-excerpt lead text-white">{{ $article->excerpt }}</p>
                    @endif
                    <div class="article-detail-content-wrap" data-readmore>
                        <div class="article-detail-content article-detail-content--collapsed" id="article-body-content">
                            {!! $articleBodyHtml ?? nl2br(e($article->body ?? '')) !!}
                        </div>
                        <div class="article-detail-readmore-overlay" aria-hidden="true"></div>
                        <button type="button" class="article-detail-readmore-btn" data-readmore-trigger aria-expanded="false">
                            <span class="article-detail-readmore-text">{{ __('messages.articles_page.read_more') }}</span>
                            <i class="bi bi-chevron-down article-detail-readmore-icon" aria-hidden="true"></i>
                        </button>
                    </div>
                    @include('page.articles.partials.share', [
                        'shareUrl' => url()->current(),
                        'shareTitle' => $article->title,
                        'shareText' => Str::limit($article->excerpt ?? $article->title, 160),
                    ])
                </div>
            </article>

            <aside class="col-lg-4 articles-aside" data-aos="fade-left" data-aos-delay="150">
                <div class="articles-aside-sticky" id="articles-aside-realtime">
                    @if($articleCategories->isNotEmpty())
                        <div class="articles-aside-block mb-4" id="aside-categories-block">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_categories') }}</h4>
                            <ul class="articles-aside-categories list-unstyled mb-0" id="aside-categories-list">
                                @foreach($articleCategories as $cat)
                                    <li><a href="{{ route('articles') }}?category={{ $cat->slug }}" class="articles-aside-category-link">{{ $cat->name }} <span class="count">({{ $cat->articles_count ?? 0 }})</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($asideArticles->isNotEmpty())
                        <div class="articles-aside-block articles-aside-block--bordered" id="aside-articles-block">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_other_articles') }}</h4>
                            <ul class="articles-aside-list list-unstyled mb-0" id="aside-articles-list">
                                @foreach($asideArticles as $item)
                                    @php
                                        $itemUrl = route('articles.show', $item);
                                        $itemDate = $item->published_at instanceof \Carbon\Carbon
                                            ? $item->published_at->translatedFormat('d M Y')
                                            : (is_string($item->published_at ?? null) ? $item->published_at : '');
                                    @endphp
                                    <li class="articles-aside-list-item">
                                        <a href="{{ $itemUrl }}" class="articles-aside-list-link">{{ Str::limit($item->title, 55) }}</a>
                                        @if($itemDate)<span class="articles-aside-list-date">{{ $itemDate }}</span>@endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                @if($articleCategories->isNotEmpty() || $asideArticles->isNotEmpty())
                <script>
                (function() {
                    var categoriesData = @json($articleCategories->map(fn($c) => ['name' => $c->name, 'slug' => $c->slug, 'count' => $c->articles_count ?? 0])->values()->all());
                    var articlesData = @json($asideArticles->map(function($item) {
                                        $itemUrl = route('articles.show', $item);
                                        $itemDate = $item->published_at instanceof \Carbon\Carbon ? $item->published_at->translatedFormat('d M Y') : (is_string($item->published_at ?? null) ? $item->published_at : '');
                                        return ['title' => Str::limit($item->title, 55), 'url' => $itemUrl, 'date' => $itemDate];
                                    })->values()->all());
                    var articlesUrl = @json(route('articles'));
                    var categoriesLabel = @json(__('messages.articles_page.aside_categories'));
                    var otherArticlesLabel = @json(__('messages.articles_page.aside_other_articles'));

                    function shuffleArray(arr) {
                        var a = arr.slice();
                        for (var i = a.length - 1; i > 0; i--) {
                            var j = Math.floor(Math.random() * (i + 1));
                            var t = a[i]; a[i] = a[j]; a[j] = t;
                        }
                        return a;
                    }

                    function renderCategories() {
                        var list = document.getElementById('aside-categories-list');
                        if (!list || !categoriesData.length) return;
                        var shuffled = shuffleArray(categoriesData);
                        list.innerHTML = shuffled.map(function(c) {
                            return '<li><a href="' + articlesUrl + '?category=' + encodeURIComponent(c.slug) + '" class="articles-aside-category-link">' + escapeHtml(c.name) + ' <span class="count">(' + c.count + ')</span></a></li>';
                        }).join('');
                    }

                    function renderArticles() {
                        var list = document.getElementById('aside-articles-list');
                        if (!list || !articlesData.length) return;
                        var shuffled = shuffleArray(articlesData);
                        list.innerHTML = shuffled.map(function(a) {
                            var datePart = a.date ? '<span class="articles-aside-list-date">' + escapeHtml(a.date) + '</span>' : '';
                            return '<li class="articles-aside-list-item"><a href="' + escapeHtml(a.url) + '" class="articles-aside-list-link">' + escapeHtml(a.title) + '</a>' + datePart + '</li>';
                        }).join('');
                    }

                    function escapeHtml(s) {
                        if (!s) return '';
                        var div = document.createElement('div');
                        div.textContent = s;
                        return div.innerHTML;
                    }

                    function refreshAside() {
                        renderCategories();
                        renderArticles();
                    }

                    refreshAside();
                    setInterval(refreshAside, 60000);
                })();
                </script>
                @endif
            </aside>
        </div>
    </div>
</section>

<script>
(function() {
    var wrap = document.querySelector('[data-readmore]');
    if (!wrap) return;
    var content = document.getElementById('article-body-content');
    var overlay = wrap.querySelector('.article-detail-readmore-overlay');
    var btn = wrap.querySelector('[data-readmore-trigger]');
    var textSpan = wrap.querySelector('.article-detail-readmore-text');
    if (!content || !btn) return;
    var collapsedHeight = 280;
    var expanded = false;
    function checkHeight() {
        content.style.maxHeight = '';
        var full = content.scrollHeight;
        if (full <= collapsedHeight) {
            wrap.classList.add('article-detail-content-wrap--short');
            content.style.maxHeight = 'none';
            if (overlay) overlay.style.display = 'none';
            btn.style.display = 'none';
            return;
        }
        wrap.classList.remove('article-detail-content-wrap--short');
        if (overlay) overlay.style.display = '';
        btn.style.display = '';
        content.style.maxHeight = expanded ? 'none' : collapsedHeight + 'px';
    }
    btn.addEventListener('click', function() {
        expanded = !expanded;
        wrap.classList.toggle('article-detail-content-wrap--expanded', expanded);
        content.style.maxHeight = expanded ? 'none' : collapsedHeight + 'px';
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        textSpan.textContent = expanded ? {!! json_encode(__('messages.articles_page.read_less')) !!} : {!! json_encode(__('messages.articles_page.read_more')) !!};
    });
    checkHeight();
    if (typeof window.ResizeObserver !== 'undefined') {
        var ro = new ResizeObserver(checkHeight);
        ro.observe(content);
    }
})();
</script>
@include('page.client')
