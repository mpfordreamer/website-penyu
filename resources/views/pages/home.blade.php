@extends('layouts.app')
@section('title', __('bulih.home.meta_title'))
@section('description', __('bulih.home.meta_description'))
@section('body_class', 'home-page')
@section('content')
@php
    $heroPath = '';
    $heroSize = null;
    $heroAlt = [];
    foreach ([
        [config('bulih.hero_image'), config('bulih.hero_alt')],
        [config('bulih.hero_fallback_image'), config('bulih.hero_fallback_alt')],
    ] as [$candidate, $alt]) {
        if (! is_string($candidate) || ! str_starts_with($candidate, 'images/')
            || str_contains($candidate, '..') || str_contains($candidate, ':')
            || ! is_file(public_path($candidate)) || ! is_array($alt)
            || trim((string) ($alt['en'] ?? '')) === '' || trim((string) ($alt['id'] ?? '')) === '') continue;
        $size = @getimagesize(public_path($candidate));
        if ($size && in_array($size['mime'], ['image/jpeg', 'image/png', 'image/webp', 'image/avif'], true)) {
            $heroPath = $candidate; $heroSize = $size; $heroAlt = $alt; break;
        }
    }
@endphp
<section id="hero" class="hero home-hero {{ $heroSize ? 'home-hero-with-image' : 'home-hero-text' }}" data-enter>
    @if($heroSize)
        <div class="hero-photo">
            <img class="home-hero-image" src="{{ asset($heroPath) }}" alt="{{ $heroAlt[app()->getLocale()] }}" width="{{ $heroSize[0] }}" height="{{ $heroSize[1] }}" fetchpriority="high" loading="eager" decoding="async" data-hero-image data-enter-media>
        </div>
    @endif
    <div class="container home-hero-copy">
        <h1>{{ __('bulih.home.title') }}</h1>
        <p class="lead home-hero-intro">{{ __('bulih.home.hero_intro') }}</p>
        <div class="actions">
            <x-reservation-link />
            <a class="button btn button-outline-light" href="#visit-details">{{ __('bulih.home.details_link') }}</a>
        </div>
    </div>
</section>
<section id="more" class="container visit-section visit-planning" aria-labelledby="visit-planning-title">
    <div class="visit-copy">
        <p class="section-label">{{ __('bulih.home.planning.label') }}</p>
        <h2 id="visit-planning-title">{{ __('bulih.home.planning.title') }}</h2>
        <p class="lead">{{ __('bulih.home.planning.body') }}</p>
        <p>{{ __('bulih.home.planning.solution') }}</p>
    </div>
</section>
<section id="visit-details" class="visit-section visit-details" aria-labelledby="visit-details-title">
    <div class="container section-heading">
        <p class="section-label">{{ __('bulih.home.details.label') }}</p>
        <h2 id="visit-details-title">{{ __('bulih.home.details.title') }}</h2>
    </div>
    <div class="visit-route" data-visit-route>
        <div class="container visit-chapters">
            @foreach(__('bulih.home.details.items') as $detail)
                <article class="visit-chapter">
                    <div class="visit-chapter-copy"><h3>{{ $detail['title'] }}</h3><p>{{ $detail['body'] }}</p></div>
                    <x-bulih-photo :index="[4, 2, 0][$loop->index]" ratio="landscape" />
                </article>
            @endforeach
        </div>
    </div>
    <div class="container visit-process">
        <h3>{{ __('bulih.home.details.process_title') }}</h3>
        <ol class="visit-steps">
            @foreach(__('bulih.home.details.steps') as $step)
                <li><h4>{{ $step['title'] }}</h4><p>{{ $step['body'] }}</p></li>
            @endforeach
        </ol>
        <a class="text-link" href="{{ route('guide') }}">{{ __('site.home.guide_link') }}</a>
    </div>
</section>
<x-location-section />
<section id="visit-proof" class="container visit-section visit-proof" aria-labelledby="visit-proof-title">
    <div class="section-heading">
        <p class="section-label">{{ __('bulih.home.proof.label') }}</p>
        <h2 id="visit-proof-title">{{ __('bulih.home.proof.title') }}</h2>
        <p class="lead">{{ __('bulih.home.proof.body') }}</p>
    </div>
    <x-bulih-gallery />
</section>
@php
    $homeArticles = __('articles.items');
@endphp
<section id="articles" class="visit-section home-articles" aria-labelledby="home-articles-title">
    <div class="container">
        <div class="section-heading home-articles__heading">
            <div>
                <p class="section-label">{{ __('bulih.home.articles.label') }}</p>
                <h2 id="home-articles-title">{{ __('bulih.home.articles.title') }}</h2>
                <p class="lead">{{ __('bulih.home.articles.body') }}</p>
            </div>
            <a class="text-link" href="{{ route('articles.index') }}">{{ __('bulih.home.articles.all_link') }}</a>
        </div>
        @if(is_array($homeArticles) && count($homeArticles) > 0)
            @php
                $leadSlug = array_key_first($homeArticles);
                $leadArticle = $homeArticles[$leadSlug];
                $leadImg = $leadArticle['image_index'];
                $otherArticles = array_slice($homeArticles, 1, 2, true);
            @endphp
            <div class="home-articles__grid">
                <article class="home-articles__lead">
                    <a class="home-articles__media" href="{{ route('articles.show', ['slug' => $leadSlug]) }}">
                        <img src="{{ config('bulih.gallery')[$leadImg] }}" alt="{{ config('bulih.gallery_alt.'.app()->getLocale())[$leadImg] }}" width="{{ config('bulih.gallery_sizes')[$leadImg][0] }}" height="{{ config('bulih.gallery_sizes')[$leadImg][1] }}" loading="lazy" decoding="async">
                    </a>
                    <p class="section-label">{{ $leadArticle['topic'] }}</p>
                    <h3><a href="{{ route('articles.show', ['slug' => $leadSlug]) }}">{{ $leadArticle['title'] }}</a></h3>
                    <p>{{ $leadArticle['summary'] }}</p>
                    <a class="text-link" href="{{ route('articles.show', ['slug' => $leadSlug]) }}">{{ __('bulih.home.articles.read_more') }}</a>
                </article>
                <div class="home-articles__list">
                    @foreach($otherArticles as $slug => $item)
                        @php
                            $itemImg = $item['image_index'];
                        @endphp
                        <article class="home-articles__item">
                            <a class="home-articles__thumb" href="{{ route('articles.show', ['slug' => $slug]) }}">
                                <img src="{{ config('bulih.gallery')[$itemImg] }}" alt="{{ config('bulih.gallery_alt.'.app()->getLocale())[$itemImg] }}" width="{{ config('bulih.gallery_sizes')[$itemImg][0] }}" height="{{ config('bulih.gallery_sizes')[$itemImg][1] }}" loading="lazy" decoding="async">
                            </a>
                            <div class="home-articles__item-copy">
                                <p class="section-label">{{ $item['topic'] }}</p>
                                <h3><a href="{{ route('articles.show', ['slug' => $slug]) }}">{{ $item['title'] }}</a></h3>
                                <p>{{ $item['summary'] }}</p>
                                <a class="text-link" href="{{ route('articles.show', ['slug' => $slug]) }}">{{ __('bulih.home.articles.read_more') }}</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
<x-bulih-banner :reservation="true" id="reserve" />
@endsection
