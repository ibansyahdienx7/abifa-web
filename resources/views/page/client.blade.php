{{-- Client Logos Section - From master_client. Hide if empty --}}
@php
    $clientLogos = $clientLogos ?? [];
    $clientCount = count($clientLogos);
    $minSlidesForLoop = 12;
    $enableLoop = $clientCount >= $minSlidesForLoop;
@endphp
@if ($clientCount > 0)
    <section id="clients" class="clients section light-background">
        <div class="container" data-aos="fade-up">
            <div class="section-title text-center mb-5">
                <h2>{{ __('messages.clients.title') }}</h2>
                <p>{{ __('messages.clients.subtitle') }}</p>
            </div>

            <div class="client-slider-wrapper" data-swiper-nav-outside>
                <div class="client-logos-slider swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
                    <script type="application/json" class="swiper-config">
                {
                    "loop": true,
                    "speed": 600,
                    "autoplay": { "delay": 3500, "disableOnInteraction": false },
                    "slidesPerView": 2,
                    "spaceBetween": 20,
                    "centeredSlides": false,
                    "grabCursor": true,
                    "breakpoints": {
                        "576": { "slidesPerView": 3, "spaceBetween": 24 },
                        "768": { "slidesPerView": 4, "spaceBetween": 24 },
                        "992": { "slidesPerView": 5, "spaceBetween": 28 },
                        "1200": { "slidesPerView": 6, "spaceBetween": 28 }
                    }
                }
                </script>

                    <div class="swiper-wrapper">
                        @foreach ($clientLogos as $client)
                            @php
                                $isLargeLogo = in_array($client['name'], [
                                    'Konimex',
                                    'Badan Pengawas Obat dan Makanan',
                                    'Dexa Medica',
                                    'Chandra Asri Petrochemical',
                                ]);
                            @endphp
                            <div class="swiper-slide">
                                <div class="client-logo-item">
                                    <div class="client-logo-frame {{ $isLargeLogo ? 'client-logo-frame--large' : '' }}">
                                        @if (!empty($client['logo']) && is_file(public_path($client['logo'])))
                                            <img src="{{ asset($client['logo']) }}" alt="{{ $client['name'] }}"
                                                class="client-logo-img" loading="lazy">
                                        @else
                                            <div class="client-logo-placeholder">
                                                <span>{{ $client['name'] }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-navigation swiper-navigation--outside">
                    <div class="swiper-button-prev" aria-label="Previous"></div>
                    <div class="swiper-button-next" aria-label="Next"></div>
                </div>
            </div>
        </div>
    </section>
@else
    <section id="clients" class="clients section light-background">
        <div class="container" data-aos="fade-up">
            <div class="section-title text-center mb-5">
                <h2>{{ __('messages.clients.title') }}</h2>
                <p>{{ __('messages.clients.subtitle') }}</p>
            </div>

            <div class="client-slider-wrapper" data-swiper-nav-outside>
                <div class="client-logos-slider swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
                    @php
                        $clientLogos = [
                            [
                                'name' => 'Kalbe',
                                'logo' => 'assets/img/clients/kalbe.png',
                            ],
                            [
                                'name' => 'Badan Pengawas Obat dan Makanan',
                                'logo' => 'assets/img/clients/badanpom.png',
                            ],
                            [
                                'name' => 'Konimex',
                                'logo' => 'assets/img/clients/konimex-clear.png',
                            ],
                            [
                                'name' => 'Bintang Toedjoe',
                                'logo' => 'assets/img/clients/bintangtujuh.png',
                            ],
                            [
                                'name' => 'Sakafarma Laboratories',
                                'logo' => 'assets/img/clients/sakafarma.png',
                            ],
                            [
                                'name' => 'Kalbe Kalbio Global Medika',
                                'logo' => 'assets/img/clients/kalbeglobalmedika.png',
                            ],
                            [
                                'name' => 'Kimia Farma',
                                'logo' => 'assets/img/clients/kimiafarma.png',
                            ],
                            [
                                'name' => 'Dankos',
                                'logo' => 'assets/img/clients/dankos.webp',
                            ],
                            [
                                'name' => 'Dexa Medica',
                                'logo' => 'assets/img/clients/dexa.webp',
                            ],
                            [
                                'name' => 'Chandra Asri Petrochemical',
                                'logo' => 'assets/img/clients/chandraasri.webp',
                            ],
                            [
                                'name' => 'Cargill',
                                'logo' => 'assets/img/clients/cargill.png',
                            ],
                            [
                                'name' => 'Coca Cola',
                                'logo' => 'assets/img/clients/cocacola.png',
                            ],
                            [
                                'name' => 'Reckitt Benckiser',
                                'logo' => 'assets/img/clients/reckitt.webp',
                            ],
                            [
                                'name' => 'Prasetya Ulah Sakti Bhakti Prajaya',
                                'logo' => 'assets/img/clients/prasetyaulahsaktibhaktipraja.png',
                            ],
                            [
                                'name' => 'Bio Farma',
                                'logo' => 'assets/img/clients/biofarma.png',
                            ],
                        ];

                    @endphp
                    <script type="application/json" class="swiper-config">
                        {
                            "loop": true,
                            "speed": 600,
                            "autoplay": { "delay": 3500, "disableOnInteraction": false },
                            "slidesPerView": 2,
                            "spaceBetween": 20,
                            "centeredSlides": false,
                            "grabCursor": true,
                            "breakpoints": {
                                "576": { "slidesPerView": 1, "spaceBetween": 24 },
                                "768": { "slidesPerView": 2, "spaceBetween": 24 },
                                "992": { "slidesPerView": 4, "spaceBetween": 28 },
                                "1200": { "slidesPerView": 6, "spaceBetween": 28 }
                            }
                        }
                    </script>

                    <div class="swiper-wrapper">
                        @foreach ($clientLogos as $client)
                            @php
                                $isLargeLogo = in_array($client['name'], [
                                    'Konimex',
                                    'Badan Pengawas Obat dan Makanan',
                                    'Dexa Medica',
                                    'Chandra Asri Petrochemical',
                                ]);
                            @endphp
                            <div class="swiper-slide">
                                <div class="client-logo-item">
                                    <div class="client-logo-frame {{ $isLargeLogo ? 'client-logo-frame--large' : '' }}">
                                        @if (!empty($client['logo']) && is_file(public_path($client['logo'])))
                                            <img src="{{ asset($client['logo']) }}" alt="{{ $client['name'] }}"
                                                class="client-logo-img" loading="lazy">
                                        @else
                                            <div class="client-logo-placeholder">
                                                <span>{{ $client['name'] }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-navigation swiper-navigation--outside">
                    <div class="swiper-button-prev" aria-label="Previous"></div>
                    <div class="swiper-button-next" aria-label="Next"></div>
                </div>
            </div>
        </div>
    </section>
@endif
