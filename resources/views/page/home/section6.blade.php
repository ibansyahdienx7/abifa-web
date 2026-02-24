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
                    <div class="p-4 rounded"
                        style="background: var(--surface-color); border: 1px solid color-mix(in srgb, var(--default-color), transparent 90%);">
                        <h4 class="text-center mb-4">{{ __('messages.testimonial.form_title') }}</h4>
                        <p class="text-center text-white small mb-4">{{ __('messages.testimonial.form_subtitle') }}</p>

                        <form action="{{ route('testimonial.submit') }}" method="post"
                            class="testimonial-form testimonial-ajax-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.email') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.company') }}</label>
                                    <input type="text" name="company" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('messages.testimonial.position') }}</label>
                                    <input type="text" name="position" class="form-control">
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

    <style>
        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), color-mix(in srgb, var(--accent-color), black 20%));
            color: var(--contrast-color);
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .testimonial .rating-display {
            display: flex;
            gap: 2px;
            align-items: center;
        }
        .testimonial .rating-display.stars-five-display {
            gap: 2px;
        }
        .testimonial .rating-display i {
            font-size: 0.9rem;
        }
        .testimonial .rating-display i.active {
            color: #ffc107;
        }
        .testimonial .rating-display i.star-flip {
            transform: scaleX(-1);
        }
        .testimonial .rating .opacity-25 {
            opacity: 0.25;
            color: #ddd !important;
        }

        .star-rating-input .stars-five {
            display: flex;
            gap: 4px;
        }

        .star-rating-input .star-box {
            position: relative;
            width: 36px;
            height: 36px;
            cursor: pointer;
        }

        .star-rating-input .star-box .zone {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 50%;
            z-index: 2;
            transition: background 0.15s;
        }

        .star-rating-input .star-box .zone:hover {
            background: color-mix(in srgb, var(--accent-color), transparent 90%);
        }

        .star-rating-input .star-box .zone-left { left: 0; }
        .star-rating-input .star-box .zone-right { right: 0; }

        .star-rating-input .star-box i {
            position: absolute;
            inset: 0;
            font-size: 1.75rem;
            color: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
            pointer-events: none;
        }

        .star-rating-input .star-box i.icon-half {
            transform: scaleX(-1);
        }

        .star-rating-input .star-box i.icon-empty { opacity: 1; }
        .star-rating-input .star-box i.icon-half,
        .star-rating-input .star-box i.icon-full { opacity: 0; }

        .star-rating-input .star-box.fill-empty i.icon-empty { opacity: 1; }
        .star-rating-input .star-box.fill-empty i.icon-half,
        .star-rating-input .star-box.fill-empty i.icon-full { opacity: 0; }

        .star-rating-input .star-box.fill-half i.icon-empty,
        .star-rating-input .star-box.fill-full i.icon-empty { opacity: 0; }
        .star-rating-input .star-box.fill-half i.icon-half { opacity: 1; color: var(--accent-color); }
        .star-rating-input .star-box.fill-half i.icon-full { opacity: 0; }
        .star-rating-input .star-box.fill-full i.icon-full { opacity: 1; color: var(--accent-color); }
        .star-rating-input .star-box.fill-full i.icon-half { opacity: 0; }

        .testimonial-form .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.5rem;
            border-radius: 50px;
            background: var(--accent-color);
            border: none;
            color: var(--contrast-color);
            font-weight: 600;
            transition: all 0.3s;
        }

        .testimonial-form .submit-btn:hover {
            background: color-mix(in srgb, var(--accent-color), black 15%);
            color: var(--contrast-color);
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.testimonial-ajax-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    var f = this,
                        loading = f.querySelector('.loading'),
                        err = f.querySelector('.error-message'),
                        sent = f.querySelector('.sent-message');
                    loading.classList.remove('d-none');
                    loading.classList.add('d-block');
                    err.classList.add('d-none');
                    sent.classList.add('d-none');
                    fetch(f.action, {
                            method: 'POST',
                            body: new FormData(f),
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'text/plain'
                            }
                        })
                        .then(function(r) {
                            return r.text().then(function(t) {
                                return {
                                    ok: r.ok,
                                    text: t
                                };
                            });
                        })
                        .then(function(o) {
                            loading.classList.remove('d-block');
                            loading.classList.add('d-none');
                            if (o.ok && o.text.trim() === 'OK') {
                                sent.classList.remove('d-none');
                                sent.classList.add('d-block');
                                f.reset();
                                f.querySelectorAll('.star-rating-input').forEach(function(c) {
                                    var input = c.querySelector('.rating-value');
                                    if (input) input.value = 5;
                                    c.querySelectorAll('.star-box').forEach(function(b) { b.className = 'star-box fill-full'; });
                                    var lbl = c.querySelector('.rating-label');
                                    if (lbl) lbl.textContent = '5/5';
                                });
                            } else {
                                err.textContent = o.text || 'Submission failed';
                                err.classList.remove('d-none');
                                err.classList.add('d-block');
                            }
                        })
                        .catch(function(ex) {
                            loading.classList.remove('d-block');
                            err.textContent = ex.message || 'Network error';
                            err.classList.remove('d-none');
                        });
                });
            });
            document.querySelectorAll('.star-rating-input').forEach(function(container) {
                var boxes = container.querySelectorAll('.star-box');
                var input = container.querySelector('.rating-value');
                var label = container.querySelector('.rating-label');
                var currentValue = 5;

                function fillClass(v, starIndex) {
                    var s = starIndex;
                    if (v >= s) return 'fill-full';
                    if (v >= s - 0.5) return 'fill-half';
                    return 'fill-empty';
                }

                function updateDisplay(value) {
                    var v = parseFloat(value);
                    boxes.forEach(function(b, i) {
                        b.className = 'star-box ' + fillClass(v, i + 1);
                    });
                    if (label) label.textContent = v + '/5';
                }

                boxes.forEach(function(box) {
                    box.querySelectorAll('.zone').forEach(function(zone) {
                        zone.addEventListener('click', function() {
                            var v = parseFloat(zone.dataset.value);
                            currentValue = v;
                            if (input) input.value = v;
                            updateDisplay(v);
                        });
                        zone.addEventListener('mouseenter', function() {
                            updateDisplay(parseFloat(zone.dataset.value));
                        });
                    });
                });

                container.addEventListener('mouseleave', function() {
                    updateDisplay(input ? input.value : currentValue);
                });

                updateDisplay(input ? input.value : 5);
            });
        });
    </script>
</section>
