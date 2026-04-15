@php
    $articles = $articles ?? new \Illuminate\Pagination\LengthAwarePaginator([], 0, 4);
    $articleCategories = $articleCategories ?? collect();
    $asideArticles = $asideArticles ?? collect();
@endphp
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.articles_page.title') }}</h1>
        <p class="mb-0">{{ __('messages.articles_page.subtitle') }}</p>
    </div>
</div>

<section id="articles-list" class="articles section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8" id="articles-ajax-wrapper">
                <div id="articles-ajax-container">
                @if($articles->isEmpty())
                    <div class="text-center py-5">
                        <p class="text-white mb-0">{{ __('messages.articles_page.no_articles') }}</p>
                    </div>
                @else
                    <div class="articles-grid" id="articles-grid">
                        <div class="row g-4">
                            @foreach($articles as $article)
                                @include('page.articles.partials.card', ['article' => $article, 'loop' => $loop, 'isExtra' => false])
                            @endforeach
                        </div>
                    </div>
                    @if($articles->hasPages())
                        <div class="articles-pagination-wrap mt-5">
                            {{ $articles->links('vendor.pagination.articles') }}
                        </div>
                    @endif
                @endif
                </div>
            </div>
            <aside class="col-lg-4 articles-aside" data-aos="fade-left" data-aos-delay="150">
                <div class="articles-aside-sticky">
                    @if($articleCategories->isNotEmpty())
                        <div class="articles-aside-block mb-4">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_categories') }}</h4>
                            <ul class="articles-aside-categories list-unstyled mb-0">
                                @foreach($articleCategories as $cat)
                                    <li>
                                        <a href="{{ route('articles') }}?category={{ $cat->slug }}" class="articles-aside-category-link">{{ $cat->name }} <span class="count">({{ $cat->articles_count ?? 0 }})</span></a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($asideArticles->isNotEmpty())
                        <div class="articles-aside-block articles-aside-block--bordered">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_other_articles') }}</h4>
                            <ul class="articles-aside-list list-unstyled mb-0">
                                @foreach($asideArticles as $item)
                                    @php
                                        $isHardcoded = isset($item->is_hardcoded) && $item->is_hardcoded;
                                        $itemUrl = $isHardcoded ? route('articles.insight', $item->slug) : route('articles.show', $item);
                                        $itemDate = $item->published_at instanceof \Carbon\Carbon ? $item->published_at->translatedFormat('d M Y') : (is_string($item->published_at->translatedFormat('d M Y') ?? date('d M Y')) ? $item->published_at->translatedFormat('d M Y') : date('d M Y'));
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
            </aside>
        </div>
    </div>
</section>

<script>
    (function() {
        var wrapper = document.getElementById('articles-ajax-wrapper');
        var container = document.getElementById('articles-ajax-container');
        if (!wrapper || !container) return;

        function loadPage(url) {
            if (!url || url.indexOf('#') === 0) return;
            var fullUrl = (url.indexOf('http') === 0 || url.indexOf('//') === 0) ? url : (window.location.origin + (url.indexOf('/') === 0 ? url : '/' + url));
            wrapper.classList.add('articles-ajax-loading');
            fetch(fullUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
                .then(function(r) { return r.ok ? r.text() : Promise.reject(new Error('Network error')); })
                .then(function(html) {
                    var parser = new DOMParser();
                    var doc = parser.parseFromString(html, 'text/html');
                    var newContainer = doc.getElementById('articles-ajax-container');
                    if (newContainer) {
                        container.innerHTML = newContainer.innerHTML;
                        if (typeof window.initSwiper === 'function') window.initSwiper();
                        if (typeof AOS !== 'undefined' && AOS.refresh) AOS.refresh();
                        var section = document.getElementById('articles-list');
                        if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                })
                .catch(function() { window.location.href = fullUrl; })
                .finally(function() { wrapper.classList.remove('articles-ajax-loading'); });
        }

        wrapper.addEventListener('click', function(e) {
            var a = e.target.closest('.articles-pagination a[href]');
            if (!a) return;
            e.preventDefault();
            history.pushState({ articlesAjax: true }, '', a.getAttribute('href'));
            loadPage(a.getAttribute('href'));
        });

        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.articlesAjax && window.location.pathname.indexOf('/articles') !== -1) {
                loadPage(window.location.href);
            }
        });
    })();
</script>

@include('page.client')
