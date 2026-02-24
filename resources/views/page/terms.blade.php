{{-- Terms of Use Page - Google Search Console & AdSense compliant --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.legal.terms_title') }}</h1>
        <p class="mb-0">{{ __('messages.legal.terms_subtitle') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <p class="lead mb-5">{{ __('messages.legal.terms_intro') }}</p>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.terms_use') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.terms_use_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.terms_intellectual') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.terms_intellectual_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.terms_advertising') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.terms_advertising_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.terms_disclaimer') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.terms_disclaimer_desc') }}</p>
                </div>

                <div class="p-4 rounded" style="background: var(--surface-color); border: 1px solid color-mix(in srgb, var(--accent-color), transparent 85%);">
                    <p class="mb-0">{{ __('messages.legal.terms_contact') }} <a href="{{ route('contact') }}" style="color: var(--accent-color);">{{ __('messages.contact.title') }}</a></p>
                </div>

                <div class="mt-4">
                    <a href="{{ route('legal') }}" class="btn btn-info text-dark"><i class="bi bi-arrow-left me-2"></i>{{ __('messages.footer.legal') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
