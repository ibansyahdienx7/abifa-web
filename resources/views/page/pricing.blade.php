{{-- Pricing Page - Unique content different from home section8 --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.page_pricing.hero_title') }}</h1>
        <p class="mb-0">{{ __('messages.page_pricing.hero_subtitle') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">{{ __('messages.page_pricing.package_title') }}</h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="pricing-card p-4 rounded h-100" style="background: var(--surface-color);">
                    <h5 class="text-warning mb-3">{{ __('messages.page_pricing.package_starter') }}</h5>
                    <p class="text-white mb-0">{{ __('messages.page_pricing.package_starter_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="pricing-card p-4 rounded h-100 border border-warning"
                    style="background: var(--surface-color);">
                    <span class="badge bg-warning text-dark mb-2">Popular</span>
                    <h5 class="text-warning mb-3">{{ __('messages.page_pricing.package_pro') }}</h5>
                    <p class="text-white mb-0">{{ __('messages.page_pricing.package_pro_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="pricing-card p-4 rounded h-100" style="background: var(--surface-color);">
                    <h5 class="text-warning mb-3">{{ __('messages.page_pricing.package_enterprise') }}</h5>
                    <p class="text-white mb-0">{{ __('messages.page_pricing.package_enterprise_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5 Faktor Harga LIMS --}}
<section class="section light-background">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="features-tabs-heading mb-2">{{ __('messages.page_pricing.pricing_factors_title') }}</h2>
            <p class="features-tabs-subtitle mx-auto">{{ __('messages.page_pricing.pricing_factors_subtitle') }}</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_pricing.price1_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_pricing.price1_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-grid-3x3-gap"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_pricing.price2_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_pricing.price2_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-gear-wide-connected"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_pricing.price3_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_pricing.price3_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="250">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-headset"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_pricing.price4_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_pricing.price4_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="services-offering-card p-4 h-100">
                    <div class="services-offering-icon mb-3"><i class="bi bi-credit-card"></i></div>
                    <h5 class="services-offering-title mb-2">{{ __('messages.page_pricing.price5_title') }}</h5>
                    <p class="services-offering-desc mb-0">{{ __('messages.page_pricing.price5_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="p-5 rounded text-center"
                    style="background: var(--surface-color); border: 2px dashed var(--accent-color);">
                    <h4 class="mb-3">{{ __('messages.page_pricing.custom_title') }}</h4>
                    <p class="text-white mb-4">{{ __('messages.page_pricing.custom_desc') }}</p>
                    <div class="mb-4">
                        <h6 class="mb-3">{{ __('messages.page_pricing.includes_title') }}</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i
                                    class="bi bi-check2 text-info me-2"></i>{{ __('messages.page_pricing.include_1') }}
                            </li>
                            <li class="mb-2"><i
                                    class="bi bi-check2 text-info me-2"></i>{{ __('messages.page_pricing.include_2') }}
                            </li>
                            <li class="mb-2"><i
                                    class="bi bi-check2 text-info me-2"></i>{{ __('messages.page_pricing.include_3') }}
                            </li>
                            <li class="mb-2"><i
                                    class="bi bi-check2 text-info me-2"></i>{{ __('messages.page_pricing.include_4') }}
                            </li>
                        </ul>
                    </div>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo,%20saya%20ingin%20bertanya%20tentang%20harga%20dan%20paket%20{{ config('app.brand') }}"
                        target="_blank" rel="noopener" class="btn btn-info btn-lg text-dark">
                        {{ __('messages.page_pricing.btn_get_product') }} <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
