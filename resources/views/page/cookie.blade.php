{{-- Cookie Policy Page - Google Search Console & AdSense compliant --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.legal.cookie_title') }}</h1>
        <p class="mb-0">{{ __('messages.legal.cookie_subtitle') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <p class="lead mb-5">{{ __('messages.legal.cookie_intro') }}</p>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.cookie_what') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.cookie_what_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.cookie_types') }}</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="bi bi-check2 text-info mt-1"></i>
                            <span class="text-white-50">{{ __('messages.legal.cookie_essential') }}</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="bi bi-check2 text-info mt-1"></i>
                            <span class="text-white-50">{{ __('messages.legal.cookie_analytics') }}</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="bi bi-check2 text-info mt-1"></i>
                            <span class="text-white-50">{{ __('messages.legal.cookie_preference') }}</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="bi bi-check2 text-info mt-1"></i>
                            <span class="text-white-50">{{ __('messages.legal.cookie_ads') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.cookie_manage') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.cookie_manage_desc') }}</p>
                </div>

                <div class="mt-4">
                    <a href="{{ route('legal') }}" class="btn btn-info text-dark"><i class="bi bi-arrow-left me-2"></i>{{ __('messages.footer.legal') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
