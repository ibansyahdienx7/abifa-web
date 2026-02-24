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

<style>
.cookie-consent-banner {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 9999;
    padding: 1rem 1.5rem;
    background: linear-gradient(180deg, color-mix(in srgb, var(--surface-color) 98%, black) 0%, var(--surface-color) 100%);
    border-top: 1px solid color-mix(in srgb, var(--accent-color), transparent 80%);
    box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(12px);
    transform: translateY(100%);
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.cookie-consent-banner.cookie-consent-visible {
    transform: translateY(0);
}

.cookie-consent-banner.cookie-consent-hidden {
    display: none !important;
}

.cookie-consent-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.cookie-consent-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--accent-color), color-mix(in srgb, var(--accent-color), black 15%));
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 16px color-mix(in srgb, var(--accent-color), transparent 60%);
}

.cookie-consent-icon i {
    font-size: 24px;
    color: var(--contrast-color);
}

.cookie-consent-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.cookie-consent-text {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: color-mix(in srgb, var(--default-color), transparent 15%);
}

.cookie-consent-link {
    color: var(--accent-color);
    text-decoration: underline;
    text-underline-offset: 2px;
}

.cookie-consent-link:hover {
    color: var(--accent-color);
    opacity: 0.9;
}

.cookie-consent-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.cookie-consent-btn {
    padding: 0.5rem 1.25rem;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
}

.cookie-consent-decline {
    background: transparent;
    color: color-mix(in srgb, var(--default-color), transparent 30%);
    border: 1px solid color-mix(in srgb, var(--default-color), transparent 70%);
}

.cookie-consent-decline:hover {
    background: color-mix(in srgb, var(--default-color), transparent 90%);
    color: var(--default-color);
}

.cookie-consent-accept {
    background: var(--accent-color);
    color: var(--contrast-color);
}

.cookie-consent-accept:hover {
    background: color-mix(in srgb, var(--accent-color), black 10%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px color-mix(in srgb, var(--accent-color), transparent 50%);
}

@media (min-width: 768px) {
    .cookie-consent-inner {
        flex-direction: row;
    }

    .cookie-consent-content {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }

    .cookie-consent-actions {
        flex-shrink: 0;
    }
}

@media (max-width: 767px) {
    .cookie-consent-banner {
        padding: 1rem;
    }

    .cookie-consent-inner {
        flex-direction: column;
        align-items: flex-start;
    }

    .cookie-consent-content {
        width: 100%;
    }

    .cookie-consent-actions {
        width: 100%;
        justify-content: flex-end;
    }

    .cookie-consent-btn {
        padding: 0.6rem 1.5rem;
    }
}
</style>

<script>
(function() {
    var COOKIE_CONSENT_KEY = 'cookie_consent';
    var banner = document.getElementById('cookie-consent-banner');

    if (!banner) return;

    function hideBanner() {
        banner.classList.remove('cookie-consent-visible');
        banner.classList.add('cookie-consent-hidden');
    }

    function setConsent(value) {
        try {
            localStorage.setItem(COOKIE_CONSENT_KEY, value);
        } catch (e) {}
    }

    function showBanner() {
        banner.setAttribute('aria-hidden', 'false');
        banner.classList.remove('cookie-consent-hidden');
        requestAnimationFrame(function() {
            banner.classList.add('cookie-consent-visible');
        });
    }

    function init() {
        var consent = localStorage.getItem(COOKIE_CONSENT_KEY);
        if (consent === 'accepted' || consent === 'declined') {
            hideBanner();
            return;
        }
        showBanner();
    }

    document.getElementById('cookie-consent-accept').addEventListener('click', function() {
        setConsent('accepted');
        hideBanner();
    });

    document.getElementById('cookie-consent-decline').addEventListener('click', function() {
        setConsent('declined');
        hideBanner();
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
