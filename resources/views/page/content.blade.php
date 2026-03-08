@php
    $currentRoute = $currentRoute ?? (request()->route()?->getName() ?? 'home');
    $serviceDetailRoutes = [
        'services.lims' => 'lims',
        'services.gxp' => 'gxp',
        'services.csv' => 'csv',
        'services.training' => 'training',
        'services.cqv' => 'cqv',
        'services.pharmaceutical' => 'pharmaceutical',
        'services.biopharmaceutical' => 'biopharmaceutical',
        'services.food_beverages' => 'food_beverages',
    ];
    $serviceKey = $serviceDetailRoutes[$currentRoute] ?? null;
@endphp

@if ($serviceKey)
    @include('page.service.detail', ['serviceKey' => $serviceKey])
    @include('page.client')
@elseif ($currentRoute === 'home')
    @include('page.banner.hero')
    @include('page.home.section1')
    @include('page.home.landing_content')
    @include('page.home.section2')
    @include('page.home.section3')
    @include('page.home.section4')
    @include('page.home.section5')
    @include('page.home.section6')
    @include('page.home.section7')
    @include('page.home.section8')
    @include('page.home.section9')
    @include('page.home.section11')
@elseif($currentRoute === 'about')
    @include('page.about')
    @include('page.client')
@elseif($currentRoute === 'features')
    @include('page.features')
    @include('page.client')
@elseif($currentRoute === 'services')
    @include('page.services')
    @include('page.client')
@elseif($currentRoute === 'pricing')
    @include('page.pricing')
    @include('page.client')
@elseif($currentRoute === 'contact')
    @include('page.contact')
    @include('page.client')
@elseif($currentRoute === 'articles')
    @include('page.articles.index')
@elseif($currentRoute === 'articles.show')
    @include('page.articles.show')
@elseif($currentRoute === 'articles.insight')
    @include('page.articles.insight')
@elseif($currentRoute === 'feedback')
    @include('page.feedback')
@elseif($currentRoute === 'legal')
    @include('page.legal')
@elseif($currentRoute === 'privacy')
    @include('page.privacy')
@elseif($currentRoute === 'cookie')
    @include('page.cookie')
@elseif($currentRoute === 'terms')
    @include('page.terms')
@else
    @include('page.banner.hero')
    @include('page.home.landing_content')
    @include('page.home.section1')
    @include('page.home.section2')
    @include('page.home.section3')
    @include('page.home.section4')
    @include('page.home.section5')
    @include('page.client')
    @include('page.home.section6')
    @include('page.home.section7')
    @include('page.home.section8')
    @include('page.home.section9')
    @include('page.home.section11')
@endif
