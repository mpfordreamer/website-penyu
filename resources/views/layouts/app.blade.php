<!doctype html>
@php
    $siteLocale = in_array(app()->getLocale(), ['en', 'id'], true) ? app()->getLocale() : 'en';
@endphp
<html lang="{{ $siteLocale }}" data-type="place" data-motion="live">
<head>
    <meta charset="utf-8">
    @if($analyticsContext = \App\Support\Analytics::context())
        <meta name="analytics-context" content="{{ $analyticsContext }}">
        <script src="{{ asset('js/analytics.js') }}" defer></script>
    @endif
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="page-type" content="place">
    <meta name="site-kind" content="other">
    <meta name="page-kind" content="place">
    <meta name="description" content="@yield('description', __('bulih.home.meta_description'))">
    <meta property="og:title" content="@yield('title') | {{ config('bulih.name') }}">
    <meta property="og:description" content="@yield('description', __('bulih.home.meta_description'))">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:image" content="{{ $article['photo']['url'] ?? \App\Support\Seo::absolute(config('bulih.hero_image')) }}">
    <meta property="og:url" content="{{ \App\Support\Seo::canonical() }}">
    @if(isset($jsonLd))
        <script type="application/ld+json">{!! $jsonLd !!}</script>
        @if($article['published_at'])<meta property="article:published_time" content="{{ $article['published_at']->toIso8601String() }}">@endif
        @if($article['content_updated_at'])<meta property="article:modified_time" content="{{ $article['content_updated_at']->toIso8601String() }}">@endif
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#F7F9FC">
    <script src="{{ asset('js/appearance.js') }}"></script>
    @if(app()->isProduction() && str_starts_with((string) config('app.url'), 'https://'))
        <link rel="canonical" href="{{ \App\Support\Seo::canonical() }}">
    @endif
    @php
        $hreflangRoutes = ['home', 'about', 'articles.index', 'articles.show', 'donation', 'gallery', 'contact', 'guide'];
        $currentRouteName = request()->route()?->getName();
        $hreflangParams = $currentRouteName === 'articles.show' && is_string($articleSlug ?? null) ? ['slug' => $articleSlug] : [];
    @endphp
    @if(in_array($currentRouteName, $hreflangRoutes, true) && ($currentRouteName !== 'articles.show' || $hreflangParams !== []) && ! ($currentRouteName === 'articles.index' && request()->integer('page', 1) > 1))
        @foreach($currentRouteName === 'articles.show' ? ($articleLocales ?? []) : ['en', 'id'] as $alternateLocale)
            <link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ \App\Support\Seo::url($currentRouteName, array_merge($hreflangParams, ['locale' => $alternateLocale])) }}">
        @endforeach
    @endif
    <link rel="icon" type="image/webp" sizes="1500x1500" href="{{ asset('images/balibulih-logo2.webp') }}">
    <title>@yield('title') | {{ config('bulih.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/penyu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/taste/motion/motion.css') }}">
    <link rel="preload" href="{{ asset('fonts/instrument-serif.ttf') }}" as="font" type="font/ttf" crossorigin>
    <script src="{{ asset('js/penyu.js') }}" defer></script>
    <script src="{{ asset('js/image-fallback.js') }}" defer></script>
    <script type="module" src="{{ asset('assets/taste/motion/motion.js') }}"></script>
    <script type="module" src="{{ asset('assets/taste/moments/moments.js') }}"></script>
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main-content">{{ __('site.accessibility.skip') }}</a>
    <header class="site-header">
        <x-navigation :locale="$siteLocale" :filters="$filters ?? []" :categories="$categories ?? []" :experience="$experience ?? null" :article-slug="$articleSlug ?? null" :article-locales="$articleLocales ?? []" />
    </header>
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>
    <footer class="site-footer closing">
        @unless(request()->routeIs('home'))<x-bulih-banner />@endunless
        <div class="container footer-layout">
            <div>
                <a class="wordmark" href="{{ route('home', ['locale' => $siteLocale]) }}" aria-label="{{ config('bulih.name') }}">
                    <img class="brand-logo" src="{{ asset('images/balibulih-logo.webp') }}" alt="{{ config('bulih.name') }}" width="1500" height="1500" loading="lazy" decoding="async">
                    <span class="brand-text">{{ config('bulih.name') }}</span>
                </a>
            </div>
            <nav aria-label="{{ __('bulih.nav.menu') }}">
                <h2 class="footer-heading">{{ __('bulih.nav.menu') }}</h2>
                @foreach(['home' => 'home', 'about' => 'about', 'articles' => 'articles.index', 'contact' => 'contact', 'donation' => 'donation', 'gallery' => 'gallery'] as $label => $routeName)
                    <a href="{{ route($routeName, ['locale' => $siteLocale]) }}">{{ __('bulih.nav.'.$label) }}</a>
                @endforeach
            </nav>
            <div class="bulih-footer-contact">
                <h2 class="footer-heading">{{ __('bulih.nav.contact') }}</h2>
                <a href="tel:{{ config('bulih.contact_phone') }}">{{ config('bulih.contact_phone') }}</a>
                <a href="mailto:{{ config('bulih.contact_email') }}">{{ config('bulih.contact_email') }}</a>
                <div class="footer-address">
                    <h2 class="footer-heading">{{ __('bulih.contact.address_heading') }}</h2>
                    <p>{{ config('bulih.contact_address') }}</p>
                </div>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>{{ __('bulih.footer.copyright') }}</p>
            <p>{{ __('bulih.footer.made_by') }}</p>
        </div>
    </footer>
    @if(config('bulih.whatsapp_url'))
        <a class="button whatsapp-chat" data-whatsapp-chat data-analytics-action="whatsapp_clicked" data-analytics-placement="floating_chat" href="{{ config('bulih.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('site.contact.whatsapp_chat') }}">
            <svg data-whatsapp-icon width="32" height="32" viewBox="0 0 24 24" fill="currentColor" stroke="none" aria-hidden="true" focusable="false">
                <path d="M20.52 3.48A11.91 11.91 0 0 0 12.05 0C5.46 0 .1 5.36.1 11.95c0 2.1.55 4.16 1.6 5.97L0 24l6.25-1.64a11.93 11.93 0 0 0 5.8 1.48h.01C18.64 23.84 24 18.48 24 11.9c0-3.19-1.24-6.18-3.48-8.42ZM12.06 21.82h-.01a9.91 9.91 0 0 1-5.05-1.38l-.36-.21-3.71.97.99-3.62-.24-.37a9.89 9.89 0 0 1-1.52-5.26c0-5.48 4.46-9.94 9.94-9.94 2.66 0 5.15 1.04 7.03 2.91a9.87 9.87 0 0 1 2.91 7.02c0 5.48-4.46 9.88-9.98 9.88Zm5.45-7.43c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15s-.77.97-.94 1.17c-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.09 4.49.71.3 1.27.48 1.7.62.71.23 1.36.2 1.87.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z" />
            </svg>
        </a>
    @endif
    <dialog class="language-dialog" data-language-dialog aria-labelledby="language-dialog-title" aria-describedby="language-dialog-description">
        <h2 id="language-dialog-title">{{ __('site.language.title') }}</h2>
        <p id="language-dialog-description">{{ __('site.language.warning') }}</p>
        <div class="actions">
            <button type="button" class="button button-secondary" data-language-cancel autofocus>{{ __('site.language.cancel') }}</button>
            <button type="button" class="button" data-language-confirm>{{ __('site.language.confirm') }}</button>
        </div>
    </dialog>
</body>
</html>
