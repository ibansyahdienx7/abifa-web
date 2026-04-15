<!-- Hero Section -->
<section id="hero" class="hero section">
    <div class="container">
        <div class="hero-wrapper">

            <div class="hero-main-content text-center">
                <h1 class="hero-title" data-aos="zoom-in" data-aos-delay="200">
                    {{ __('messages.hero.title_before') }}<span class="typed" data-typed-items="{{ __('messages.hero.typed') }}"></span>{{ __('messages.hero.title_after') }}
                </h1>

                <p class="hero-description" data-aos="fade-up" data-aos-delay="300">
                    {{ __('messages.hero.description', ['brand' => config('app.brand')]) }}
                </p>

                <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
                    <a href="{{ route('services') }}" class="action-btn primary">
                        <span>{{ __('messages.hero.btn_services') }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#" class="abifa-open-chat action-btn secondary">
                        <i class="bi bi-chat-dots-fill"></i>
                        <span>{{ __('messages.hero.btn_chat_ai') }}</span>
                    </a>
                </div>

                <div class="hero-image-showcase" data-aos="fade-up" data-aos-delay="500">
                    <button type="button" class="glitchbox-trigger" id="hero-glitchbox-trigger"
                        aria-label="{{ __('messages.hero.watch_video', ['brand' => config('app.brand')]) }}">
                        <span class="glitchbox-trigger-inner">
                            <span class="glitchbox-poster-wrap">
                                <img src="{{ asset('assets/img/iconabifa.png') }}" alt="{{ config('app.brand') }} - LIMS"
                                    class="glitchbox-poster" loading="lazy" width="640" height="360">
                                <span class="glitchbox-play" aria-hidden="true">
                                    <i class="bi bi-play-fill"></i>
                                </span>
                            </span>
                        </span>
                    </button>

                    {{-- Glitchbox Modal: video plays when opened --}}
                    <div class="glitchbox-modal" id="hero-glitchbox-modal" role="dialog" aria-modal="true"
                        aria-labelledby="glitchbox-title" aria-hidden="true">
                        <div class="glitchbox-backdrop" data-glitchbox-close></div>
                        <div class="glitchbox-dialog">
                            <div class="glitchbox-content">
                                <button type="button" class="glitchbox-close" data-glitchbox-close
                                    aria-label="{{ __('messages.common.close') }}">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                <h2 id="glitchbox-title" class="glitchbox-title visually-hidden">
                                    {{ config('app.brand') }} - {{ __('messages.hero.watch_video_short') }}
                                </h2>
                                <div class="glitchbox-video-wrap">
                                    <video class="glitchbox-video" id="hero-glitchbox-video" playsinline controls
                                        preload="metadata" poster="{{ asset('assets/img/mockup-3.png') }}"
                                        aria-label="{{ config('app.brand') }} - LIMS & Consulting">
                                        <source src="{{ asset('assets/video/LIMS-1.mp4') }}" type="video/mp4">
                                    </video>
                                </div>
                            </div>
                        </div>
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

<script>
    (function () {
        function initGlitchbox() {
            var trigger = document.getElementById('hero-glitchbox-trigger');
            var modal = document.getElementById('hero-glitchbox-modal');
            var video = document.getElementById('hero-glitchbox-video');
            if (!trigger || !modal || !video) return;

            function openGlitchbox() {
                modal.classList.add('glitchbox-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                document.addEventListener('keydown', onEscape);
                requestAnimationFrame(function () { video.play().catch(function () {}); });
            }

            function closeGlitchbox() {
                modal.classList.remove('glitchbox-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                document.removeEventListener('keydown', onEscape);
                video.pause();
            }

            function onEscape(e) {
                if (e.key === 'Escape') closeGlitchbox();
            }

            trigger.addEventListener('click', function (e) { e.preventDefault(); openGlitchbox(); });
            modal.querySelectorAll('[data-glitchbox-close]').forEach(function (el) {
                el.addEventListener('click', closeGlitchbox);
            });
            modal.addEventListener('click', function (e) {
                if (e.target === modal || e.target.classList.contains('glitchbox-backdrop')) closeGlitchbox();
            });
        }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initGlitchbox);
        else initGlitchbox();
    })();
</script>
