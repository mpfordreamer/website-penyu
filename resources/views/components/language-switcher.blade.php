@props(['locale', 'filters' => [], 'categories' => [], 'experience' => null, 'articleSlug' => null, 'articleLocales' => [], 'compact' => false])
@php
    $allowedRoutes = ['home', 'about', 'articles.index', 'articles.show', 'donation', 'gallery', 'experiences.index', 'experiences.show', 'guide', 'inquiries.create', 'inquiries.receipt', 'contact', 'privacy', 'terms'];
    $currentName = request()->route()?->getName();
    $counterpart = in_array($currentName, $allowedRoutes, true) ? $currentName : 'home';
    $publicParams = [];
    if ($counterpart === 'articles.show') {
        if (is_string($articleSlug) && $articleSlug !== '') {
            $publicParams['slug'] = $articleSlug;
        } else {
            $counterpart = 'articles.index';
        }
    }
    if ($counterpart === 'experiences.show') {
        $slug = $experience instanceof \Illuminate\Database\Eloquent\Model ? $experience->getRouteKey() : null;
        if (is_string($slug) && $slug !== '') {
            $publicParams['experience'] = $slug;
        } else {
            $counterpart = 'experiences.index';
        }
    }
    // Only controller-validated public filters cross languages, never form input or arbitrary query strings.
    if ($counterpart === 'experiences.index') {
        if (isset($filters['q']) && is_string($filters['q']) && $filters['q'] !== '') {
            $publicParams['q'] = $filters['q'];
        }
        if (isset($filters['category']) && in_array($filters['category'], $categories, true)) {
            $publicParams['category'] = $filters['category'];
        }
    }
    $languageNames = ['en' => 'English', 'id' => 'Bahasa Indonesia'];
    $currentLocale = isset($languageNames[$locale]) ? $locale : 'en';
    $flags = [
        'en' => '<svg class="language-flag" width="20" height="14" viewBox="0 0 60 30" aria-hidden="true" focusable="false"><rect width="60" height="30" fill="#012169"/><path d="M0 0 60 30M60 0 0 30" stroke="#fff" stroke-width="6"/><path d="M0 0 60 30M60 0 0 30" stroke="#C8102E" stroke-width="3"/><path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/><path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/></svg>',
        'id' => '<svg class="language-flag" width="20" height="14" viewBox="0 0 60 30" aria-hidden="true" focusable="false"><rect width="60" height="15" fill="#CE1126"/><rect y="15" width="60" height="15" fill="#fff"/></svg>',
    ];
@endphp
<nav class="language-switcher" aria-label="{{ __('site.accessibility.language') }}">
    <details class="language-menu" data-language-menu>
        <summary class="language-trigger">
            {!! $flags[$currentLocale] !!}
            <span aria-hidden="true">{{ strtoupper($currentLocale) }}</span>
            <span class="sr-only">{{ $languageNames[$currentLocale] }} ({{ __('site.accessibility.current_language') }})</span>
            <svg class="language-chevron" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </summary>
        <div class="language-options">
            @foreach($languageNames as $targetLocale => $languageName)
                @if($targetLocale === $currentLocale)
                    <span class="language-option is-current" lang="{{ $targetLocale }}" aria-current="true">
                        {!! $flags[$targetLocale] !!}
                        <span>{{ $languageName }}</span>
                        <svg class="language-check" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" focusable="false"><path d="M2.5 7.5 5.5 10.5 11.5 4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span class="sr-only">({{ __('site.accessibility.current_language') }})</span>
                    </span>
                @else
                    @php
                        $missingTranslation = $counterpart === 'articles.show' && ! in_array($targetLocale, $articleLocales, true);
                        $targetRoute = $missingTranslation ? 'articles.index' : $counterpart;
                        $targetParams = $missingTranslation ? [] : $publicParams;
                    @endphp
                    <a class="language-option" href="{{ route($targetRoute, array_merge($targetParams, ['locale' => $targetLocale])) }}" lang="{{ $targetLocale }}" hreflang="{{ $targetLocale }}" data-language-link>
                        {!! $flags[$targetLocale] !!}
                        <span>{{ $languageName }}@if($missingTranslation) · {{ __('articles.language_index', [], $targetLocale) }}@endif</span>
                    </a>
                @endif
            @endforeach
        </div>
    </details>
</nav>
