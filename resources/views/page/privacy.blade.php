{{-- Privacy Policy Page - Google Search Console & AdSense compliant --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.legal.privacy_title') }}</h1>
        <p class="mb-0">{{ __('messages.legal.privacy_subtitle') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <p class="lead mb-5">{{ __('messages.legal.privacy_intro') }}</p>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.privacy_collect') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.privacy_collect_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.privacy_use') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.privacy_use_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.privacy_third_party') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.privacy_third_party_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.privacy_retention') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.privacy_retention_desc') }}</p>
                </div>

                <div class="legal-content-block mb-5">
                    <h4 class="mb-3">{{ __('messages.legal.privacy_rights') }}</h4>
                    <p class="text-white-50">{{ __('messages.legal.privacy_rights_desc') }}</p>
                </div>

                <div class="p-4 rounded"
                    style="background: var(--surface-color); border: 1px solid color-mix(in srgb, var(--accent-color), transparent 85%);">
                    <p class="mb-0">
                        {{ __('messages.legal.privacy_contact') }}
                        <a href="mailto:{{ config('app.email') }}" style="color: var(--accent-color);">
                            {{ config('app.email') }}
                        </a>
                    </p>
                </div>

                <div class="mt-4">
                    <a href="{{ route('legal') }}" class="btn btn-info text-dark"><i
                            class="bi bi-arrow-left me-2"></i>{{ __('messages.footer.legal') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
