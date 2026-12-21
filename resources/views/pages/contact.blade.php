@extends('layouts.app')
@section('title', __('bulih.contact.title'))
@section('description', __('bulih.contact.intro'))
@section('body_class', 'contact-page')
@section('content')
<div class="container page-space">
    <header class="hero page-heading" data-enter>
        <h1>{{ __('bulih.contact.title') }}</h1>
        <p class="lead">{{ __('bulih.contact.intro') }}</p>
    </header>
    <div class="bulih-contact-layout">
        <section aria-labelledby="contact-form-title">
            <h2 id="contact-form-title">{{ __('bulih.contact.form_title') }}</h2>
            <p class="lead bulih-section-copy">{{ __('bulih.contact.body') }}</p>
            <form class="bulih-contact-form" data-email-draft data-recipient="{{ config('bulih.contact_email') }}" data-subject="{{ __('bulih.contact.email_subject') }}" aria-describedby="contact-draft-note" hidden>
                <div class="field">
                    <label for="contact-name">{{ __('bulih.contact.name') }}</label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" maxlength="200">
                </div>
                <div class="field">
                    <label for="contact-email">{{ __('bulih.contact.email') }} <span class="field-qualifier">{{ __('site.accessibility.required') }}</span></label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" maxlength="254" required>
                </div>
                <div class="field">
                    <label for="contact-message">{{ __('bulih.contact.message') }}</label>
                    <textarea id="contact-message" name="message" rows="5" maxlength="2000"></textarea>
                </div>
                <button class="button btn btn--primary" type="submit">{{ __('bulih.contact.send') }}</button>
            </form>
            <p id="contact-draft-note" class="bulih-section-copy">{{ __('bulih.contact.draft_note') }}</p>
        </section>
        <div class="contact-aside">
        <dl class="contact-details">
            <div><dt>{{ __('bulih.contact.email_heading') }}</dt><dd><a href="mailto:{{ config('bulih.contact_email') }}">{{ config('bulih.contact_email') }}</a></dd></div>
            <div><dt>{{ __('bulih.contact.phone_heading') }}</dt><dd><a href="tel:{{ config('bulih.contact_phone') }}">{{ config('bulih.contact_phone') }}</a></dd></div>
            <div><dt>{{ __('bulih.contact.address_heading') }}</dt><dd>{{ config('bulih.contact_address') }}</dd></div>
            @if(config('bulih.whatsapp_url'))
            <div><dt>WhatsApp</dt><dd><a data-whatsapp-contact data-analytics-action="whatsapp_clicked" data-analytics-placement="contact" href="{{ config('bulih.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">{{ __('site.contact.whatsapp_chat') }}</a></dd></div>
            @endif
        </dl>
        <x-bulih-photo :index="6" :moment="true" ratio="portrait" />
        </div>
    </div>
</div>
@endsection
