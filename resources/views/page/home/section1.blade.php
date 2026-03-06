<!-- About Section -->
<section id="about" class="about section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center justify-content-between g-lg-5">
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                <div class="image-wrapper">
                    <div class="about-brand-block d-flex flex-column align-items-center align-items-lg-start gap-3">
                        <span class="sitename">{{ config('app.brand') }}</span>
                        <img src="{{ asset('assets/img/iconlogo.png') }}"
                            class="about-section-logo-img rounded" loading="lazy"
                            alt="{{ config('app.brand') }} - {{ __('messages.about.title') }}">
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                <div class="content">
                    <h2 class="mb-4">{{ __('messages.about.title') }}</h2>
                    <h5 class="mb-4">{{ __('messages.about.subtitle', ['brand' => config('app.brand')]) }}</h5>

                    <p>{{ __('messages.about.description') }}</p>

                    <div class="features-list mt-5" data-aos="fade-up" data-aos-delay="400">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <i class="bi bi-bullseye"></i>
                                    <h5>{{ __('messages.about.mission') }}</h5>
                                    <p>{{ __('messages.about.mission_text') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <i class="bi bi-eye"></i>
                                    <h5>{{ __('messages.about.vision') }}</h5>
                                    <p>{{ __('messages.about.vision_text') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <i class="bi bi-award"></i>
                                    <h5>{{ __('messages.about.excellence') }}</h5>
                                    <p>{{ __('messages.about.excellence_text') }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <i class="bi bi-shield-check"></i>
                                    <h5>{{ __('messages.about.compliance') }}</h5>
                                    <p>{{ __('messages.about.compliance_text') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5" data-aos="fade-up" data-aos-delay="600">
                        <a href="{{ route('services') }}"
                            class="btn btn-primary me-3">{{ __('messages.about.btn_services') }}</a>
                        <a href="{{ route('about') }}" rel="noopener" class="btn btn-outline-primary">
                            {{ __('messages.about.btn_about') }} <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section><!-- /About Section -->
