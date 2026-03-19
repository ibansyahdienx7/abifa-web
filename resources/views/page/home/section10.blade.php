<!-- Team Section -->
<section id="team" class="team section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="team-header" data-aos="fade-up" data-aos-delay="200">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2>{{ __('messages.team.title') }}</h2>
                    <p>{{ __('messages.team.description') }}</p>
                </div>
                <div class="col-lg-6 d-flex justify-content-lg-end">
                    <div class="team-controls">
                        <button class="team-control-btn team-prev"><i class="bi bi-chevron-left"></i></button>
                        <button class="team-control-btn team-next"><i class="bi bi-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="team-slider swiper init-swiper" data-aos="fade-up" data-aos-delay="300">
            <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 700,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": 1,
          "spaceBetween": 30,
          "navigation": {
            "nextEl": ".team-next",
            "prevEl": ".team-prev"
          },
          "breakpoints": {
            "576": {
              "slidesPerView": 2,
              "spaceBetween": 20
            },
            "992": {
              "slidesPerView": 3,
              "spaceBetween": 30
            },
            "1200": {
              "slidesPerView": 4,
              "spaceBetween": 30
            }
          }
        }
      </script>
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('assets/img/person/person-m-3.webp') }}" class="img-fluid" alt=""
                                loading="lazy">
                            <div class="member-social">
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-content">
                            <h3>{{ __('messages.team.member1_name') }}</h3>
                            <span>{{ __('messages.team.member1_role') }}</span>
                            <p>{{ __('messages.team.member1_desc') }}</p>
                        </div>
                    </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('assets/img/person/person-f-5.webp') }}" class="img-fluid" alt=""
                                loading="lazy">
                            <div class="member-social">
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-content">
                            <h3>{{ __('messages.team.member2_name') }}</h3>
                            <span>{{ __('messages.team.member2_role') }}</span>
                            <p>{{ __('messages.team.member2_desc') }}</p>
                        </div>
                    </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('assets/img/person/person-m-8.webp') }}" class="img-fluid" alt=""
                                loading="lazy">
                            <div class="member-social">
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-content">
                            <h3>{{ __('messages.team.member3_name') }}</h3>
                            <span>{{ __('messages.team.member3_role') }}</span>
                            <p>{{ __('messages.team.member3_desc') }}</p>
                        </div>
                    </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('assets/img/person/person-f-9.webp') }}" class="img-fluid" alt=""
                                loading="lazy">
                            <div class="member-social">
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-content">
                            <h3>{{ __('messages.team.member4_name') }}</h3>
                            <span>{{ __('messages.team.member4_role') }}</span>
                            <p>{{ __('messages.team.member4_desc') }}</p>
                        </div>
                    </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('assets/img/person/person-m-12.webp') }}" class="img-fluid" alt=""
                                loading="lazy">
                            <div class="member-social">
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-content">
                            <h3>{{ __('messages.team.member5_name') }}</h3>
                            <span>{{ __('messages.team.member5_role') }}</span>
                            <p>{{ __('messages.team.member5_desc') }}</p>
                        </div>
                    </div>
                </div><!-- End slide item -->

                <div class="swiper-slide">
                    <div class="team-member">
                        <div class="member-image">
                            <img src="{{ asset('assets/img/person/person-f-7.webp') }}" class="img-fluid" alt=""
                                loading="lazy">
                            <div class="member-social">
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
                                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        <div class="member-content">
                            <h3>{{ __('messages.team.member6_name') }}</h3>
                            <span>{{ __('messages.team.member6_role') }}</span>
                            <p>{{ __('messages.team.member6_desc') }}</p>
                        </div>
                    </div>
                </div><!-- End slide item -->

            </div>
        </div>

    </div>
</section><!-- /Team Section -->
