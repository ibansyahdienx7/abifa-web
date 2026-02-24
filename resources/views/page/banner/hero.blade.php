<!-- Hero Section -->
<section id="hero" class="hero section">
    <div class="container">
        <div class="hero-wrapper">

            <div class="hero-main-content text-center">
                <h1 class="hero-title" data-aos="zoom-in" data-aos-delay="200">
                    {{ __('messages.hero.title') }}<br>
                    <span class="typed" data-typed-items="{{ __('messages.hero.typed') }}"></span>
                </h1>

                <p class="hero-description" data-aos="fade-up" data-aos-delay="300">
                    {{ __('messages.hero.description', ['brand' => config('app.brand')]) }}
                </p>

                <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
                    <a href="{{ route('services') }}" class="action-btn primary">
                        <span>{{ __('messages.hero.btn_services') }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo,%20saya%20ingin%20bertanya%20tentang%20LIMS%20dan%20layanan%20PT%20Abifa%20Teknik%20Indonesia"
                        target="_blank" rel="noopener" class="action-btn secondary">
                        <i class="bi bi-whatsapp"></i>
                        <span>{{ __('messages.hero.btn_whatsapp') }}</span>
                    </a>
                </div>

                <div class="hero-image-showcase" data-aos="fade-up" data-aos-delay="500">
                    <div class="hero-video-wrapper">
                        <video class="hero-video" autoplay muted playsinline loop preload="metadata"
                            poster="{{ asset('assets/img/mockup-3.png') }}"
                            aria-label="{{ config('app.brand') }} - LIMS & Consulting">
                            <source src="{{ asset('assets/video/LIMS-1.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                    <div class="floating-card card-1" data-aos="fade-right" data-aos-delay="600">
                        <div class="card-content">
                            <div class="card-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="card-info">
                                <h4><span data-purecounter-start="0" data-purecounter-end="89"
                                        class="purecounter"></span>%</h4>
                                <p>{{ __('messages.hero.success_benchmark') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="floating-card card-2" data-aos="fade-left" data-aos-delay="700">
                        <div class="card-content">
                            <div class="card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="card-info">
                                <h4><span data-purecounter-start="0" data-purecounter-end="500"
                                        class="purecounter"></span>+</h4>
                                <p>{{ __('messages.hero.satisfied_clients') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section><!-- /Hero Section -->
