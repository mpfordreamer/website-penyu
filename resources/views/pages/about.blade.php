@extends('layouts.app')
@section('title', __('bulih.nav.about'))
@section('description', __('bulih.about.intro'))
@section('content')
<div class="container page-space">
    <header class="hero page-opening" data-enter>
        <div><h1>{{ __('bulih.about.title') }}</h1><p class="lead">{{ __('bulih.about.intro') }}</p></div>
        <x-bulih-photo :index="2" :eager="true" ratio="wide" />
    </header>
    <section class="editorial-story" aria-labelledby="about-story-title">
        <div class="bulih-editorial">
            <h2 id="about-story-title">{{ __('bulih.about.story_title') }}</h2>
            <div class="prose">
                @foreach(array_slice(__('bulih.about.story'), 0, 2) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
            </div>
        </div>
        <div class="bulih-editorial">
            <x-bulih-photo :index="4" :moment="true" ratio="portrait" />
            <div class="prose">
                <p>{{ __('bulih.about.story')[2] }}</p>
                <a class="button btn btn--primary bulih-section-link" href="{{ route('donation') }}">{{ __('bulih.about.join') }}</a>
            </div>
        </div>
    </section>
    <section class="home-spacing" aria-labelledby="about-mission-title">
        <div class="section-heading"><p class="section-label">{{ __('bulih.about.mission_label') }}</p><h2 id="about-mission-title">{{ __('bulih.about.mission_title') }}</h2></div>
        <div class="bulih-initiative-grid about-mission">
            @foreach(__('bulih.about.mission') as $mission)
                <article class="bulih-initiative"><h3>{{ $mission['title'] }}</h3><p>{{ $mission['body'] }}</p></article>
            @endforeach
        </div>
    </section>
    <section class="bulih-editorial" aria-labelledby="about-ocean-title">
        <div>
            <h2 id="about-ocean-title">{{ __('bulih.about.ocean_title') }}</h2>
            <div class="prose bulih-section-copy">@foreach(__('bulih.about.ocean') as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
        </div>
        <x-bulih-photo :index="13" ratio="wide" class="photo-frame--coast" />
    </section>
</div>
@endsection
