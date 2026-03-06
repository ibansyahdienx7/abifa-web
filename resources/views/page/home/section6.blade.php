{{-- Testimonials Section - Reviews from DB + Submit form --}}
@php
    $testimonials = $testimonials ?? collect();
    $hasTestimonials = $testimonials->isNotEmpty();
@endphp
<section id="testimonials" class="testimonials section">

    <div class="container section-title" data-aos="fade-up">
        <h2>{{ __('messages.testimonial.title') }}</h2>
        <p>{{ __('messages.testimonial.subtitle') }}</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        @if ($hasTestimonials)
            @php
                $slideCount = $testimonials->count();
                $minSlidesForLoop = 6;
                $enableLoop = $slideCount >= $minSlidesForLoop;
            @endphp
            <div class="testimonial-slider swiper init-swiper">
                <script type="application/json" class="swiper-config">
                {
                    "loop": {{ $enableLoop ? 'true' : 'false' }},
                    "speed": 600,
                    "autoplay": { "delay": 4000 },
                    "slidesPerView": 1,
                    "spaceBetween": 30,
                    "navigation": { "nextEl": ".testimonial-slider .swiper-button-next", "prevEl": ".testimonial-slider .swiper-button-prev" },
                    "breakpoints": { "768": { "slidesPerView": 2 }, "1200": { "slidesPerView": 3 } }
                }
            </script>
                <div class="swiper-wrapper">
                    @foreach ($testimonials as $t)
                        <div class="swiper-slide">
                            <div class="testimonial-item" data-aos="zoom-in">
                                <div class="testimonial-header">
                                    <div class="testimonial-avatar">{{ strtoupper(substr($t->name, 0, 2)) }}</div>
                                    <div class="rating rating-display stars-five-display" title="{{ $t->rating }}/5">
                                        @for ($s = 1; $s <= 5; $s++)
                                            @php
                                                $r = (float) $t->rating;
                                                $show = $r >= $s ? 'full' : ($r >= $s - 0.5 ? 'half' : 'empty');
                                            @endphp
                                            @if ($show === 'full')
                                                <i class="bi bi-star-fill active"></i>
                                            @elseif ($show === 'half')
                                                <i class="bi bi-star-half active star-flip"></i>
                                            @else
                                                <i class="bi bi-star opacity-25"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                                <div class="testimonial-body">
                                    <p>{{ $t->message }}</p>
                                </div>
                                <div class="testimonial-footer">
                                    <h5>{{ $t->name }}</h5>
                                    <span>{{ $t->position ?? ($t->company ?? __('messages.hero.satisfied_clients')) }}</span>
                                    <div class="quote-icon"><i class="bi bi-chat-quote-fill"></i></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-navigation">
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        @else
            <div class="text-center py-5" data-aos="fade-up">
                <p class="text-white mb-0">{{ __('messages.testimonial.form_subtitle') }}</p>
            </div>
        @endif

        {{-- Submit Review Form --}}
        <div class="testimonial-form-wrapper mt-5" data-aos="fade-up" data-aos-delay="200">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="p-4 rounded page-card-surface">
                        <h4 class="text-center mb-4">{{ __('messages.testimonial.form_title') }}</h4>
                        <p class="text-center text-white small mb-4">{{ __('messages.testimonial.form_subtitle') }}</p>

                        <form action="{{ route('testimonial.submit') }}" method="post"
                            class="testimonial-form testimonial-ajax-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="{{ __('messages.testimonial.name') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.email') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" placeholder="{{ __('messages.testimonial.email') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.company') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="company" class="form-control" placeholder="{{ __('messages.testimonial.company') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.position') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="position" class="form-control" placeholder="{{ __('messages.testimonial.position') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">{{ __('messages.testimonial.rating') }} <span
                                            class="text-danger">*</span></label>
                                    <div class="star-rating-input d-flex gap-1 align-items-center flex-wrap">
                                        <div class="stars-five">
                                            @for ($s = 1; $s <= 5; $s++)
                                            <div class="star-box" data-star="{{ $s }}">
                                                <span class="zone zone-left" data-value="{{ $s - 0.5 }}" title="{{ $s - 0.5 }}/5"></span>
                                                <span class="zone zone-right" data-value="{{ $s }}" title="{{ $s }}/5"></span>
                                                <i class="bi bi-star icon-empty"></i>
                                                <i class="bi bi-star-half icon-half"></i>
                                                <i class="bi bi-star-fill icon-full"></i>
                                            </div>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" value="5" class="rating-value">
                                        <span class="ms-2 small text-white rating-label">5/5</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">{{ __('messages.testimonial.message') }} <span
                                            class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control" rows="4" required
                                        placeholder="{{ __('messages.testimonial.message') }}"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="loading d-none">Loading</div>
                                    <div class="error-message d-none"></div>
                                    <div class="sent-message d-none">{{ __('messages.testimonial.submitted') }}</div>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="submit-btn">
                                        <span>{{ __('messages.testimonial.submit') }}</span>
                                        <i class="bi bi-send"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
