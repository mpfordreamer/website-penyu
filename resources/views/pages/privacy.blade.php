@extends('layouts.app')
@section('title', __('site.privacy.title'))
@section('content')
<article class="container page-space legal-page">
    <header class="page-heading"><h1>{{ __('site.privacy.title') }}</h1></header>
    @if(!empty($policyText))
        <div class="prose plain-text">{{ $policyText }}</div>
    @elseif(!config('penyu.privacy_approved'))
        <x-state-panel :title="__('site.privacy.pending_title')" :body="__('site.privacy.pending_body')">
            <a class="text-link" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
        </x-state-panel>
    @else
        <div class="prose">
            @if(config('penyu.privacy_version'))<p>{{ __('site.privacy.version', ['version' => config('penyu.privacy_version')]) }}</p>@endif
            <section><h2>{{ __('site.privacy.purpose_title') }}</h2><p>{{ __('site.privacy.purpose_body') }}</p><p>{{ __('site.privacy.sensitive') }}</p></section>
            <section>
                <h2>{{ __('site.privacy.records_title') }}</h2>
                <p>{{ __('site.privacy.records_body') }}</p>
                @if(is_int(config('penyu.retention_days')) && config('penyu.retention_days') > 0)
                    <p>{{ __('site.privacy.retention', ['days' => config('penyu.retention_days')]) }}</p>
                @endif
                <p>{{ __('site.privacy.questions') }}</p>
                <a class="text-link" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
            </section>
        </div>
        <x-state-panel :title="__('site.privacy.missing_title')" :body="__('site.privacy.missing_body')" />
    @endif
</article>
@endsection
