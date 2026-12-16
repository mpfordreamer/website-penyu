@extends('layouts.app')
@section('title', __('site.receipt.title'))
@section('content')
<div class="container page-space receipt-page">
    <header class="page-heading">
        <h1>{{ __('site.receipt.title') }}</h1>
        <p class="lead">{{ __('site.receipt.body') }}</p>
    </header>
    @if($inquiry->created_at)
        <dl class="facts receipt-facts">
            <div class="fact-row">
                <dt>{{ __('site.receipt.created') }}</dt>
                <dd><time datetime="{{ $inquiry->created_at->toIso8601String() }}">{{ $inquiry->created_at->locale(app()->getLocale())->isoFormat('LLL') }}</time></dd>
            </div>
        </dl>
    @endif
    <section class="receipt-next">
        <h2>{{ __('site.receipt.next_title') }}</h2>
        <p>{{ __('site.receipt.next_body') }}</p>
        <div class="actions">
            <a class="button" href="{{ route('guide') }}">{{ __('site.nav.guide') }}</a>
            <a class="text-link" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
            <a class="text-link" href="{{ route('home') }}">{{ __('site.receipt.home') }}</a>
        </div>
    </section>
</div>
@endsection
