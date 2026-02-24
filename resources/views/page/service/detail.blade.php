@php
    $m = 'messages.page_service_detail.' . $serviceKey;
@endphp
{{-- Service Detail Page - Dynamic content based on $serviceKey --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __($m . '.hero_title') }}</h1>
        <p class="mb-0">{{ __($m . '.hero_subtitle') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto" data-aos="fade-up">
                <p class="lead text-white-50">{{ __($m . '.intro') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section light-background">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-box-seam"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __($m . '.feature1_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __($m . '.feature1_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-shield-check"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __($m . '.feature2_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __($m . '.feature2_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-graph-up-arrow"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __($m . '.feature3_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __($m . '.feature3_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container text-center" data-aos="fade-up">
        <h3 class="mb-4">{{ __($m . '.cta_title') }}</h3>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text={{ urlencode(__($m . '.hero_title')) }}"
            target="_blank" rel="noopener" class="btn btn-info btn-lg text-dark">
            <i class="bi bi-whatsapp me-2"></i>{{ __($m . '.cta_btn') }}
        </a>
    </div>
</section>
