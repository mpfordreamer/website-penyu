@props(['locale', 'filters' => [], 'categories' => [], 'experience' => null])
@php($navigationPages = ['home', 'about', 'contact', 'donation', 'gallery'])
<div class="container navigation">
    <a class="wordmark" href="{{ route('home', ['locale' => $locale]) }}" aria-label="{{ config('bulih.name') }}">
        <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="{{ config('bulih.name') }}" width="239" height="163" loading="eager" decoding="async">
        <span class="brand-text">{{ config('bulih.name') }}</span>
    </a>
    <nav class="desktop-nav" aria-label="{{ __('site.nav.primary') }}">
        @foreach($navigationPages as $page)
            <a href="{{ route($page, ['locale' => $locale]) }}" @if(request()->routeIs($page)) aria-current="page" @endif>{{ __('bulih.nav.'.$page) }}</a>
        @endforeach
    </nav>
    <div class="navigation-actions">
        <x-language-switcher :locale="$locale" :filters="$filters" :categories="$categories" :experience="$experience" :compact="true" />
        <div class="desktop-tools">
            <x-reservation-link :compact="true" />
        </div>
        <details class="site-menu" data-menu>
            <summary>
                <span class="menu-bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="sr-only">{{ __('site.nav.menu') }}</span>
            </summary>
            <div class="menu-content">
                <x-reservation-link :compact="true" class="menu-reservation" />
                <nav class="primary-nav" aria-label="{{ __('site.nav.primary') }}">
                    @foreach($navigationPages as $page)
                        <a href="{{ route($page, ['locale' => $locale]) }}" @if(request()->routeIs($page)) aria-current="page" @endif>{{ __('bulih.nav.'.$page) }}</a>
                    @endforeach
                </nav>
            </div>
        </details>
    </div>
</div>
