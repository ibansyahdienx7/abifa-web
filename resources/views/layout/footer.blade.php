<footer id="footer" class="footer light-background">

    <div class="footer-top">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="{{ route('home') }}"
                        class="footer-logo d-flex align-items-center gap-2 text-decoration-none">
                        <img src="{{ asset('assets/img/iconlogo.png') }}" alt="{{ config('app.brand') }}"
                            class="footer-logo-img">
                        <span class="footer-sitename">{{ str_replace('PT.', '', config('app.brand')) }}</span>
                    </a>
                    <div class="footer-contact">
                        <div class="footer-contact-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <div>
                                <span class="footer-contact-line">INFINITI OFFICE, PERMATA REGENCY D/37</span>
                                <span class="footer-contact-line">Jakarta Barat, Indonesia</span>
                            </div>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:{{ config('app.email') }}"
                                class="footer-contact-link">{{ config('app.email') }}</a>
                        </div>
                        <div class="footer-contact-item">
                            <i class="bi bi-envelope-fill"></i>
                                <a href="mailto:	hello@abifateknikindonesia.com"
                                    class="footer-contact-link">hello@abifateknikindonesia.com</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>{{ __('messages.footer.menu') }}</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">{{ __('messages.nav.home') }}</a></li>
                        <li><a href="{{ route('about') }}">{{ __('messages.nav.about') }}</a></li>
                        <li><a href="{{ route('services') }}">{{ __('messages.nav.services') }}</a></li>
                        <li><a href="{{ route('pricing') }}">{{ __('messages.nav.pricing') }}</a></li>
                        <li><a href="{{ route('contact') }}">{{ __('messages.nav.contact') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>{{ __('messages.footer.our_services') }}</h4>
                    <ul>
                        <li><a href="{{ route('services.lims') }}">{{ __('messages.nav.lims') }}</a></li>
                        <li><a href="{{ route('services.gxp') }}">{{ __('messages.nav.gxp_consultation') }}</a></li>
                        <li><a href="{{ route('services.csv') }}">{{ __('messages.nav.csv') }}</a></li>
                        <li><a href="{{ route('services.training') }}">{{ __('messages.nav.training') }}</a></li>
                        <li><a href="{{ route('services.cqv') }}">{{ __('messages.nav.cqv_audit') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>{{ __('messages.footer.industry') }}</h4>
                    <ul>
                        <li><a
                                href="{{ route('services.pharmaceutical') }}">{{ __('messages.footer.pharmaceutical') }}</a>
                        </li>
                        <li><a
                                href="{{ route('services.biopharmaceutical') }}">{{ __('messages.footer.biopharmaceutical') }}</a>
                        </li>
                        <li><a
                                href="{{ route('services.food_beverages') }}">{{ __('messages.footer.food_beverages') }}</a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>{{ __('messages.footer.legal') }}</h4>
                    <ul>
                        <li><a href="{{ route('legal') }}">{{ __('messages.footer.legal_overview') }}</a></li>
                        <li><a href="{{ route('privacy') }}">{{ __('messages.footer.privacy_policy') }}</a></li>
                        <li><a href="{{ route('cookie') }}">{{ __('messages.footer.cookie_policy') }}</a></li>
                        <li><a href="{{ route('terms') }}">{{ __('messages.footer.terms_of_use') }}</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <div class="copyright text-center">
        <div
            class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">

            <div class="d-flex flex-column align-items-center align-items-lg-start">
                <div>
                    © {{ date('Y') }} Copyright <strong><span>{{ config('app.brand') }}</span></strong>.
                    {{ __('messages.footer.copyright') }}
                </div>
            </div>

            <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
                <a href="{{ config('app.twitter') }}" target="_blank" rel="noopener"
                    class="{{ config('app.twitter') ? 'd-block' : 'd-none' }}"><i class="bi bi-twitter-x"></i></a>
                <a href="{{ config('app.facebook') }}" target="_blank" rel="noopener"
                    class="{{ config('app.facebook') ? 'd-block' : 'd-none' }}"><i class="bi bi-facebook"></i></a>
                <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener"
                    class="{{ config('app.instagram') ? 'd-block' : 'd-none' }}"><i class="bi bi-instagram"></i></a>
                <a href="{{ config('app.linkedin') }}" target="_blank" rel="noopener"
                    class="{{ config('app.linkedin') ? 'd-block' : 'd-none' }}"><i class="bi bi-linkedin"></i></a>
            </div>

        </div>
    </div>

</footer>

<!-- Scroll Top -->
{{-- <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a> --}}
