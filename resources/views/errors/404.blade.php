@extends('layouts.app')
@section('title', __('site.errors.404_title'))
@section('content')
<section class="container page-space error-page">
    <p class="error-code">404</p>
    <h1>{{ __('site.errors.404_title') }}</h1>
    <p class="lead">{{ __('site.errors.404_body') }}</p>
    <div class="actions">
        <a class="button" href="{{ route('experiences.index', ['locale' => in_array(app()->getLocale(), ['en', 'id'], true) ? app()->getLocale() : 'en']) }}">{{ __('site.nav.experiences') }}</a>
        <a class="text-link" href="{{ route('home', ['locale' => in_array(app()->getLocale(), ['en', 'id'], true) ? app()->getLocale() : 'en']) }}">{{ __('site.errors.home') }}</a>
    </div>
</section>
@endsection
