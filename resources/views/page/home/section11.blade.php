{{-- LIMS Product Section --}}
<section id="lims-product" class="section light-background">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="section-title">
            <h2>{{ __('messages.page_about.lims_products_title') }}</h2>
            <p>{{ __('messages.page_about.lims_products_desc') }}</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="about-chart-card p-4 rounded h-100"
                    style="background: var(--surface-color); border: 1px solid rgba(255,255,255,0.06);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 48px; height: 48px; background: color-mix(in srgb, var(--accent-color), transparent 85%);">
                            <i class="bi bi-box-seam" style="color: var(--accent-color); font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <h5 class="mb-2" style="color: var(--heading-color);">
                        {{ __('messages.page_about.product_sample') }}</h5>
                    <p class="small text-white-50 mb-0">{{ __('messages.page_about.product_sample_desc') }}</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="about-chart-card p-4 rounded h-100"
                    style="background: var(--surface-color); border: 1px solid rgba(255,255,255,0.06);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 48px; height: 48px; background: color-mix(in srgb, var(--accent-color), transparent 85%);">
                            <i class="bi bi-shield-check" style="color: var(--accent-color); font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <h5 class="mb-2" style="color: var(--heading-color);">
                        {{ __('messages.page_about.product_quality') }}</h5>
                    <p class="small text-white-50 mb-0">{{ __('messages.page_about.product_quality_desc') }}</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="about-chart-card p-4 rounded h-100"
                    style="background: var(--surface-color); border: 1px solid rgba(255,255,255,0.06);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 48px; height: 48px; background: color-mix(in srgb, var(--accent-color), transparent 85%);">
                            <i class="bi bi-graph-up-arrow" style="color: var(--accent-color); font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <h5 class="mb-2" style="color: var(--heading-color);">
                        {{ __('messages.page_about.product_reporting') }}</h5>
                    <p class="small text-white-50 mb-0">{{ __('messages.page_about.product_reporting_desc') }}</p>
                </div>
            </div>
        </div>

        <!-- CTA Block -->
        <div class="about-mockup-cta mt-5" data-aos="fade-up" data-aos-delay="400">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="about-mockup-cta__badge">LIMS</span>
                    <h3 class="mb-2" style="color: var(--heading-color);">
                        {{ __('messages.page_about.cta_product_title') }}</h3>
                    <p class="text-white-50 mb-0">{{ __('messages.page_about.cta_product_desc') }}</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo%20{{ urlencode(config('app.brand')) }},%20saya%20ingin%20bertanya%20tentang%20produk%20LIMS"
                        target="_blank" rel="noopener" class="btn btn-info me-2">
                        <i class="bi bi-whatsapp me-2"></i>{{ __('messages.services.lims_btn') }}
                    </a>
                    <a href="{{ route('contact') }}"
                        class="btn btn-outline-info">{{ __('messages.contact.title') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
