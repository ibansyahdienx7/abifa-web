<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('layout.head')
</head>

<body class="{{ request()->routeIs('home') ? 'index-page' : 'service-details-page' }}">
    {{-- Google Tag Manager (noscript) --}}
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WJMFWCP8" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    {{-- End Google Tag Manager (noscript) --}}

    @include('layout.header')

    <main class="main">
        @include('page.content')
    </main>

    @include('layout.footer')

    @include('layout.chat-widget')
    @include('layout.cookie-consent')

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/typed.js/typed.umd.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@ckeditor/ckeditor5-build-classic@41.0.0/build/ckeditor.min.js" defer>
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous" defer></script>
    <script src="{{ asset('assets/js/app.js') }}" defer></script>
    {{-- PWA: Service Worker registration for installability (Android, desktop, tablet) --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('{{ asset('sw.js') }}', {
                        scope: '/'
                    })
                    .then(function() {})
                    .catch(function() {});
            });
        }
    </script>

    {{-- Cookie Consent Banner - Modern, elegant, shows once until accept/decline --}}
    <script>
        /* ========== Cookie Consent ========== */
        (function () {
        var COOKIE_CONSENT_KEY = 'cookie_consent';
        var banner = document.getElementById('cookie-consent-banner');
        var liveChatWidget = document.getElementById('abifa-chat-widget');
        var liveChatToggle = document.getElementById('abifa-chat-toggle');

        // Kalau elemen penting tidak ada, stop.
        if (!banner || (!liveChatWidget && !liveChatToggle)) return;

        // Default: sebelum user memilih, chat harus hidden
        if (liveChatWidget) liveChatWidget.setAttribute('hidden', 'true');
        if (liveChatToggle) liveChatToggle.setAttribute('hidden', 'true');

        function hideBanner() {
            banner.classList.remove('cookie-consent-visible');
            banner.classList.add('cookie-consent-hidden');
            banner.setAttribute('aria-hidden', 'true');
        }

        function showBanner() {
            banner.setAttribute('aria-hidden', 'false');
            banner.classList.remove('cookie-consent-hidden');
            requestAnimationFrame(function () {
            banner.classList.add('cookie-consent-visible');
            });
        }

        function setConsent(value) {
            try { localStorage.setItem(COOKIE_CONSENT_KEY, value); } catch (e) {}
        }

        function showChat() {
            if (liveChatWidget) liveChatWidget.removeAttribute('hidden');
            if (liveChatToggle) liveChatToggle.removeAttribute('hidden');
        }

        function hideChat() {
            if (liveChatWidget) liveChatWidget.setAttribute('hidden', 'true');
            if (liveChatToggle) liveChatToggle.setAttribute('hidden', 'true');
        }

        function init() {
            var consent = null;
            try { consent = localStorage.getItem(COOKIE_CONSENT_KEY); } catch (e) {}

            if (consent === 'accepted' || consent === 'declined') {
            // Sudah memilih => banner hilang, chat tampil
            hideBanner();
            showChat();
            } else {
            // Belum memilih => banner tampil, chat hidden
            showBanner();
            hideChat();
            }
        }

        var acceptBtn = document.getElementById('cookie-consent-accept');
        var declineBtn = document.getElementById('cookie-consent-decline');

        if (acceptBtn) acceptBtn.addEventListener('click', function () {
            setConsent('accepted');
            hideBanner();
            showChat();
        });

        if (declineBtn) declineBtn.addEventListener('click', function () {
            setConsent('declined');
            hideBanner();
            showChat();
        });

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
        else init();
        })();
    </script>
</body>

</html>
