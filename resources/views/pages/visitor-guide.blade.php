@extends('layouts.app')
@section('title', __('site.guide.title'))
@section('content')
<div class="container page-space">
    <header class="page-heading">
        <h1>{{ __('site.guide.title') }}</h1>
        <p class="lead">{{ __('site.guide.intro') }}</p>
    </header>
    <div class="guide-layout">
        <nav class="guide-contents" aria-label="{{ __('site.guide.contents') }}">
            <h2>{{ __('site.guide.contents') }}</h2>
            <a href="#before-you-travel">{{ __('site.guide.before_title') }}</a>
            <a href="#around-turtles">{{ __('site.guide.wildlife_title') }}</a>
            <a href="#visiting-as-a-group">{{ __('site.guide.group_title') }}</a>
            <a href="#changing-plans">{{ __('site.guide.change_title') }}</a>
            <a href="#guidance-sources">{{ __('site.guide.source_title') }}</a>
        </nav>
        <div class="prose guide-prose">
            <section id="before-you-travel">
                <h2>{{ __('site.guide.before_title') }}</h2>
                <p>{{ __('site.guide.before_body') }}</p>
                <ul>@foreach(__('site.guide.before_items') as $item)<li>{{ $item }}</li>@endforeach</ul>
            </section>
            <section id="around-turtles">
                <h2>{{ __('site.guide.wildlife_title') }}</h2>
                <p>{{ __('site.guide.wildlife_body') }}</p>
                <ul>@foreach(__('site.guide.wildlife_items') as $item)<li>{{ $item }}</li>@endforeach</ul>
            </section>
            <section id="visiting-as-a-group">
                <h2>{{ __('site.guide.group_title') }}</h2>
                <p>{{ __('site.guide.group_body') }}</p>
            </section>
            <section id="changing-plans">
                <h2>{{ __('site.guide.change_title') }}</h2>
                <p>{{ __('site.guide.change_body') }}</p>
            </section>
            <section id="guidance-sources" class="source-note">
                <h2>{{ __('site.guide.source_title') }}</h2>
                <p>{{ __('site.guide.source_body') }}</p>
                <a class="text-link" href="https://www.fisheries.noaa.gov/topic/marine-life-viewing-guidelines/guidelines-and-distances" rel="noreferrer">{{ __('site.guide.source_link') }}</a>
            </section>
            <a class="button" href="{{ route('inquiries.create') }}">{{ __('site.guide.plan') }}</a>
        </div>
    </div>
</div>
@endsection
