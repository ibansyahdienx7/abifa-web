<!-- Services Section -->
<section id="services" class="services section">
    <div class="container">
        <!-- Section Title -->
        <div class="section-title" data-aos="fade-up">
            <h2>{{ __('messages.services.title') }}</h2>
            <p>{{ __('messages.services.subtitle') }}</p>
        </div>

        <!-- Hero Block: Intro + Visual -->
        <div class="row align-items-center services-hero-row">
            <div class="col-lg-6 order-lg-1 order-2">
                <div class="intro-content" data-aos="fade-right" data-aos-delay="100">
                    <span class="section-badge">{{ __('messages.services.badge') }}</span>
                    <h2 class="section-heading">{{ __('messages.services.heading') }}</h2>
                    <p class="section-description">{{ __('messages.services.description') }}</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo,%20saya%20ingin%20konsultasi%20tentang%20layanan%20PT%20Abifa%20Teknik%20Indonesia"
                        target="_blank" rel="noopener" class="cta-button" data-aos="fade-right" data-aos-delay="200">
                        <i class="bi bi-whatsapp"></i>
                        <span>{{ __('messages.services.btn_whatsapp') }}</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 order-lg-2 order-1">
                <div class="hero-visual" data-aos="fade-left" data-aos-delay="150">
                    <div class="hero-visual-frame">
                        <img src="{{ asset('assets/img/service.png') }}" alt="PT Abifa Teknik Indonesia Services"
                            loading="lazy">
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Cards Grid -->
        <div class="row services-grid g-4">
            <div id="gxp-consultation" class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card">
                    <div class="card-number"><span>01</span></div>
                    <div class="card-content">
                        <h5 class="service-title">{{ __('messages.services.col1_title') }}</h5>
                        <ul class="service-list">
                            <li>GxP consultation</li>
                            <li>System and procedure development</li>
                            <li>Computer System Validation (CSV)</li>
                            <li>Create manufacturing & Clinic System</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="cqv-audit" class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
                <div class="service-card">
                    <div class="card-number"><span>02</span></div>
                    <div class="card-content">
                        <h5 class="service-title">{{ __('messages.services.col2_title') }}</h5>
                        <ul class="service-list">
                            <li>Audit preparation</li>
                            <li>Third Party Audit</li>
                            <li>Regulatory support</li>
                            <li>Representative US base Auditor Company (Supplier Audit)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="training" class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card">
                    <div class="card-number"><span>03</span></div>
                    <div class="card-content">
                        <h5 class="service-title">{{ __('messages.services.col3_title') }}</h5>
                        <ul class="service-list">
                            <li>GxP</li>
                            <li>Statistical Data Processing</li>
                            <li>Data Integrity</li>
                            <li>Quality Management System</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="csv" class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
                <div class="service-card">
                    <div class="card-number"><span>04</span></div>
                    <div class="card-content">
                        <h5 class="service-title">{{ __('messages.services.col4_title') }}</h5>
                        <ul class="service-list">
                            <li>Commissioning, Qualification & Validation (CQV)</li>
                            <li>Manufacturing Process</li>
                            <li>Feasibility Study for New Investment</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- LIMS Highlight Card -->
        <div id="lims" class="lims-highlight" data-aos="fade-up" data-aos-delay="300">
            <div class="lims-card">
                <div class="lims-icon">
                    <i class="bi bi-database-gear"></i>
                </div>
                <div class="lims-content">
                    <h5 class="lims-title">{{ __('messages.services.lims_title') }}</h5>
                    <p class="lims-description">{{ __('messages.services.lims_description') }}</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo,%20saya%20ingin%20bertanya%20tentang%20harga%20dan%20implementasi%20LIMS"
                        target="_blank" rel="noopener" class="lims-cta">
                        <i class="bi bi-whatsapp"></i>
                        <span>{{ __('messages.services.lims_btn') }}</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Industries -->
        <div id="industries" class="industries-block" data-aos="fade-up" data-aos-delay="350">
            <h5 class="industries-title">{{ __('messages.footer.industry') }}</h5>
            <div class="industries-tags">
                <span id="pharmaceutical" class="industry-tag">{{ __('messages.footer.pharmaceutical') }}</span>
                <span id="biopharmaceutical" class="industry-tag">{{ __('messages.footer.biopharmaceutical') }}</span>
                <span id="food-beverages" class="industry-tag">{{ __('messages.footer.food_beverages') }}</span>
            </div>
        </div>
    </div>
</section>
