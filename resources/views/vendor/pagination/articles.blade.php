@if ($paginator->hasPages())
    <nav class="articles-pagination" role="navigation" aria-label="{{ __('pagination.pagination') }}">
        <div class="articles-pagination-inner">
            {{-- Info: Showing X–Y of Z --}}
            <p class="articles-pagination-info">
                <span class="articles-pagination-info-text">
                    {{ __('pagination.showing') }}
                    <strong>{{ $paginator->firstItem() ?? 0 }}</strong>
                    {{ __('pagination.to') }}
                    <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
                    {{ __('pagination.of') }}
                    <strong>{{ $paginator->total() }}</strong>
                    {{ __('pagination.results') }}
                </span>
            </p>

            <ul class="articles-pagination-list" role="list">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <li class="articles-pagination-item articles-pagination-item--disabled" aria-disabled="true">
                        <span class="articles-pagination-link"><i class="bi bi-chevron-left" aria-hidden="true"></i> <span class="articles-pagination-label">{{ __('pagination.previous') }}</span></span>
                    </li>
                @else
                    <li class="articles-pagination-item">
                        <a class="articles-pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i> <span class="articles-pagination-label">{{ __('pagination.previous') }}</span>
                        </a>
                    </li>
                @endif

                {{-- Page numbers --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="articles-pagination-item articles-pagination-item--dots" aria-hidden="true"><span class="articles-pagination-link">{{ $element }}</span></li>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="articles-pagination-item articles-pagination-item--active" aria-current="page"><span class="articles-pagination-link">{{ $page }}</span></li>
                            @else
                                <li class="articles-pagination-item"><a class="articles-pagination-link" href="{{ $url }}" aria-label="{{ __('pagination.goto_page', ['page' => $page]) }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <li class="articles-pagination-item">
                        <a class="articles-pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}">
                            <span class="articles-pagination-label">{{ __('pagination.next') }}</span> <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </a>
                    </li>
                @else
                    <li class="articles-pagination-item articles-pagination-item--disabled" aria-disabled="true">
                        <span class="articles-pagination-link"><span class="articles-pagination-label">{{ __('pagination.next') }}</span> <i class="bi bi-chevron-right" aria-hidden="true"></i></span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif
