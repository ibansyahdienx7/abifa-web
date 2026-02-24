@php
    $tabs = [
        [
            'id' => 1,
            'icon' => 'bi-shield-check',
            'title' => 'f1_title',
            'tag' => 'f1_tag1',
            'desc' => 'f1_desc',
            'items' => ['f1_item1', 'f1_item2', 'f1_item3', 'f1_item4'],
            'stats' => [
                ['num' => 'f1_stat1', 'label' => 'f1_stat1_label'],
                ['num' => 'f1_stat2', 'label' => 'f1_stat2_label'],
                ['num' => 'f1_stat3', 'label' => 'f1_stat3_label'],
            ],
            'card_icon' => 'bi-shield-check',
            'card_tag' => 'f1_tag1',
            'card_strong' => 'f1_tag2',
        ],
        [
            'id' => 2,
            'icon' => 'bi-box-seam',
            'title' => 'f2_title',
            'tag' => 'f2_tag1',
            'desc' => 'f2_desc',
            'items' => ['f2_item1', 'f2_item2', 'f2_item3', 'f2_item4'],
            'stats' => [
                ['num' => 'f2_stat1', 'label' => 'f2_stat1_label'],
                ['num' => 'f2_stat2', 'label' => 'f2_stat2_label'],
                ['num' => 'f2_stat3', 'label' => 'f2_stat3_label'],
            ],
            'card_icon' => 'bi-diagram-3',
            'card_tag' => 'f2_tag1',
            'card_strong' => 'f2_tag2',
        ],
        [
            'id' => 3,
            'icon' => 'bi-clipboard-check',
            'title' => 'f3_title',
            'tag' => 'f3_tag1',
            'desc' => 'f3_desc',
            'items' => ['f3_item1', 'f3_item2', 'f3_item3', 'f3_item4'],
            'stats' => [
                ['num' => 'f3_stat1', 'label' => 'f3_stat1_label'],
                ['num' => 'f3_stat2', 'label' => 'f3_stat2_label'],
                ['num' => 'f3_stat3', 'label' => 'f3_stat3_label'],
            ],
            'card_icon' => 'bi-shield-shaded',
            'card_tag' => 'f3_tag1',
            'card_strong' => 'f3_tag2',
        ],
        [
            'id' => 4,
            'icon' => 'bi-graph-up-arrow',
            'title' => 'f4_title',
            'tag' => 'f4_tag1',
            'desc' => 'f4_desc',
            'items' => ['f4_item1', 'f4_item2', 'f4_item3', 'f4_item4'],
            'stats' => [
                ['num' => 'f4_stat1', 'label' => 'f4_stat1_label'],
                ['num' => 'f4_stat2', 'label' => 'f4_stat2_label'],
                ['num' => 'f4_stat3', 'label' => 'f4_stat3_label'],
            ],
            'card_icon' => 'bi-speedometer2',
            'card_tag' => 'f4_tag1',
            'card_strong' => 'f4_tag2',
        ],
    ];
@endphp

<!-- Features Tabs Section - LIMS Capabilities -->
<section id="features-tabs" class="features-tabs section light-background">
    <div class="container">
        <div class="features-tabs-header" data-aos="fade-up">
            <h2 class="features-tabs-heading">{{ __('messages.features.title') }}</h2>
            <p class="features-tabs-subtitle">{{ __('messages.features.subtitle') }}</p>
        </div>

        <div class="features-tabs-card" data-aos="fade-up" data-aos-delay="100">
            <div class="features-tabs-nav-wrap">
                <ul class="nav nav-tabs features-tabs-nav" role="tablist">
                    @foreach ($tabs as $i => $tab)
                        <li class="nav-item">
                            <a class="nav-link {{ $i === 0 ? 'active' : '' }}" data-bs-toggle="tab"
                                data-bs-target="#features-tab-{{ $tab['id'] }}" role="tab">
                                <i class="bi {{ $tab['icon'] }}"></i>
                                <span>{{ __('messages.features.' . $tab['title']) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="tab-content features-tabs-content">
                @foreach ($tabs as $i => $tab)
                    <div class="tab-pane fade {{ $i === 0 ? 'active show' : '' }}" id="features-tab-{{ $tab['id'] }}"
                        role="tabpanel">
                        <div class="features-tabs-pane">
                            <div class="features-tabs-body">
                                <div class="features-tabs-meta">
                                    <span class="features-tabs-icon"><i class="bi {{ $tab['icon'] }}"></i></span>
                                    <h3 class="features-tabs-title">{{ __('messages.features.' . $tab['title']) }}</h3>
                                </div>
                                <p class="features-tabs-desc">{{ __('messages.features.' . $tab['desc']) }}</p>
                                <ul class="features-tabs-list">
                                    @foreach ($tab['items'] as $item)
                                        <li>
                                            <i class="bi bi-check2"></i>
                                            <span>{{ __('messages.features.' . $item) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="features-tabs-stats">
                                    @foreach ($tab['stats'] as $stat)
                                        <div class="features-tabs-stat">
                                            <span class="num">{{ __('messages.features.' . $stat['num']) }}</span>
                                            <span class="label">{{ __('messages.features.' . $stat['label']) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <a href="{{ route('pricing') }}" class="btn-features-tabs">
                                    {{ __('messages.page_pricing.btn_get_product') }}
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                            <div class="features-tabs-visual">
                                <div class="features-tabs-img-wrap">
                                    <img src="{{ asset('assets/img/mockups.png') }}" loading="lazy"
                                        alt="{{ __('messages.features.' . $tab['title']) }}" class="img-fluid">
                                    <div class="features-tabs-badge">
                                        <i class="bi {{ $tab['card_icon'] }}"></i>
                                        <div>
                                            <span>{{ __('messages.features.' . $tab['card_tag']) }}</span>
                                            <strong>{{ __('messages.features.' . $tab['card_strong']) }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section><!-- /Features Tabs Section -->
