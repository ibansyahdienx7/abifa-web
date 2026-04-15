@php
    $currentRoute = $currentRoute ?? (request()->route()?->getName() ?? 'home');
    $landingMeta = [
        'landing.lims_indonesia' => [
            'title' => __('messages.seo.landing_lims_indonesia_title'),
            'description' => __('messages.seo.landing_lims_indonesia_description'),
        ],
        'landing.software_lims' => [
            'title' => __('messages.seo.landing_software_lims_title'),
            'description' => __('messages.seo.landing_software_lims_description'),
        ],
        'landing.implementasi_lims' => [
            'title' => __('messages.seo.landing_implementasi_lims_title'),
            'description' => __('messages.seo.landing_implementasi_lims_description'),
        ],
        'landing.konsultasi_lims' => [
            'title' => __('messages.seo.landing_konsultasi_lims_title'),
            'description' => __('messages.seo.landing_konsultasi_lims_description'),
        ],
        'landing.lims_farmasi' => [
            'title' => __('messages.seo.landing_lims_farmasi_title'),
            'description' => __('messages.seo.landing_lims_farmasi_description'),
        ],
        'landing.lims_pdam' => [
            'title' => __('messages.seo.landing_lims_pdam_title'),
            'description' => __('messages.seo.landing_lims_pdam_description'),
        ],
        'landing.lims_food_beverage' => [
            'title' => __('messages.seo.landing_lims_food_beverage_title'),
            'description' => __('messages.seo.landing_lims_food_beverage_description'),
        ],
        'landing.data_integrity_lims' => [
            'title' => __('messages.seo.landing_data_integrity_lims_title'),
            'description' => __('messages.seo.landing_data_integrity_lims_description'),
        ],
        'landing.gxp_indonesia' => [
            'title' => __('messages.seo.landing_gxp_indonesia_title'),
            'description' => __('messages.seo.landing_gxp_indonesia_description'),
        ],
    ];
    $meta = $landingMeta[$currentRoute] ?? null;
    $title = $meta['title'] ?? config('app.brand');
    $desc = $meta['description'] ?? '';
@endphp

<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ $title }}</h1>
        @if($desc)
            <p class="mb-0">{{ $desc }}</p>
        @endif
        <div class="mt-4 d-flex flex-wrap gap-2">
            <a href="#" class="abifa-open-chat btn btn-info d-inline-flex align-items-center gap-2">
                <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
                {{ __('messages.hero.btn_chat_ai') }}
            </a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light d-inline-flex align-items-center gap-2">
                <i class="bi bi-envelope" aria-hidden="true"></i>
                {{ __('messages.nav.contact') }}
            </a>
        </div>
    </div>
</div>

<div data-aos="fade-up" data-aos-delay="30">
    @include('page.home.section8')
</div>

<div data-aos="fade-up" data-aos-delay="30">
    @include('page.home.section9')
</div>
