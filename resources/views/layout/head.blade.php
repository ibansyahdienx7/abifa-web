<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="format-detection" content="telephone=no">

{{-- Google Tag Manager --}}
<script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-WJMFWCP8');
</script>
{{-- End Google Tag Manager --}}

@php
    $currentRoute = $currentRoute ?? (request()->route()?->getName() ?? 'home');
    $serviceDetailKeys = [
        'services.lims' => 'lims',
        'services.gxp' => 'gxp',
        'services.csv' => 'csv',
        'services.training' => 'training',
        'services.cqv' => 'cqv',
        'services.pharmaceutical' => 'pharmaceutical',
        'services.biopharmaceutical' => 'biopharmaceutical',
        'services.food_beverages' => 'food_beverages',
    ];
    $seoTitles = [
        'home' => __('messages.seo.home_title'),
        'about' => __('messages.seo.about_title'),
        'features' => __('messages.seo.features_title'),
        'services' => __('messages.seo.services_title'),
        'pricing' => __('messages.seo.pricing_title'),
        'contact' => __('messages.seo.contact_title'),
        'feedback' => __('messages.seo.feedback_title'),
        'articles' => __('messages.seo.articles_title'),
        'landing.lims_indonesia' => __('messages.seo.landing_lims_indonesia_title'),
        'landing.software_lims' => __('messages.seo.landing_software_lims_title'),
        'landing.implementasi_lims' => __('messages.seo.landing_implementasi_lims_title'),
        'landing.konsultasi_lims' => __('messages.seo.landing_konsultasi_lims_title'),
        'landing.lims_farmasi' => __('messages.seo.landing_lims_farmasi_title'),
        'landing.lims_pdam' => __('messages.seo.landing_lims_pdam_title'),
        'landing.lims_food_beverage' => __('messages.seo.landing_lims_food_beverage_title'),
        'landing.data_integrity_lims' => __('messages.seo.landing_data_integrity_lims_title'),
        'landing.gxp_indonesia' => __('messages.seo.landing_gxp_indonesia_title'),
        'legal' => __('messages.seo.legal_title'),
        'privacy' => __('messages.seo.privacy_title'),
        'cookie' => __('messages.seo.cookie_title'),
        'terms' => __('messages.seo.terms_title'),
    ];
    $seoDescriptions = [
        'home' => __('messages.seo.home_description'),
        'about' => __('messages.seo.about_description'),
        'features' => __('messages.seo.features_description'),
        'services' => __('messages.seo.services_description'),
        'pricing' => __('messages.seo.pricing_description'),
        'contact' => __('messages.seo.contact_description'),
        'feedback' => __('messages.seo.feedback_description'),
        'articles' => __('messages.seo.articles_description'),
        'landing.lims_indonesia' => __('messages.seo.landing_lims_indonesia_description'),
        'landing.software_lims' => __('messages.seo.landing_software_lims_description'),
        'landing.implementasi_lims' => __('messages.seo.landing_implementasi_lims_description'),
        'landing.konsultasi_lims' => __('messages.seo.landing_konsultasi_lims_description'),
        'landing.lims_farmasi' => __('messages.seo.landing_lims_farmasi_description'),
        'landing.lims_pdam' => __('messages.seo.landing_lims_pdam_description'),
        'landing.lims_food_beverage' => __('messages.seo.landing_lims_food_beverage_description'),
        'landing.data_integrity_lims' => __('messages.seo.landing_data_integrity_lims_description'),
        'landing.gxp_indonesia' => __('messages.seo.landing_gxp_indonesia_description'),
        'legal' => __('messages.seo.legal_description'),
        'privacy' => __('messages.seo.privacy_description'),
        'cookie' => __('messages.seo.cookie_description'),
        'terms' => __('messages.seo.terms_description'),
    ];
    if (isset($serviceDetailKeys[$currentRoute])) {
        $sk = $serviceDetailKeys[$currentRoute];
        $pageTitle = __('messages.page_service_detail.' . $sk . '.hero_title');
        $pageDescription = __('messages.page_service_detail.' . $sk . '.hero_subtitle');
    } else {
        $pageTitle = $seoTitles[$currentRoute] ?? $seoTitles['home'];
        $pageDescription = $seoDescriptions[$currentRoute] ?? $seoDescriptions['home'];
    }
    $seoTitleProvided = isset($seoTitle);
    $seoTitle = $seoTitleProvided ? $seoTitle : $pageTitle . ' | ' . config('app.brand');
    if (! $seoTitleProvided && isset($serviceDetailKeys[$currentRoute]) && $serviceDetailKeys[$currentRoute] === 'lims') {
        $seoTitle = __('messages.seo.services_lims_title') . ' | ' . config('app.brand');
    }
    if (! $seoTitleProvided && in_array($currentRoute, ['home', 'services.lims', 'landing.lims_farmasi'], true)) {
        $t = \Illuminate\Support\Str::lower((string) $seoTitle);
        if (! str_contains($t, 'lims farmasi')) {
            $seoTitle .= ' | lims farmasi';
        }
    }
    if (!isset($seoDescription)) {
        if (isset($serviceDetailKeys[$currentRoute]) && $serviceDetailKeys[$currentRoute] === 'lims') {
            $seoDescription = \Illuminate\Support\Str::limit('Harga LIMS Indonesia dari vendor LIMS Indonesia. Jual software LIMS & implementasi untuk lab farmasi, PDAM/air, dan food & beverage.', 155);
        } else {
            $seoDescription = \Illuminate\Support\Str::limit($pageDescription, 155);
        }
    }
    $seoKeywordsMap = [
        'home' => 'lims farmasi, layanan lims abifa, lims indonesia, pt abifa teknik indonesia, harga lims indonesia, vendor lims indonesia, jual software lims, sistem lims terbaik, lims farmasi indonesia, lims air minum, lims makanan, sistem lims untuk laboratorium air, software lab untuk industri makanan, software qc farmasi, vendor lims farmasi indonesia',
        'services' => 'layanan lims abifa, lims indonesia, harga lims indonesia, vendor lims indonesia, jual software lims, implementasi lims, sistem lims terbaik, lims farmasi indonesia, validasi csv, gxp indonesia, data integrity lims, alcoa+',
        'pricing' => 'harga lims indonesia, vendor lims indonesia, jual software lims, implementasi lims, konsultasi lims, sistem lims terbaik, lims farmasi indonesia',
        'contact' => 'hubungi vendor lims indonesia, demo lims, harga lims indonesia, konsultasi lims, implementasi lims, layanan lims abifa, pt abifa teknik indonesia',
        'articles' => 'artikel lims, lims indonesia, lims farmasi indonesia, harga lims indonesia, vendor lims indonesia, jual software lims, implementasi lims, data integrity alcoa+, gxp indonesia, validasi csv',
        'about' => 'pt abifa teknik indonesia, layanan lims abifa, lims indonesia, vendor lims indonesia, implementasi lims, konsultasi lims',
        'features' => 'software lims, sistem lims terbaik, data integrity lims, alcoa+, gxp indonesia, audit trail, e-signature, validasi csv',
        'feedback' => 'layanan lims abifa, vendor lims indonesia, konsultasi lims, implementasi lims, harga lims indonesia',
        'landing.lims_indonesia' => 'lims indonesia, layanan lims abifa, pt abifa teknik indonesia, harga lims indonesia, vendor lims indonesia, jual software lims, implementasi lims, sistem lims terbaik',
        'landing.software_lims' => 'software lims, jual software lims, software lims indonesia, vendor lims indonesia, harga lims indonesia, lims farmasi indonesia',
        'landing.implementasi_lims' => 'implementasi lims, jasa implementasi lims, implementasi lims farmasi, vendor lims indonesia, sistem lims terbaik',
        'landing.konsultasi_lims' => 'konsultasi lims, vendor lims indonesia, harga lims indonesia, implementasi lims, layanan lims abifa',
        'landing.lims_farmasi' => 'lims farmasi, lims farmasi indonesia, software qc farmasi, vendor lims farmasi indonesia, implementasi lims farmasi',
        'landing.lims_pdam' => 'lims air minum, lims pdam, sistem laboratorium pdam, sistem lims untuk laboratorium air, monitoring kualitas air',
        'landing.lims_food_beverage' => 'lims makanan, lims food beverage, software lab untuk industri makanan, sistem qc makanan, vendor lims indonesia',
        'landing.data_integrity_lims' => 'data integrity lims, alcoa+, gxp indonesia, audit trail, electronic signature, compliance',
        'landing.gxp_indonesia' => 'gxp indonesia, konsultasi gxp, compliance farmasi, data integrity alcoa+, validasi csv',
        'services.lims' => 'harga lims indonesia, vendor lims indonesia, jual software lims, sistem lims terbaik, implementasi lims, lims farmasi indonesia, lims air minum, lims makanan, sistem lims untuk laboratorium air, software lab untuk industri makanan, software qc farmasi, vendor lims farmasi indonesia',
    ];
    $defaultKeywords =
        'lims farmasi, lims indonesia, layanan lims abifa, software lims, laboratory information management system, beli lims, harga lims indonesia, vendor lims indonesia, jual software lims, sistem lims terbaik, lims farmasi indonesia, lims air minum, lims makanan, sistem lims untuk laboratorium air, software lab untuk industri makanan, software qc farmasi, vendor lims farmasi indonesia, implementasi lims, jasa implementasi lims, implementasi lims farmasi, sistem lims terbaik indonesia, sistem lab farmasi, software lab indonesia, sistem lims untuk pdam, lims untuk laboratorium air, sistem laboratorium pdam, monitoring kualitas air, lims food & beverage, sistem qc makanan, lims untuk industri farmasi indonesia, gxp indonesia, validasi csv, data integrity lims, alcoa+, pt abifa teknik indonesia, konsultasi lims, penjualan lims, biopharmaceutical, food beverages, apa itu lims, manfaat lims, lims vs excel, cara memilih lims untuk laboratorium';
    $seoKeywords = isset($seoKeywords) ? $seoKeywords : ($seoKeywordsMap[$currentRoute] ?? $defaultKeywords);
    $seoImage = isset($seoImage) ? $seoImage : asset('assets/img/iconlogo.png');
    $seoImageAbsolute = str_starts_with($seoImage, 'http') ? $seoImage : url($seoImage);
    $seoImageAlt = isset($seoImageAlt) ? $seoImageAlt : config('app.brand') . ' - LIMS & Consulting Farmasi Indonesia';
    // Use canonical based on the configured app URL (scheme/host),
    // so redirects (http->https, domain->domain) don't create a mismatch.
    // Also remove query string to prevent multiple canonicals.
    $canonicalUrl = isset($canonicalUrl)
        ? $canonicalUrl
        : rtrim((string) config('app.url'), '/') . (request()->path() ? ('/' . ltrim(request()->path(), '/')) : '');
    $locale = str_replace('_', '-', app()->getLocale());
    $altLocale = $locale === 'id' ? 'en' : 'id';
@endphp

<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<meta name="keywords" content="{{ $seoKeywords }}">
<meta name="author" content="{{ config('app.brand') }}">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#2596be">
<meta name="geo.region" content="ID">
<link rel="canonical" href="{{ $canonicalUrl }}">

{{-- Hreflang - Alternate language untuk SEO multilingual --}}
<link rel="alternate" hreflang="{{ $locale }}" href="{{ $canonicalUrl }}">
<link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">

{{-- Google tag (gtag.js) --}}
<script async src="https://www.googletagmanager.com/gtag/js?id=G-5LT0NYVEB5"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-5LT0NYVEB5');
</script>

{{-- Google Search Console - Verifikasi di .env: GOOGLE_SITE_VERIFICATION=xxx --}}
@if (config('app.google_site_verification'))
    <meta name="google-site-verification" content="{{ config('app.google_site_verification') }}">
@endif

{{-- JSON-LD Schema - Organization & WebSite (URL absolut agar Google baca icon/logo) --}}
@php
    $absoluteAppUrl = rtrim(config('app.url'), '/');
    $absoluteLogo = str_starts_with($absoluteAppUrl, 'http')
        ? $absoluteAppUrl . '/assets/img/iconlogo.png'
        : url(asset('assets/img/iconlogo.png'));
@endphp
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => config('app.brand'),
    'url' => $absoluteAppUrl,
    'logo' => $absoluteLogo,
    'image' => $absoluteLogo,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => config('app.address'),
    ],
    'contactPoint' => [
        '@type' => 'ContactPoint',
        'email' => config('app.email'),
        'contactType' => 'customer service',
        'availableLanguage' => ['Indonesian', 'English'],
        'areaServed' => 'ID',
    ],
    'sameAs' => array_values(array_filter([config('app.instagram'), config('app.linkedin'), config('app.facebook'), config('app.twitter')])),
]) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => config('app.brand'),
    'url' => $absoluteAppUrl,
    'description' => $seoDescription,
    'publisher' => ['@type' => 'Organization', 'name' => config('app.brand')],
    'inLanguage' => ['id', 'en'],
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => ['@type' => 'EntryPoint', 'urlTemplate' => $absoluteAppUrl . '/services?q={search_term_string}'],
        'query-input' => 'required name=search_term_string',
    ],
]) !!}
</script>

{{-- Product/Service Schema untuk halaman LIMS - optimasi pencarian "penjualan product LIMS" --}}
@if (isset($serviceDetailKeys[$currentRoute]) && $serviceDetailKeys[$currentRoute] === 'lims')
    <script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => 'LIMS — Laboratory Information Management System',
    'description' => 'Harga LIMS Indonesia dari vendor LIMS Indonesia. Jual software LIMS dan implementasi untuk lab farmasi, PDAM/air minum, serta food & beverage. Data integrity (ALCOA+), GxP compliance, validasi CSV, training.',
    'image' => asset('assets/img/iconlogo.png'),
    'brand' => ['@type' => 'Brand', 'name' => config('app.brand')],
    'offers' => [
        '@type' => 'Offer',
        'url' => $canonicalUrl,
        'priceCurrency' => 'IDR',
        'availability' => 'https://schema.org/InStock',
        'seller' => ['@type' => 'Organization', 'name' => config('app.brand')],
    ],
    'url' => $canonicalUrl,
]) !!}
</script>
    <script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Penjualan & Implementasi LIMS Indonesia',
    'description' => 'Layanan penjualan software LIMS, implementasi (farmasi), validasi CSV, dan training untuk laboratorium farmasi/QC, PDAM/air, dan food & beverage. PT Abifa Teknik Indonesia.',
    'provider' => ['@type' => 'Organization', 'name' => config('app.brand')],
    'areaServed' => 'ID',
    'url' => $canonicalUrl,
]) !!}
</script>
@endif

{{-- BreadcrumbList - navigasi untuk rich results --}}
@if (isset($serviceDetailKeys[$currentRoute]))
    <script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => config('app.url') . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => config('app.url') . '/services'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $pageTitle ?? 'Service', 'item' => $canonicalUrl],
    ],
]) !!}
</script>
@endif

{{-- JSON-LD BlogPosting - artikel detail (Google baca judul, gambar, deskripsi, tanggal) --}}
@if (!empty($seoArticleSchema))
    <script type="application/ld+json">
{!! json_encode($seoArticleSchema) !!}
</script>
@endif

{{-- JSON-LD ItemList/Blog - halaman index artikel --}}
@if (!empty($seoArticlesListSchema))
    <script type="application/ld+json">
{!! json_encode($seoArticlesListSchema) !!}
</script>
@endif

{{-- JSON-LD Schema - AI Assistant Chat (SoftwareApplication) untuk SEO & discovery Google --}}
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => __('messages.seo_chat.name'),
    'description' => __('messages.seo_chat.description'),
    'applicationCategory' => 'BusinessApplication',
    'applicationSubCategory' => 'Customer Service Chat',
    'operatingSystem' => 'Web',
    'featureList' => __('messages.seo_chat.feature_list'),
    'url' => $absoluteAppUrl,
    'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'IDR',
    ],
    'author' => [
        '@type' => 'Organization',
        'name' => config('app.brand'),
        'url' => $absoluteAppUrl,
    ],
]) !!}
</script>

{{-- JSON-LD Schema - FAQPage untuk AI Assistant (rich results di Google) --}}
@php
    $chatFaq = __('messages.seo_chat.faq');
    $chatFaqItems = is_array($chatFaq) ? $chatFaq : [];
    $faqMainEntity = array_values(
        array_filter(
            array_map(function ($item) {
                if (!is_array($item) || empty($item['q']) || empty($item['a'])) {
                    return null;
                }
                return [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ];
            }, $chatFaqItems),
        ),
    );
@endphp
@if (!empty($faqMainEntity))
    <script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqMainEntity]) !!}
</script>
@endif

<!-- Open Graph / Facebook (Google baca untuk rich result) -->
<meta property="og:type" content="{{ $seoOgType ?? 'website' }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:image" content="{{ $seoImageAbsolute }}">
<meta property="og:image:alt" content="{{ $seoImageAlt }}">
<meta property="og:image:width" content="{{ $seoImageWidth ?? 1200 }}">
<meta property="og:image:height" content="{{ $seoImageHeight ?? 630 }}">
<meta property="og:locale" content="{{ $locale }}">
<meta property="og:site_name" content="{{ config('app.brand') }}">
@if (!empty($seoArticlePublishedTime))
    <meta property="article:published_time" content="{{ $seoArticlePublishedTime }}">
@endif
@if (!empty($seoArticleModifiedTime))
    <meta property="article:modified_time" content="{{ $seoArticleModifiedTime }}">
@endif
@if (!empty($seoArticleSection))
    <meta property="article:section" content="{{ $seoArticleSection }}">
@endif
@if (!empty($seoArticleAuthor))
    <meta property="article:author" content="{{ $seoArticleAuthor }}">
@endif

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="{{ $canonicalUrl }}">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImageAbsolute }}">
<meta name="twitter:image:alt" content="{{ $seoImageAlt }}">

{{-- Favicons - URL absolut agar Google & crawler baca icon --}}
@php
    $faviconBase = rtrim(config('app.url'), '/');
    $faviconBaseAbsolute = str_starts_with($faviconBase, 'http') ? $faviconBase : url($faviconBase);
@endphp
<link rel="icon" type="image/png" href="{{ $faviconBaseAbsolute }}/favicon-96x96.png" sizes="96x96">
<link rel="icon" type="image/png" href="{{ $faviconBaseAbsolute }}/web-app-manifest-192x192.png" sizes="192x192">
<link rel="icon" type="image/png" href="{{ $faviconBaseAbsolute }}/web-app-manifest-512x512.png" sizes="512x512">
<link rel="icon" type="image/svg+xml" href="{{ $faviconBaseAbsolute }}/favicon.svg">
<link rel="shortcut icon" href="{{ $faviconBaseAbsolute }}/favicon.ico">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $faviconBaseAbsolute }}/apple-touch-icon.png">
<meta name="apple-mobile-web-app-title" content="{{ config('app.brand') }}">
<link rel="manifest" href="{{ $faviconBaseAbsolute }}/site.webmanifest">


<!-- Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Raleway:wght@400;500;600;700&display=swap"
    rel="stylesheet">

<!-- Vendor CSS Files -->
<link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

{{-- Main CSS (cache-bust: ?v= mtime agar perubahan SCSS langsung terlihat setelah compile) --}}
<link href="{{ asset('assets/css/main.min.css') }}?v={{ filemtime(public_path('assets/css/main.min.css')) }}"
    rel="stylesheet">

{{-- Google AdSense - Publisher ID di .env: GOOGLE_ADSENSE_ID=ca-pub-xxx --}}
@if (config('app.google_adsense_id'))
    <script async
        src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('app.google_adsense_id') }}"
        crossorigin="anonymous"></script>
@endif
