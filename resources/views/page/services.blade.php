@php
    $tabs = [
        [
            'id' => 1,
            'icon' => 'bi-search',
            'title' => 'phase_1',
            'tag' => '2-4 weeks',
            'desc' => 'phase_1_desc',
            'items' => ['phase_1_item1', 'phase_1_item2', 'phase_1_item3', 'phase_1_item4', 'phase_1_item5'],
            'stats' => [
                ['num' => 'phase_1_stat1', 'label' => 'phase_1_stat1_label'],
                ['num' => 'phase_1_stat2', 'label' => 'phase_1_stat2_label'],
                ['num' => 'phase_1_stat3', 'label' => 'phase_1_stat3_label'],
            ],
            'card_icon' => 'bi-clipboard-check',
            'card_tag' => 'phase_1_card_tag',
            'card_strong' => 'phase_1_card_strong',
            'img' => 'assets/img/services/01_Discovery_Requirements_split_4096_clean.png',
            'wa_text' => 'page_services.hero_title',
        ],
        [
            'id' => 2,
            'icon' => 'bi-gear',
            'title' => 'phase_2',
            'tag' => 'IQ/OQ/PQ',
            'desc' => 'phase_2_desc',
            'items' => ['phase_2_item1', 'phase_2_item2', 'phase_2_item3', 'phase_2_item4', 'phase_2_item5'],
            'stats' => [
                ['num' => 'phase_2_stat1', 'label' => 'phase_2_stat1_label'],
                ['num' => 'phase_2_stat2', 'label' => 'phase_2_stat2_label'],
                ['num' => 'phase_2_stat3', 'label' => 'phase_2_stat3_label'],
            ],
            'card_icon' => 'bi-shield-check',
            'card_tag' => 'phase_2_card_tag',
            'card_strong' => 'phase_2_card_strong',
            'img' => 'assets/img/services/02_Konfigurasi_Validasi_split_4096_clean.png',
            'wa_text' => 'page_services.phase_2',
        ],
        [
            'id' => 3,
            'icon' => 'bi-people',
            'title' => 'phase_3',
            'tag' => 'Go-Live',
            'desc' => 'phase_3_desc',
            'items' => ['phase_3_item1', 'phase_3_item2', 'phase_3_item3', 'phase_3_item4', 'phase_3_item5'],
            'stats' => [
                ['num' => 'phase_3_stat1', 'label' => 'phase_3_stat1_label'],
                ['num' => 'phase_3_stat2', 'label' => 'phase_3_stat2_label'],
                ['num' => 'phase_3_stat3', 'label' => 'phase_3_stat3_label'],
            ],
            'card_icon' => 'bi-rocket-takeoff',
            'card_tag' => 'phase_3_card_tag',
            'card_strong' => 'phase_3_card_strong',
            'img' => 'assets/img/services/03_Training_GoLive_split_4096_clean.png',
            'wa_text' => 'page_services.phase_3',
        ],
        [
            'id' => 4,
            'icon' => 'bi-headset',
            'title' => 'phase_4',
            'tag' => '24/7 Support',
            'desc' => 'phase_4_desc',
            'items' => ['phase_4_item1', 'phase_4_item2', 'phase_4_item3', 'phase_4_item4', 'phase_4_item5'],
            'stats' => [
                ['num' => 'phase_4_stat1', 'label' => 'phase_4_stat1_label'],
                ['num' => 'phase_4_stat2', 'label' => 'phase_4_stat2_label'],
                ['num' => 'phase_4_stat3', 'label' => 'phase_4_stat3_label'],
            ],
            'card_icon' => 'bi-heart-pulse',
            'card_tag' => 'phase_4_card_tag',
            'card_strong' => 'phase_4_card_strong',
            'img' => 'assets/img/services/04_Dukungan_Berkelanjutan_split_4096_clean.png',
            'wa_text' => 'page_services.support_title',
        ],
    ];
@endphp

{{-- Services Page - Same design as section3 (features-tabs) --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.page_services.hero_title') }}</h1>
        <p class="mb-0">{{ __('messages.page_services.hero_subtitle') }}</p>
    </div>
</div>

<section id="lims" class="features-tabs section light-background">
    <div class="container">
        <div class="features-tabs-header" data-aos="fade-up">
            <h2 class="features-tabs-heading">{{ __('messages.page_services.phase_title') }}</h2>
            <p class="features-tabs-subtitle">{{ __('messages.page_services.hero_subtitle') }}</p>
        </div>

        <div class="features-tabs-card" data-aos="fade-up" data-aos-delay="100">
            <div class="features-tabs-nav-wrap">
                <ul class="nav nav-tabs features-tabs-nav" role="tablist">
                    @foreach ($tabs as $i => $tab)
                        <li class="nav-item">
                            <a class="nav-link {{ $i === 0 ? 'active' : '' }}" data-bs-toggle="tab"
                                data-bs-target="#services-tab-{{ $tab['id'] }}" role="tab">
                                <i class="bi {{ $tab['icon'] }}"></i>
                                <span>{{ __('messages.page_services.' . $tab['title']) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="tab-content features-tabs-content">
                @foreach ($tabs as $i => $tab)
                    <div class="tab-pane fade {{ $i === 0 ? 'active show' : '' }}" id="services-tab-{{ $tab['id'] }}"
                        role="tabpanel">
                        <div class="features-tabs-pane">
                            <div class="features-tabs-body">
                                <div class="features-tabs-meta">
                                    <span class="features-tabs-icon"><i class="bi {{ $tab['icon'] }}"></i></span>
                                    <h3 class="features-tabs-title">{{ __('messages.page_services.' . $tab['title']) }}</h3>
                                </div>
                                <p class="features-tabs-desc">{{ __('messages.page_services.' . $tab['desc']) }}</p>
                                <ul class="features-tabs-list">
                                    @foreach ($tab['items'] as $item)
                                        <li>
                                            <i class="bi bi-check2"></i>
                                            <span>{{ __('messages.page_services.' . $item) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="features-tabs-stats">
                                    @foreach ($tab['stats'] as $stat)
                                        <div class="features-tabs-stat">
                                            <span class="num">{{ __('messages.page_services.' . $stat['num']) }}</span>
                                            <span class="label">{{ __('messages.page_services.' . $stat['label']) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <a href="#" class="abifa-open-chat btn-features-tabs">
                                    <i class="bi bi-chat-dots-fill"></i>
                                    {{ __('messages.hero.btn_chat_ai') }}
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                            <div class="features-tabs-visual">
                                <div class="features-tabs-img-wrap">
                                    <img src="{{ asset($tab['img']) }}"
                                        alt="{{ __('messages.page_services.' . $tab['title']) }}" class="img-fluid"
                                        loading="lazy" style="max-width: 100%; height: auto;">
                                    <div class="features-tabs-badge">
                                        <i class="bi {{ $tab['card_icon'] }}"></i>
                                        <div>
                                            <span>{{ __('messages.page_services.' . $tab['card_tag']) }}</span>
                                            <strong>{{ __('messages.page_services.' . $tab['card_strong']) }}</strong>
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
</section>

{{-- LIMS Service Offerings Section --}}
<section id="lims-services" class="section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="features-tabs-heading mb-2">{{ __('messages.page_services.services_section_title') }}</h2>
            <p class="features-tabs-subtitle mx-auto">{{ __('messages.page_services.services_section_subtitle') }}</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-search"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_services.services_item1_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_services.services_item1_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-gear"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_services.services_item2_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_services.services_item2_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-shield-check"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_services.services_item3_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_services.services_item3_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="250">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-database"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_services.services_item4_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_services.services_item4_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_services.services_item5_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_services.services_item5_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="350">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-headset"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_services.services_item6_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_services.services_item6_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
