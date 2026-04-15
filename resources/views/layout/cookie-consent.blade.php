{{-- Cookie Consent Banner - Modern, elegant, shows once until accept/decline --}}
<div id="cookie-consent-banner" class="cookie-consent-banner" role="dialog" aria-label="{{ __('messages.legal.cookie_banner_settings') }}" aria-hidden="true">
    <div class="cookie-consent-inner">
        <div class="cookie-consent-icon">
            <i class="bi bi-cookie"></i>
        </div>
        <div class="cookie-consent-content">
            <div class="cookie-consent-text">
                {{ __('messages.legal.cookie_banner_text') }}
                <a href="{{ route('cookie') }}" class="cookie-consent-link">{{ __('messages.legal.cookie_banner_settings') }}</a>
            </div>
            <div class="cookie-consent-actions">
                <button type="button" id="cookie-consent-decline" class="cookie-consent-btn cookie-consent-decline">
                    {{ __('messages.legal.cookie_banner_decline') }}
                </button>
                <button type="button" id="cookie-consent-accept" class="cookie-consent-btn cookie-consent-accept">
                    {{ __('messages.legal.cookie_banner_accept') }}
                </button>
            </div>
        </div>
    </div>
</div>

