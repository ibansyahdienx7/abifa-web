@php
    $currentRoute = $currentRoute ?? (request()->route()?->getName() ?? 'home');
@endphp
<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

        <a href="{{ route('home') }}" class="logo d-flex align-items-center gap-2 me-auto me-xl-0 text-decoration-none">
            <img src="{{ asset('assets/img/iconabifa.png') }}" alt="{{ config('app.brand') }}" class="logo-img">
            <span class="sitename">{{ str_replace('PT.', '', config('app.brand')) }}</span>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li>
                    <a href="{{ route('home') }}"
                        class="{{ $currentRoute == 'home' ? 'active' : '' }}">{{ __('messages.nav.home') }}</a>
                </li>
                <li>
                    <a href="{{ route('about') }}"
                        class="{{ $currentRoute == 'about' ? 'active' : '' }}">{{ __('messages.nav.about') }}</a>
                </li>
                <li>
                    <a href="{{ route('features') }}"
                        class="{{ $currentRoute == 'features' ? 'active' : '' }}">{{ __('messages.nav.features') }}</a>
                </li>
                <li>
                    <a href="{{ route('services') }}"
                        class="{{ $currentRoute == 'services' || str_starts_with($currentRoute ?? '', 'services.') ? 'active' : '' }}">{{ __('messages.nav.services') }}</a>
                </li>
                <li>
                    <a href="{{ route('pricing') }}"
                        class="{{ $currentRoute == 'pricing' ? 'active' : '' }}">{{ __('messages.nav.pricing') }}</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                        class="{{ $currentRoute == 'contact' ? 'active' : '' }}">{{ __('messages.nav.contact') }}</a>
                </li>
                <li>
                    <a href="{{ route('feedback') }}"
                        class="{{ $currentRoute == 'feedback' ? 'active' : '' }}">{{ __('messages.nav.feedback') }}</a>
                </li>
                <li class="dropdown">
                    <a href="#"><span>{{ __('messages.nav.dropdown') }}</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li>
                            <a href="{{ route('articles') }}"
                                class="{{ ($currentRoute ?? '') === 'articles' || str_starts_with($currentRoute ?? '', 'articles.') ? 'active' : '' }}">{{ __('messages.nav.articles') }}</a>
                        </li>
                        <li class="dropdown">
                            <a href="{{ route('services') }}#services"><span>{{ __('messages.nav.our_services') }}</span>
                                <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                            <ul>
                                <li><a href="{{ route('services.lims') }}">{{ __('messages.nav.lims') }}</a></li>
                                <li><a
                                        href="{{ route('services.gxp') }}">{{ __('messages.nav.gxp_consultation') }}</a>
                                </li>
                                <li><a href="{{ route('services.csv') }}">{{ __('messages.nav.csv') }}</a></li>
                                <li><a href="{{ route('services.training') }}">{{ __('messages.nav.training') }}</a>
                                </li>
                                <li><a href="{{ route('services.cqv') }}">{{ __('messages.nav.cqv_audit') }}</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="{{ route('services') }}#industries"><span>{{ __('messages.nav.industries') }}</span>
                                <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                            <ul>
                                <li><a
                                        href="{{ route('services.pharmaceutical') }}">{{ __('messages.footer.pharmaceutical') }}</a>
                                </li>
                                <li><a
                                        href="{{ route('services.biopharmaceutical') }}">{{ __('messages.footer.biopharmaceutical') }}</a>
                                </li>
                                <li><a
                                        href="{{ route('services.food_beverages') }}">{{ __('messages.footer.food_beverages') }}</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="locale-link">
                        <img src="{{ asset('assets/img/flags/' . (app()->getLocale() === 'id' ? 'id' : 'en') . '.svg') }}"
                            alt="{{ app()->getLocale() }}" width="20" height="10" class="locale-flag">
                        <span>{{ app()->getLocale() === 'id' ? 'ID' : 'EN' }}</span>
                        <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="{{ route('locale.switch', 'id') }}"
                                class="locale-link {{ app()->getLocale() === 'id' ? 'active' : '' }}">
                                <img src="{{ asset('assets/img/flags/id.svg') }}" alt="ID" width="20"
                                    height="10" class="locale-flag">
                                <span>{{ __('messages.nav.indonesian') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('locale.switch', 'en') }}"
                                class="locale-link {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                <img src="{{ asset('assets/img/flags/en.svg') }}" alt="EN" width="20"
                                    height="10" class="locale-flag">
                                <span>{{ __('messages.nav.english') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-wa-cta" href="{{ route('pricing') }}" rel="noopener"
            aria-label="{{ __('messages.nav.free_trial') }}">
            {{ __('messages.nav.free_trial') }}
        </a>

    </div>
</header>
