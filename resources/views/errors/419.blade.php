@extends('layouts.app')
@section('title', __('site.errors.419_title'))
@section('content')
<section class="container page-space error-page">
    <p class="error-code">419</p>
    <h1>{{ __('site.errors.419_title') }}</h1>
    <p class="lead">{{ __('site.errors.419_body') }}</p>
    <div class="actions">
        <a class="button" href="{{ route('inquiries.create', ['locale' => in_array(app()->getLocale(), ['en', 'id'], true) ? app()->getLocale() : 'en']) }}">{{ __('site.errors.new_form') }}</a>
        <a class="text-link" href="{{ route('home', ['locale' => in_array(app()->getLocale(), ['en', 'id'], true) ? app()->getLocale() : 'en']) }}">{{ __('site.errors.home') }}</a>
    </div>
</section>
@endsection
