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
        @forelse($articles as $item)
            @php
                $slug = $item['slug'];
            @endphp
            <article class="article-entry{{ $item['photo'] ? '' : ' article-entry--text' }}">
                @if($item['photo'])
                    <a class="article-entry__media" href="{{ route('articles.show', ['slug' => $slug]) }}" data-image-frame>
                        <x-article-image :photo="$item['photo']" :eager="$loop->first" />
                    </a>
                @endif
                <div class="article-entry__body">
                    <p class="section-label">{{ $item['topic'] }}</p>
                    <h2><a href="{{ route('articles.show', ['slug' => $slug]) }}">{{ $item['title'] }}</a></h2>
                    <p>{{ $item['summary'] }}</p>
                </div>
            </article>
        @empty
            <p class="lead">{{ __('articles.empty') }}</p>
        @endforelse
    </div>
    <x-article-pagination :paginator="$articles" />
</div>
@endsection
