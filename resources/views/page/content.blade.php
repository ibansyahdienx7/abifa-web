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
    <div data-aos-delay="30">
        @include('page.service.detail', ['serviceKey' => $serviceKey])
    </div>
    <div data-aos-delay="30">
        @include('page.client')
    </div>
@elseif ($currentRoute === 'home')
    <div data-aos-delay="30">
        @include('page.banner.hero')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section1')
    </div>
    <div data-aos-delay="30">
        @include('page.home.landing_content')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section2')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section3')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section4')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section5')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section6')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section7')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section8')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section9')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section11')
    </div>
@elseif($currentRoute === 'about')
    <div data-aos-delay="30">
        @include('page.about')
    </div>
    <div data-aos-delay="30">
        @include('page.client')
    </div>
@elseif($currentRoute === 'features')
    <div data-aos-delay="30">
        @include('page.features')
    </div>
    <div data-aos-delay="30">
        @include('page.client')
    </div>
@elseif($currentRoute === 'services')
    <div data-aos-delay="30">
        @include('page.services')
    </div>
    <div data-aos-delay="30">
        @include('page.client')
    </div>
@elseif($currentRoute === 'pricing')
    <div data-aos-delay="30">
        @include('page.pricing')
    </div>
    <div data-aos-delay="30">
        @include('page.client')
    </div>
@elseif($currentRoute === 'contact')
    <div data-aos-delay="30">
        @include('page.contact')
    </div>
    <div data-aos-delay="30">
        @include('page.client')
    </div>
@elseif($currentRoute === 'articles')
    <div data-aos-delay="30">
        @include('page.articles.index')
    </div>
@elseif($currentRoute === 'articles.show')
    <div data-aos-delay="30">
        @include('page.articles.show')
    </div>
@elseif($currentRoute === 'articles.insight')
    <div data-aos-delay="30">
        @include('page.articles.insight')
    </div>
@elseif($currentRoute === 'feedback')
    <div data-aos-delay="30">
        @include('page.feedback')
    </div>
@elseif($currentRoute === 'legal')
    <div data-aos-delay="30">
        @include('page.legal')
    </div>
@elseif($currentRoute === 'privacy')
    <div data-aos-delay="30">
        @include('page.privacy')
    </div>
@elseif($currentRoute === 'cookie')
    <div data-aos-delay="30">
        @include('page.cookie')
    </div>
@elseif($currentRoute === 'terms')
    <div data-aos-delay="30">
        @include('page.terms')
    </div>
@else
    <div data-aos-delay="30">
        @include('page.banner.hero')
    </div>
    <div data-aos-delay="30">
        @include('page.home.landing_content')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section1')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section2')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section3')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section4')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section5')
    </div>
    <div data-aos-delay="30">
        @include('page.client')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section6')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section7')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section8')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section9')
    </div>
    <div data-aos-delay="30">
        @include('page.home.section11')
    </div>
@endif
