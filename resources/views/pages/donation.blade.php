@extends('layouts.app')
@section('title', __('bulih.nav.donation'))
@section('description', __('bulih.donation.intro'))
@section('content')
<div class="container page-space">
    <header class="hero page-opening" data-enter>
        <div>
            <h1>{{ __('bulih.donation.title') }}</h1>
            <p class="lead">{{ __('bulih.donation.intro') }}</p>
            <a class="button btn btn--primary bulih-section-link" href="#donate">{{ __('bulih.donation.jump') }}</a>
        </div>
        <x-bulih-photo :index="0" :moment="true" :eager="true" ratio="landscape" />
    </header>
    <section class="bulih-editorial" aria-labelledby="donation-ocean-title">
        <h2 id="donation-ocean-title">{{ __('bulih.donation.ocean_title') }}</h2>
        <p class="lead">{{ __('bulih.donation.body') }}</p>
    </section>
    <div class="initiative-feature bulih-benefits">
        <x-bulih-photo :index="5" />
        <div class="bulih-initiative-grid">
            @foreach(__('bulih.donation.benefits') as $benefit)
                <section class="bulih-initiative"><h3>{{ $benefit['title'] }}</h3><p>{{ $benefit['body'] }}</p></section>
            @endforeach
        </div>
    </div>
    <section id="donate" class="bulih-donation-details" aria-labelledby="donation-details-title">
        <h2 id="donation-details-title">{{ __('bulih.donation.details_title') }}</h2>
        <p class="lead bulih-section-copy">{{ __('bulih.donation.body') }}</p>
        <ul class="bulih-amounts">@foreach(__('bulih.donation.amounts') as $amount)<li>{{ $amount }}</li>@endforeach</ul>
        <a class="button btn btn--primary" data-donation-contact href="mailto:{{ config('bulih.contact_email') }}?subject={{ rawurlencode(__('bulih.donation.email_subject')) }}">{{ __('bulih.donation.contact') }}</a>
        <p class="bulih-section-copy">{{ __('bulih.donation.contact_note') }}</p>
    </section>
    <section aria-labelledby="donation-testimonials-title">
        <div class="section-heading"><p class="section-label">{{ __('bulih.donation.testimonials_label') }}</p><h2 id="donation-testimonials-title">{{ __('bulih.donation.testimonials_title') }}</h2></div>
        <div class="bulih-editorial">
            <h3>{{ __('bulih.donation.impact_title') }}</h3>
            <div class="prose">@foreach(__('bulih.donation.impact') as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
        </div>
        <div class="bulih-testimonials">
            @foreach(__('bulih.donation.testimonials') as $testimonial)
                <figure><blockquote><p>{{ $testimonial['quote'] }}</p></blockquote><figcaption>{{ $testimonial['name'] }}<span>{{ $testimonial['role'] }}</span></figcaption></figure>
            @endforeach
        </div>
    </section>
</div>
@endsection
