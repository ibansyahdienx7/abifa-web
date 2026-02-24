<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?: 'id') }}">

<head>
    @include('layout.head')
</head>

<body class="{{ request()->routeIs('home') ? 'index-page' : 'service-details-page' }}">

    @include('layout.header')

    <main class="main">
        @include('page.content')
    </main>

    @include('layout.footer')

    @include('layout.cookie-consent')

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/typed.js/typed.umd.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}" defer></script>
    @stack('scripts')
    <script src="{{ asset('assets/js/main.js') }}" defer></script>
</body>

</html>
