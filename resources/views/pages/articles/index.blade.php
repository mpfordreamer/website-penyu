@extends('layouts.app')
@section('title', __('articles.meta_title'))
@section('description', __('articles.meta_description'))
@section('content')
<div class="container page-space">
    <header class="hero page-heading" data-enter>
        <h1>{{ __('articles.title') }}</h1>
        <p class="lead">{{ __('articles.intro') }}</p>
    </header>
    <div class="article-index">
        @foreach($articles as $slug => $item)
            @php
                $imgIndex = $item['image_index'];
                $imgUrl = config('bulih.gallery')[$imgIndex];
                $imgAlt = config('bulih.gallery_alt.'.app()->getLocale())[$imgIndex];
                [$imgW, $imgH] = config('bulih.gallery_sizes')[$imgIndex];
            @endphp
            <article class="article-entry">
                <a class="article-entry__media" href="{{ route('articles.show', ['slug' => $slug]) }}">
                    <img src="{{ $imgUrl }}" alt="{{ $imgAlt }}" width="{{ $imgW }}" height="{{ $imgH }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if($loop->first) fetchpriority="high" @endif decoding="async">
                </a>
                <div class="article-entry__body">
                    <p class="section-label">{{ $item['topic'] }}</p>
                    <h2><a href="{{ route('articles.show', ['slug' => $slug]) }}">{{ $item['title'] }}</a></h2>
                    <p>{{ $item['summary'] }}</p>
                    <a class="text-link" href="{{ route('articles.show', ['slug' => $slug]) }}">{{ __('bulih.home.articles.read_more') }}</a>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
