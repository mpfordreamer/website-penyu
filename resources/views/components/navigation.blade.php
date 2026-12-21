@props(['locale', 'filters' => [], 'categories' => [], 'experience' => null, 'articleSlug' => null, 'articleLocales' => []])
@php
    $navigationPages = [
        'home' => ['route' => 'home', 'active' => 'home'],
        'about' => ['route' => 'about', 'active' => 'about'],
        'articles' => ['route' => 'articles.index', 'active' => 'articles.*'],
        'contact' => ['route' => 'contact', 'active' => 'contact'],
        'donation' => ['route' => 'donation', 'active' => 'donation'],
        'gallery' => ['route' => 'gallery', 'active' => 'gallery'],
    ];
@endphp
<div class="container navigation">
    <a class="wordmark" href="{{ route('home', ['locale' => $locale]) }}" aria-label="{{ config('bulih.name') }}">
        <img class="brand-logo" src="{{ asset('images/balibulih-logo.webp') }}" alt="{{ config('bulih.name') }}" width="1500" height="1500" loading="eager" decoding="async">
        <span class="brand-text">{{ config('bulih.name') }}</span>
    </a>
    <nav class="desktop-nav" aria-label="{{ __('site.nav.primary') }}">
        @foreach($navigationPages as $label => $item)
            <a href="{{ route($item['route'], ['locale' => $locale]) }}" @if(request()->routeIs($item['active'])) aria-current="page" @endif>{{ __('bulih.nav.'.$label) }}</a>
        @endforeach
    </nav>
    <div class="navigation-actions">
        <x-language-switcher :locale="$locale" :filters="$filters" :categories="$categories" :experience="$experience" :article-slug="$articleSlug" :article-locales="$articleLocales" :compact="true" />
        <div class="desktop-tools">
            <x-reservation-link :compact="true" placement="header_desktop" />
        </div>
        <details class="site-menu" data-menu>
            <summary>
                <span class="menu-bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="sr-only">{{ __('site.nav.menu') }}</span>
            </summary>
            <div class="menu-content">
                <x-reservation-link :compact="true" class="menu-reservation" placement="header_mobile" />
                <nav class="primary-nav" aria-label="{{ __('site.nav.primary') }}">
                    @foreach($navigationPages as $label => $item)
                        <a href="{{ route($item['route'], ['locale' => $locale]) }}" @if(request()->routeIs($item['active'])) aria-current="page" @endif>{{ __('bulih.nav.'.$label) }}</a>
                    @endforeach
                </nav>
            </div>
        </details>
    </div>
</div>
