<!-- Pricing Section -->
<section id="pricing" class="pricing section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>{{ __('messages.pricing.title') }}</h2>
        <p>{{ __('messages.pricing.subtitle') }}</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="zoom-in" data-aos-delay="200">
                <div class="pricing-card popular text-center p-5">
                    <div class="plan-header">
                        <div class="plan-icon mx-auto mb-3">
                            <i class="bi bi-whatsapp" style="font-size: 3rem;"></i>
                        </div>
                        <h3>{{ __('messages.pricing.consultation') }}</h3>
                        <p>{{ __('messages.pricing.consultation_desc') }}</p>
                    </div>
                    <div class="plan-pricing my-2">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo%20Marketing%20PT%20Abifa%20Teknik%20Indonesia,%20saya%20ingin%20bertanya%20tentang%20harga%20LIMS%20dan%20layanan%20konsultasi%20training"
                            target="_blank" rel="noopener" class="btn btn-success btn-lg px-5 py-3">
                            <i class="bi bi-whatsapp me-2"></i>{{ __('messages.pricing.btn_whatsapp') }}
                        </a>
                    </div>
                    <div class="plan-features text-start">
                        <ul>
                            <li><i class="bi bi-check-circle-fill"></i> {{ __('messages.pricing.feature_lims') }}</li>
                            <li><i class="bi bi-check-circle-fill"></i> {{ __('messages.pricing.feature_gxp') }}</li>
                            <li><i class="bi bi-check-circle-fill"></i> {{ __('messages.pricing.feature_training') }}
                            </li>
                            <li><i class="bi bi-check-circle-fill"></i> {{ __('messages.pricing.feature_cqv') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section><!-- /Pricing Section -->
