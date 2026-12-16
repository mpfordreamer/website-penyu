@extends('layouts.app')
@section('title', __('site.terms.title'))
@section('content')
<article class="container page-space legal-page">
    <header class="page-heading"><h1>{{ __('site.terms.title') }}</h1></header>
    @if(!empty($policyText))
        <div class="prose plain-text">{{ $policyText }}</div>
    @elseif(!config('penyu.terms_approved'))
        <x-state-panel :title="__('site.terms.pending_title')" :body="__('site.terms.pending_body')">
            <a class="text-link" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
        </x-state-panel>
    @else
        <div class="prose">
            <section><h2>{{ __('site.terms.inquiry_title') }}</h2><p>{{ __('site.terms.inquiry_body') }}</p></section>
            <section><h2>{{ __('site.terms.confirm_title') }}</h2><p>{{ __('site.terms.confirm_body') }}</p></section>
            <section><h2>{{ __('site.terms.welfare_title') }}</h2><p>{{ __('site.terms.welfare_body') }}</p><a class="text-link" href="{{ route('guide') }}">{{ __('site.nav.guide') }}</a></section>
        </div>
        <x-state-panel :title="__('site.terms.missing_title')" :body="__('site.terms.missing_body')">
            <a class="text-link" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
        </x-state-panel>
    @endif
</article>
@endsection
