{{-- About Page - Unique content different from home section1 --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.page_about.hero_title', ['brand' => config('app.brand')]) }}</h1>
        <p class="mb-0">{{ __('messages.page_about.hero_subtitle') }}</p>
    </div>
</div>

{{-- Intro: LIMS Product Provider --}}
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto text-center" data-aos="fade-up">
                {{-- <h2 class="mb-4">{{ __('messages.page_about.intro_title') }}</h2> --}}
                <p class="lead text-white-50">
                    {{ __('messages.page_about.intro_desc', ['brand' => config('app.brand')]) }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Mockup 1: Testimonial Quote --}}
<section class="section light-background">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up">
                <div class="about-mockup-quote">
                    <div class="about-mockup-quote__icon">
                        <i class="bi bi-quote"></i>
                    </div>
                    <blockquote class="about-mockup-quote__text">
                        "{{ __('messages.page_about.founder_quote') }}"
                    </blockquote>
                    <div class="about-mockup-quote__author">
                        <div class="about-mockup-quote__avatar">HP</div>
                        <div>
                            <strong class="text-white">{{ __('messages.page_about.founder_name') }}</strong>
                            <span class="text-white-50 d-block small">{{ __('messages.page_about.founder_title') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LIMS Products --}}
<section class="section light-background">
    <div class="container">
        <h2 class="text-center mb-2" data-aos="fade-up">{{ __('messages.page_about.lims_products_title') }}</h2>
        <p class="text-center text-white-50 mb-5" data-aos="fade-up">{{ __('messages.page_about.lims_products_desc') }}
        </p>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4 rounded h-100"
                    style="background: var(--surface-color); border: 1px solid rgba(255,255,255,0.06);">
                    <i class="bi bi-box-seam text-warning fs-2 mb-3 d-block"></i>
                    <h5 class="text-warning mb-3">{{ __('messages.page_about.product_sample') }}</h5>
                    <p class="mb-0 text-white-50">{{ __('messages.page_about.product_sample_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4 rounded h-100"
                    style="background: var(--surface-color); border: 1px solid rgba(255,255,255,0.06);">
                    <i class="bi bi-shield-check text-warning fs-2 mb-3 d-block"></i>
                    <h5 class="text-warning mb-3">{{ __('messages.page_about.product_quality') }}</h5>
                    <p class="mb-0 text-white-50">{{ __('messages.page_about.product_quality_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-4 rounded h-100"
                    style="background: var(--surface-color); border: 1px solid rgba(255,255,255,0.06);">
                    <i class="bi bi-graph-up-arrow text-warning fs-2 mb-3 d-block"></i>
                    <h5 class="text-warning mb-3">{{ __('messages.page_about.product_reporting') }}</h5>
                    <p class="mb-0 text-white-50">{{ __('messages.page_about.product_reporting_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Charts: Donut & Bar --}}
<section class="section light-background">
    <div class="container">
        <h2 class="text-center mb-2" data-aos="fade-up">{{ __('messages.page_about.charts_title') }}</h2>
        <p class="text-center text-white-50 mb-5" data-aos="fade-up">{{ __('messages.page_about.charts_subtitle') }}
        </p>
        <div class="row g-4 align-items-start">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="about-chart-card p-4 rounded h-100" style="background: var(--surface-color);">
                    <h6 class="text-warning mb-2">{{ __('messages.page_about.chart_industry_title') }}</h6>
                    <p class="small text-white-50 mb-3">{{ __('messages.page_about.chart_industry_desc') }}</p>
                    <div class="position-relative" style="height: 220px;">
                        <canvas id="aboutChartIndustry"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="about-chart-card p-4 rounded h-100" style="background: var(--surface-color);">
                    <h6 class="text-warning mb-2">{{ __('messages.page_about.chart_services_title') }}</h6>
                    <p class="small text-white-50 mb-3">{{ __('messages.page_about.chart_services_desc') }}</p>
                    <div class="position-relative" style="height: 220px;">
                        <canvas id="aboutChartServices"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="about-chart-card p-4 rounded h-100" style="background: var(--surface-color);">
                    <h6 class="text-warning mb-2">{{ __('messages.page_about.chart_capabilities_title') }}</h6>
                    <p class="small text-white-50 mb-3">{{ __('messages.page_about.chart_capabilities_desc') }}</p>
                    <div class="position-relative" style="height: 220px;">
                        <canvas id="aboutChartCapabilities"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Industries --}}
<section class="section">
    <div class="container">
        <h2 class="text-center mb-2" data-aos="fade-up">{{ __('messages.page_about.industries_title') }}</h2>
        <p class="text-center text-white-50 mb-5" data-aos="fade-up">{{ __('messages.page_about.industries_desc') }}
        </p>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4 rounded text-center h-100" style="background: var(--surface-color);">
                    <i class="bi bi-capsule text-warning fs-1 mb-2"></i>
                    <h6 class="text-warning mb-2">{{ __('messages.page_about.industries_pharma') }}</h6>
                    <p class="mb-0 small text-white-50">{{ __('messages.page_about.industries_pharma_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4 rounded text-center h-100" style="background: var(--surface-color);">
                    <i class="bi bi-droplet text-warning fs-1 mb-2"></i>
                    <h6 class="text-warning mb-2">{{ __('messages.page_about.industries_bio') }}</h6>
                    <p class="mb-0 small text-white-50">{{ __('messages.page_about.industries_bio_desc') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-4 rounded text-center h-100" style="background: var(--surface-color);">
                    <i class="bi bi-cup-hot text-warning fs-1 mb-2"></i>
                    <h6 class="text-warning mb-2">{{ __('messages.page_about.industries_food') }}</h6>
                    <p class="mb-0 small text-white-50">{{ __('messages.page_about.industries_food_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mockup 2: Stats Highlight --}}
<section class="section">
    <div class="container">
        <div class="about-mockup-stats" data-aos="fade-up">
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="about-mockup-stats__item">
                        <span class="about-mockup-stats__number">15+</span>
                        <span class="about-mockup-stats__label">Years Experience</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="about-mockup-stats__item">
                        <span class="about-mockup-stats__number">50+</span>
                        <span class="about-mockup-stats__label">Labs Certified</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="about-mockup-stats__item">
                        <span class="about-mockup-stats__number">100+</span>
                        <span class="about-mockup-stats__label">Projects Done</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="about-mockup-stats__item">
                        <span class="about-mockup-stats__number">24/7</span>
                        <span class="about-mockup-stats__label">Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <h2 class="mb-4">{{ __('messages.page_about.timeline_title') }}</h2>
                <div class="timeline-style">
                    <div class="d-flex gap-3 mb-4">
                        <span class="badge bg-warning text-dark">2014</span>
                        <p class="mb-0">{{ __('messages.page_about.timeline_2014') }}</p>
                    </div>
                    <div class="d-flex gap-3 mb-4">
                        <span class="badge bg-warning text-dark">2016</span>
                        <p class="mb-0">{{ __('messages.page_about.timeline_2016') }}</p>
                    </div>
                    <div class="d-flex gap-3 mb-4">
                        <span class="badge bg-warning text-dark">2019</span>
                        <p class="mb-0">{{ __('messages.page_about.timeline_2019') }}</p>
                    </div>
                    <div class="d-flex gap-3 mb-4">
                        <span class="badge bg-warning text-dark">2024</span>
                        <p class="mb-0">{{ __('messages.page_about.timeline_2024') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section light-background">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">{{ __('messages.page_about.why_title') }}</h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4 rounded" style="background: var(--surface-color);">
                    <i class="bi bi-shield-check text-warning fs-2 mb-3 d-block"></i>
                    <p class="mb-0">{{ __('messages.page_about.why_1') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4 rounded" style="background: var(--surface-color);">
                    <i class="bi bi-geo-alt text-warning fs-2 mb-3 d-block"></i>
                    <p class="mb-0">{{ __('messages.page_about.why_2') }}</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-4 rounded" style="background: var(--surface-color);">
                    <i class="bi bi-headset text-warning fs-2 mb-3 d-block"></i>
                    <p class="mb-0">{{ __('messages.page_about.why_3') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mockup 3: Feature Banner CTA --}}
<section class="section">
    <div class="container">
        <div class="about-mockup-cta" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h6 class="about-mockup-cta__badge">LIMS Solutions</h6>
                    <h3 class="mb-3">{{ __('messages.page_about.cta_product_title') }}</h3>
                    <p class="text-white-50 mb-0">{{ __('messages.page_about.cta_product_desc') }}</p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ route('services') }}" class="btn btn-warning text-dark px-4 py-3 fw-semibold">
                        <i class="bi bi-arrow-right-circle me-2"></i>{{ __('messages.about.btn_services') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container text-center" data-aos="fade-up">
        <h2 class="mb-3">{{ __('messages.page_about.standards_title') }}</h2>
        <p class="text-white mb-4">{{ __('messages.page_about.standards_desc') }}</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <span class="badge bg-warning py-2 px-3 text-dark">FDA 21 CFR Part 11</span>
            <span class="badge bg-warning py-2 px-3 text-dark">EU GMP Annex 11</span>
            <span class="badge bg-warning py-2 px-3 text-dark">MHRA Data Integrity</span>
            <span class="badge bg-warning py-2 px-3 text-dark">BPOM</span>
            <span class="badge bg-warning py-2 px-3 text-dark">ALCOA+</span>
        </div>
        <div class="mt-5">
            <a href="{{ route('services') }}"
                class="btn btn-info me-2 text-dark">{{ __('messages.about.btn_services') }}</a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}" target="_blank"
                rel="noopener" class="btn btn-outline-warning">
                <i class="bi bi-whatsapp me-2"></i>{{ __('messages.about.btn_whatsapp') }}
            </a>
        </div>
    </div>
</section>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Chart === 'undefined') return;
            var colors = {
                teal: '#2596be',
                tealLight: '#2ea8d4',
                amber: '#e8a82c',
                amberLight: '#f0b84d',
                gray: 'rgba(255,255,255,0.3)'
            };
            Chart.defaults.color = 'rgba(255,255,255,0.8)';
            Chart.defaults.borderColor = 'rgba(255,255,255,0.08)';

            new Chart(document.getElementById('aboutChartIndustry'), {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('messages.page_about.chart_pharma') }}',
                        '{{ __('messages.page_about.chart_bio') }}',
                        '{{ __('messages.page_about.chart_food') }}'
                    ],
                    datasets: [{
                        data: [45, 35, 20],
                        backgroundColor: [colors.teal, colors.amber, colors.tealLight],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            new Chart(document.getElementById('aboutChartServices'), {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('messages.page_about.chart_software') }}',
                        '{{ __('messages.page_about.chart_implementation') }}',
                        '{{ __('messages.page_about.chart_validation') }}',
                        '{{ __('messages.page_about.chart_training') }}'
                    ],
                    datasets: [{
                        data: [30, 25, 25, 20],
                        backgroundColor: [colors.teal, colors.amber, colors.tealLight, colors
                            .amberLight
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            new Chart(document.getElementById('aboutChartCapabilities'), {
                type: 'bar',
                data: {
                    labels: ['{{ __('messages.page_about.chart_sample') }}',
                        '{{ __('messages.page_about.chart_quality') }}',
                        '{{ __('messages.page_about.chart_reporting') }}'
                    ],
                    datasets: [{
                        label: '{{ __('messages.page_about.chart_capabilities_title') }}',
                        data: [95, 92, 88],
                        backgroundColor: [colors.teal, colors.amber, colors.tealLight],
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            max: 100,
                            grid: {
                                color: 'rgba(255,255,255,0.06)'
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
@endpush
