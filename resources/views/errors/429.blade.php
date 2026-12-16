@extends('layouts.app')
@section('title', __('site.errors.429_title'))
@section('content')
<section class="container page-space error-page">
    <p class="error-code">429</p>
    <h1>{{ __('site.errors.429_title') }}</h1>
    <p class="lead">{{ __('site.errors.429_body') }}</p>
    <div class="actions">
        <a class="button button-secondary" href="{{ route('home', ['locale' => in_array(app()->getLocale(), ['en', 'id'], true) ? app()->getLocale() : 'en']) }}">{{ __('site.errors.home') }}</a>
        <a class="text-link" href="{{ route('contact', ['locale' => in_array(app()->getLocale(), ['en', 'id'], true) ? app()->getLocale() : 'en']) }}">{{ __('site.nav.contact') }}</a>
    </div>
</section>
@endsection
