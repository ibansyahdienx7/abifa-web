@php
    $isHardcoded = isset($article->is_hardcoded) && $article->is_hardcoded;
    $articleUrl = $isHardcoded ? route('articles.insight', $article->slug) : route('articles.show', $article);
    $attachments = $article->attachments ?? collect();
    $isExtra = $isExtra ?? false;
@endphp
<div class="col-md-6 {{ $isExtra ? 'articles-grid-item--extra' : '' }}" data-aos="fade-up" data-aos-delay="{{ min(100 + ($loop->index ?? 0) * 50, 300) }}">
    <article class="article-card h-100 d-flex flex-column rounded overflow-hidden">
        <a href="{{ $articleUrl }}" class="article-card-image-link text-decoration-none">
            @if($attachments->isEmpty())
                <div class="article-card-image-placeholder">
                    <i class="bi bi-newspaper"></i>
                </div>
            @elseif($attachments->count() > 1)
                <div class="article-card-swiper swiper init-swiper" data-article-id="{{ $article->slug ?? $article->id ?? $loop->index }}">
                    <script type="application/json" class="swiper-config">
                    {"loop": true, "speed": 500, "autoplay": {"delay": 3500}, "slidesPerView": 1, "spaceBetween": 0, "allowTouchMove": true}
                    </script>
                    <div class="swiper-wrapper">
                        @foreach($attachments as $att)
                            @php $path = is_object($att) ? $att->path : $att['path'] ?? ''; @endphp
                            <div class="swiper-slide">
                                <img src="{{ Str::startsWith($path, 'http') || Str::startsWith($path, 'assets/') ? asset($path) : asset('storage/' . $path) }}" alt="{{ $article->title }}" class="article-card-img" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination article-card-pagination"></div>
                </div>
            @else
                @php $first = $attachments->first(); $path = is_object($first) ? $first->path : ($first['path'] ?? ''); @endphp
                <img src="{{ Str::startsWith($path, 'http') || Str::startsWith($path, 'assets/') ? asset($path) : asset('storage/' . $path) }}" alt="{{ $article->title }}" class="article-card-img" loading="lazy">
            @endif
        </a>
        <div class="article-card-body d-flex flex-column flex-grow-1">
            <span class="article-card-category">{{ $article->category->name }}</span>
            <h3 class="article-card-title">
                <a href="{{ $articleUrl }}" class="text-decoration-none">{{ $article->title }}</a>
            </h3>
            @if(!empty($article->excerpt))
                <p class="article-card-excerpt">{{ Str::limit($article->excerpt, 120) }}</p>
            @endif
            <div class="article-card-meta mt-auto pt-2">
                <time datetime="{{ $article->published_at?->toIso8601String() }}">{{ $article->published_at instanceof \Carbon\Carbon ? $article->published_at->translatedFormat('d F Y') : $article->published_at->translatedFormat('d M Y') }}</time>
            </div>
            <a href="{{ $articleUrl }}" class="article-card-link mt-2">
                {{ __('messages.articles_page.read_more') }} <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </article>
</div>
