@extends('layouts.app')
@section('title', $article['meta_title'])
@section('description', $article['meta_description'])
@section('og_type', 'article')
@section('content')
@php
    $imgIndex = $article['image_index'];
    $imgUrl = config('bulih.gallery')[$imgIndex];
    $imgAlt = config('bulih.gallery_alt.'.app()->getLocale())[$imgIndex];
    [$imgW, $imgH] = config('bulih.gallery_sizes')[$imgIndex];
@endphp
<div class="container page-space article-page">
    <nav class="article-breadcrumb" aria-label="{{ __('articles.breadcrumb_label') }}">
        <ol>
            <li><a href="{{ route('home') }}">{{ __('bulih.nav.home') }}</a></li>
            <li><a href="{{ route('articles.index') }}">{{ __('bulih.nav.articles') }}</a></li>
            <li aria-current="page">{{ $article['title'] }}</li>
        </ol>
    </nav>
    <article class="article-detail">
        <header class="hero article-detail__header" data-enter>
            <p class="section-label">{{ $article['topic'] }}</p>
            <h1>{{ $article['title'] }}</h1>
            <p class="lead">{{ $article['summary'] }}</p>
            <figure class="photo-frame photo-frame--landscape article-detail__photo">
                <img src="{{ $imgUrl }}" alt="{{ $imgAlt }}" width="{{ $imgW }}" height="{{ $imgH }}" loading="eager" fetchpriority="high" decoding="async">
            </figure>
        </header>
        <div class="prose article-detail__body">
            @foreach($article['sections'] as $section)
                <section>
                    <h2>{{ $section['heading'] }}</h2>
                    @foreach($section['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </section>
            @endforeach
            @if(! empty($article['sources']))
                <section class="source-note">
                    <h2>{{ __('articles.sources_title') }}</h2>
                    <ul>
                        @foreach($article['sources'] as $source)
                            <li><a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer">{{ $source['name'] }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
        <aside class="detail-aside article-detail__aside">
            <h2>{{ __('articles.visit_cta_title') }}</h2>
            <p>{{ __('articles.visit_cta_body') }}</p>
            <x-reservation-link />
        </aside>
    </article>
    @if(! empty($related))
        <section class="article-related" aria-labelledby="related-articles-title">
            <h2 id="related-articles-title">{{ __('articles.related_title') }}</h2>
            <div class="article-related__list">
                @foreach($related as $slug => $item)
                    <article class="article-related__item">
                        <p class="section-label">{{ $item['topic'] }}</p>
                        <h3><a href="{{ route('articles.show', ['slug' => $slug]) }}">{{ $item['title'] }}</a></h3>
                        <p>{{ $item['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
