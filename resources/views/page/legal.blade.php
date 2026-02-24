{{-- Legal Page --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.legal.legal_title') }}</h1>
        <p class="mb-0">{{ __('messages.legal.legal_subtitle') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <p class="lead mb-5">{{ __('messages.legal.legal_content') }}</p>
                <div class="row g-3">
                    <div class="col-12">
                        <a href="{{ route('privacy') }}"
                            class="d-flex align-items-center p-4 rounded text-decoration-none"
                            style="background: var(--surface-color); border: 1px solid color-mix(in srgb, var(--default-color), transparent 90%); transition: all 0.3s;">
                            <i class="bi bi-shield-check text-info fs-2 me-3"></i>
                            <div>
                                <h5 class="mb-1">{{ __('messages.footer.privacy_policy') }}</h5>
                                <p class="mb-0 small text-white">{{ __('messages.legal.privacy_subtitle') }}</p>
                            </div>
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="{{ route('cookie') }}"
                            class="d-flex align-items-center p-4 rounded text-decoration-none"
                            style="background: var(--surface-color); border: 1px solid color-mix(in srgb, var(--default-color), transparent 90%); transition: all 0.3s;">
                            <i class="bi bi-cookie text-info fs-2 me-3"></i>
                            <div>
                                <h5 class="mb-1">{{ __('messages.footer.cookie_policy') }}</h5>
                                <p class="mb-0 small text-white">{{ __('messages.legal.cookie_subtitle') }}</p>
                            </div>
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="{{ route('terms') }}"
                            class="d-flex align-items-center p-4 rounded text-decoration-none"
                            style="background: var(--surface-color); border: 1px solid color-mix(in srgb, var(--default-color), transparent 90%); transition: all 0.3s;">
                            <i class="bi bi-file-text text-info fs-2 me-3"></i>
                            <div>
                                <h5 class="mb-1">{{ __('messages.footer.terms_of_use') }}</h5>
                                <p class="mb-0 small text-white">{{ __('messages.legal.terms_subtitle') }}</p>
                            </div>
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
