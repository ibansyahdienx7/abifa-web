@php
    $item = $insightArticle ?? null;
    if (!$item) return;
    $asideArticles = $asideArticles ?? collect();
    $articleCategories = $articleCategories ?? collect();
@endphp
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <span class="article-detail-category d-inline-block mb-2">{{ $item->category->name }}</span>
        <h1 class="mb-2">{{ $item->title }}</h1>
        <p class="mb-0 text-white-50">
            <time datetime="{{ $item->published_at?->toIso8601String() }}">{{ __('messages.articles_page.published_on') }} {{ $item->published_at instanceof \Carbon\Carbon ? $item->published_at->translatedFormat('d F Y') : $item->published_at }}</time>
        </p>
        <nav aria-label="breadcrumb" class="article-breadcrumb mt-3">
            <a href="{{ route('articles') }}" class="article-back-btn">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>{{ __('messages.articles_page.back_to_list') }}</span>
            </a>
        </nav>
    </div>
</div>

<section class="article-detail section" aria-label="{{ $item->title }}">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <article class="col-lg-8" itemscope itemtype="https://schema.org/BlogPosting">
                <meta itemprop="headline" content="{{ $item->title }}">
                @if($item->published_at instanceof \Carbon\Carbon)
                <meta itemprop="datePublished" content="{{ $item->published_at->toIso8601String() }}">
                @endif
                @if($item->attachments->isNotEmpty())
                    @php $first = $item->attachments->first(); $path = is_object($first) ? $first->path : ($first['path'] ?? ''); @endphp
                    <div class="article-detail-hero mb-4" data-aos="fade-up">
                        <img src="{{ Str::startsWith($path, 'http') || Str::startsWith($path, 'assets/') ? asset($path) : asset('storage/' . $path) }}" alt="{{ $item->title }}" class="article-detail-img rounded">
                    </div>
                @endif
                <div class="article-detail-body page-card-surface-alt rounded p-4 p-lg-5" data-aos="fade-up" data-aos-delay="100">
                    @if(!empty($item->excerpt))
                        <p class="article-detail-excerpt lead text-white">{{ $item->excerpt }}</p>
                    @endif
                    <div class="article-detail-content-wrap" data-readmore>
                        <div class="article-detail-content article-detail-content--collapsed" id="article-body-content-insight">
                            {!! $articleBodyHtml ?? nl2br(e($item->body ?? '')) !!}
                        </div>
                        <div class="article-detail-readmore-overlay" aria-hidden="true"></div>
                        <button type="button" class="article-detail-readmore-btn" data-readmore-trigger aria-expanded="false">
                            <span class="article-detail-readmore-text">{{ __('messages.articles_page.read_more') }}</span>
                            <i class="bi bi-chevron-down article-detail-readmore-icon" aria-hidden="true"></i>
                        </button>
                    </div>
                    @include('page.articles.partials.share', [
                        'shareUrl' => url()->current(),
                        'shareTitle' => $item->title,
                        'shareText' => Str::limit($item->excerpt ?? $item->title, 160),
                    ])
                </div>
            </article>
            <aside class="col-lg-4 articles-aside" data-aos="fade-left" data-aos-delay="150">
                <div class="articles-aside-sticky">
                    @if($articleCategories->isNotEmpty())
                        <div class="articles-aside-block mb-4">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_categories') }}</h4>
                            <ul class="articles-aside-categories list-unstyled mb-0">
                                @foreach($articleCategories as $cat)
                                    <li><a href="{{ route('articles') }}?category={{ $cat->slug }}" class="articles-aside-category-link">{{ $cat->name }} <span class="count">({{ $cat->articles_count ?? 0 }})</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($asideArticles->isNotEmpty())
                        <div class="articles-aside-block articles-aside-block--bordered">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_other_articles') }}</h4>
                            <ul class="articles-aside-list list-unstyled mb-0">
                                @foreach($asideArticles as $asideItem)
                                    @php
                                        $isHardcoded = isset($asideItem->is_hardcoded) && $asideItem->is_hardcoded;
                                        $asideUrl = $isHardcoded ? route('articles.insight', $asideItem->slug) : route('articles.show', $asideItem);
                                        $itemDate = $asideItem->published_at instanceof \Carbon\Carbon ? $asideItem->published_at->translatedFormat('d M Y') : (is_string($asideItem->published_at ?? null) ? $asideItem->published_at : '');
                                    @endphp
                                    <li class="articles-aside-list-item">
                                        <a href="{{ $asideUrl }}" class="articles-aside-list-link">{{ Str::limit($asideItem->title, 55) }}</a>
                                        @if($itemDate)<span class="articles-aside-list-date">{{ $itemDate }}</span>@endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</section>

<script>
(function() {
    var wrap = document.querySelector('[data-readmore]');
    if (!wrap) return;
    var content = document.getElementById('article-body-content-insight');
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
