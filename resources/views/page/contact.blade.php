{{-- Contact Page with Map --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.page_contact.hero_title') }}</h1>
        <p class="mb-0">{{ __('messages.page_contact.hero_subtitle') }}</p>
    </div>
</div>

{{-- FAQ Section --}}
<div class="faq section light-background">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="section-title mb-5">
            <h2>{{ __('messages.page_contact.faq_title') }}</h2>
            <p>{{ __('messages.page_contact.faq_subtitle') }}</p>
        </div>
        <div class="row gy-4 justify-content-between">
            <div class="col-lg-8">
                <div class="faq-list">
                    <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="100">
                        <h3>{{ __('messages.page_contact.faq1_q') }}</h3>
                        <div class="faq-content">
                            <p>{{ __('messages.page_contact.faq1_a') }}</p>
                        </div>
                        <i class="bi bi-plus faq-toggle"></i>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                        <h3>{{ __('messages.page_contact.faq2_q') }}</h3>
                        <div class="faq-content">
                            <p>{{ __('messages.page_contact.faq2_a') }}</p>
                        </div>
                        <i class="bi bi-plus faq-toggle"></i>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                        <h3>{{ __('messages.page_contact.faq3_q') }}</h3>
                        <div class="faq-content">
                            <p>{{ __('messages.page_contact.faq3_a') }}</p>
                        </div>
                        <i class="bi bi-plus faq-toggle"></i>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                        <h3>{{ __('messages.page_contact.faq4_q') }}</h3>
                        <div class="faq-content">
                            <p>{{ __('messages.page_contact.faq4_a') }}</p>
                        </div>
                        <i class="bi bi-plus faq-toggle"></i>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                        <h3>{{ __('messages.page_contact.faq5_q') }}</h3>
                        <div class="faq-content">
                            <p>{{ __('messages.page_contact.faq5_a') }}</p>
                        </div>
                        <i class="bi bi-plus faq-toggle"></i>
                    </div>
                    <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                        <h3>{{ __('messages.page_contact.faq6_q') }}</h3>
                        <div class="faq-content">
                            <p>{{ __('messages.page_contact.faq6_a') }}</p>
                        </div>
                        <i class="bi bi-plus faq-toggle"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
                <div class="faq-card-modern w-100">
                    <div class="faq-card-icon">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3>{{ __('messages.page_contact.faq_card_title') }}</h3>
                    <p class="faq-card-desc">{{ __('messages.page_contact.faq_card_desc') }}</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo%20{{ urlencode(config('app.brand')) }}"
                        target="_blank" rel="noopener" class="btn-whatsapp">
                        <i class="bi bi-whatsapp"></i>
                        {{ __('messages.page_contact.faq_card_btn') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="contact" class="contact section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 mb-5">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info-box">
                    <div class="icon-box">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>{{ __('messages.contact.office') }}</h4>
                        <p>{{ config('app.address') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-info-box">
                    <div class="icon-box">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h4>{{ __('messages.contact.email') }}</h4>
                        <p>
                            <a href="mailto:{{ config('app.email') }}" target="_blank">{{ config('app.email') }}</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="contact-info-box contact-whatsapp-sticky">
                    <div class="icon-box">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="info-content">
                        <h4>{{ __('messages.contact.whatsapp') }}</h4>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo%20{{ urlencode(config('app.brand')) }}"
                            target="_blank" rel="noopener"
                            class="btn btn-info w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2 text-dark">
                            <i class="bi bi-whatsapp"></i>
                            {{ __('messages.nav.whatsapp') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Leaflet Map --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <div class="map-section position-relative" data-aos="fade-up" data-aos-delay="200">
        <div id="contact-map" style="width: 100%; height: 500px; z-index: 1; border-radius: 0;"></div>
        <div class="map-overlay-card">
            <h5 class="text-dark">{{ config('app.brand') }}</h5>
            <p class="mb-2">{{ config('app.address') }}</p>
            <div id="distance-container" class="distance-badge d-none">
                <i class="bi bi-cursor-fill"></i>
                <span
                    id="distance-label">{{ app()->getLocale() === 'id' ? 'Menghitung jarak...' : 'Calculating distance...' }}</span>
            </div>
        </div>
        <div class="position-absolute bottom-0 start-0 w-100 p-4 d-flex justify-content-center justify-content-md-end mb-2"
            style="z-index: 100; pointer-events: none;">
            <a id="get-directions-btn"
                href="https://www.google.com/maps/dir/?api=1&destination={{ config('app.longlat') }}" target="_blank"
                rel="noopener"
                class="btn btn-info shadow-lg rounded-pill px-4 py-3 fw-bold d-flex align-items-center gap-2 text-dark"
                style="pointer-events: auto;">
                <i class="bi bi-map-fill"></i> {{ __('messages.page_contact.get_directions') }}
            </a>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var coordString = "{{ config('app.longlat') }}";
            var coords = coordString.split(',');
            var destLat = parseFloat(coords[0]);
            var destLng = parseFloat(coords[1]);

            if (!isNaN(destLat) && !isNaN(destLng)) {
                var map = L.map('contact-map', {
                    scrollWheelZoom: false
                }).setView([destLat, destLng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(map);

                var officeIcon = L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-orange.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                });

                var marker = L.marker([destLat, destLng], {
                    icon: officeIcon
                }).addTo(map);
                marker.bindPopup("<b>{{ config('app.brand') }}</b><br>{{ config('app.address') }}").openPopup();

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        var userLat = position.coords.latitude;
                        var userLng = position.coords.longitude;
                        var dist = function(lat1, lon1, lat2, lon2) {
                            var R = 6371,
                                dLat = (lat2 - lat1) * Math.PI / 180,
                                dLon = (lon2 - lon1) * Math.PI / 180;
                            var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(lat1 * Math.PI /
                                    180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) * Math
                                .sin(dLon / 2);
                            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                        }(userLat, userLng, destLat, destLng);

                        var distLabel = document.getElementById('distance-label');
                        var distContainer = document.getElementById('distance-container');
                        if (distLabel && distContainer) {
                            distLabel.innerText = dist.toFixed(1) +
                                " {{ app()->getLocale() === 'id' ? 'KM dari lokasi Anda' : 'KM from your location' }}";
                            distContainer.classList.remove('d-none');
                        }

                        var directionBtn = document.getElementById('get-directions-btn');
                        if (directionBtn) directionBtn.href =
                            "https://www.google.com/maps/dir/?api=1&destination=" + destLat + "," +
                            destLng + "&origin=" + userLat + "," + userLng;

                        var userIcon = L.icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34],
                            shadowSize: [41, 41]
                        });
                        L.marker([userLat, userLng], {
                            icon: userIcon
                        }).addTo(map).bindPopup(
                            "{{ app()->getLocale() === 'id' ? 'Lokasi Anda' : 'Your location' }}");

                        var polyline = L.polyline([
                            [userLat, userLng],
                            [destLat, destLng]
                        ], {
                            color: '#2596be',
                            weight: 3,
                            opacity: 0.5,
                            dashArray: '10, 10'
                        }).addTo(map);
                        map.fitBounds(polyline.getBounds(), {
                            padding: [50, 50]
                        });
                    }, function() {
                        var distLabel = document.getElementById('distance-label');
                        if (distLabel) distLabel.innerText =
                            "{{ app()->getLocale() === 'id' ? 'Lokasi tidak aktif' : 'Location unavailable' }}";
                    });
                }
            }
        });
    </script>

    {{-- Contact Form --}}
    <div class="container form-container-overlap mt-5">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
            <div class="col-lg-8">
                <div class="contact-form-wrapper">
                    <h2 class="text-center mb-4">{{ __('messages.contact.form_title') }}</h2>
                    <p class="text-center text-white mb-4">{{ __('messages.contact.form_desc') }}</p>

                    <form action="{{ route('contact.submit') }}" method="post" class="php-email-form" novalidate
                        data-msg-required="{{ __('validation.required', ['attribute' => __('messages.page_contact.form_message')]) }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.page_contact.form_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control text-uppercase"
                                        placeholder="{{ __('messages.page_contact.form_name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.page_contact.form_email') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="{{ __('messages.page_contact.form_email') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.page_contact.form_phone') }}
                                        (Optional)</label>
                                    <input type="tel" name="phone" class="form-control"
                                        placeholder="{{ __('messages.page_contact.form_phone') }} (Optional)">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.page_contact.form_subject') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control"
                                        placeholder="{{ __('messages.page_contact.form_subject') }}" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.page_contact.form_message') }} <span
                                            class="text-danger">*</span></label>
                                    <textarea id="contact-message" class="form-control message-textarea" name="message" rows="5"
                                        placeholder="{{ __('messages.page_contact.form_message') }}" required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">{{ __('messages.page_contact.form_sent') }}</div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="submit-btn">
                                    <span>{{ __('messages.page_contact.form_submit') }}</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</section>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@ckeditor/ckeditor5-build-classic@41.0.0/build/ckeditor.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var contactForm = document.querySelector('#contact form.php-email-form');
            var contactMsg = document.getElementById('contact-message');
            var contactEditor = null;
            if (contactMsg && typeof ClassicEditor !== 'undefined') {
                ClassicEditor.create(contactMsg, {
                    toolbar: ['bold', 'italic', 'underline', '|', 'bulletedList', 'numberedList', '|',
                        'link', 'blockQuote', '|', 'undo', 'redo'
                    ],
                    placeholder: contactMsg.getAttribute('placeholder') || ''
                }).then(function(editor) {
                    contactEditor = editor;
                    contactMsg.removeAttribute('required');
                }).catch(function(err) {
                    console.error(err);
                });
            }
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    var errEl = contactForm.querySelector('.error-message');
                    var sentEl = contactForm.querySelector('.sent-message');
                    function showErr(msg) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        if (errEl) { errEl.textContent = msg || 'Please fill all required fields.'; errEl.classList.add('d-block'); }
                        if (sentEl) sentEl.classList.remove('d-block');
                        return false;
                    }
                    var name = (contactForm.querySelector('[name="name"]') || {}).value;
                    var email = (contactForm.querySelector('[name="email"]') || {}).value;
                    var subject = (contactForm.querySelector('[name="subject"]') || {}).value;
                    if (!name || !email || !subject) return showErr(contactForm.getAttribute('data-msg-required'));
                    if (contactEditor) {
                        contactEditor.updateSourceElement();
                        var html = contactEditor.getData();
                        var textOnly = (html || '').replace(/<[^>]*>/g, '').trim();
                        if (!textOnly) return showErr(contactForm.getAttribute('data-msg-required'));
                    } else {
                        var msgEl = contactForm.querySelector('[name="message"]');
                        if (msgEl && !(msgEl.value || '').trim()) return showErr(contactForm.getAttribute('data-msg-required'));
                    }
                }, true);
                contactForm.addEventListener('reset', function() {
                    if (contactEditor) contactEditor.setData('');
                });
            }
        });
    </script>
@endpush
