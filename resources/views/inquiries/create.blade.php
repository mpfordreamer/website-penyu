@extends('layouts.app')
@section('title', __('site.inquiry.title'))
@section('content')
<div class="container page-space">
    <header class="page-heading">
        <h1>{{ __('site.inquiry.title') }}</h1>
        <p class="lead">{{ __('site.inquiry.intro') }}</p>
    </header>
    @if(!$acceptingInquiries)
        @if($errors->any())
            <section class="error-summary" role="alert" tabindex="-1" data-error-summary aria-labelledby="unavailable-error-title">
                <h2 id="unavailable-error-title">{{ __('site.inquiry.error_title') }}</h2>
                <ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
            </section>
        @endif
        <x-state-panel :title="__('site.inquiry.unavailable_title')" :body="__('site.inquiry.unavailable_body')">
            <a class="text-link" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
            <a class="text-link" href="{{ route('guide') }}">{{ __('site.nav.guide') }}</a>
            @if(config('penyu.contact_email'))<a class="button button-secondary" href="mailto:{{ config('penyu.contact_email') }}">{{ __('site.contact.email') }}: {{ config('penyu.contact_email') }}</a>@endif
            @if(config('penyu.contact_phone'))<a class="button button-secondary" href="tel:{{ preg_replace('/[^+0-9]/', '', config('penyu.contact_phone')) }}">{{ __('site.contact.phone') }}: {{ config('penyu.contact_phone') }}</a>@endif
        </x-state-panel>
    @else
        @php
            $visibleFields = ['name', 'email', 'phone', 'experience_id', 'preferred_date', 'party_size', 'group_type', 'message', 'privacy_ack'];
            $selectedExperience = is_scalar(old('experience_id')) ? old('experience_id') : null;
            if ($selectedExperience === null && is_string(request()->query('experience'))) {
                $selectedExperience = $experiences->firstWhere('slug', request()->query('experience'))?->id;
            }
        @endphp
        @if($errors->any())
            <section class="error-summary" role="alert" tabindex="-1" data-error-summary aria-labelledby="error-summary-title">
                <h2 id="error-summary-title">{{ __('site.inquiry.error_title') }}</h2>
                <p>{{ __('site.inquiry.error_body') }}</p>
                <ul>
                    @foreach($errors->getMessages() as $fieldName => $messages)
                        @foreach($messages as $message)
                            <li>@if(in_array($fieldName, $visibleFields, true))<a href="#{{ $fieldName }}">{{ $message }}</a>@else{{ $message }}@endif</li>
                        @endforeach
                    @endforeach
                </ul>
            </section>
        @endif
        <div class="inquiry-layout">
            <form class="inquiry-form" action="{{ route('inquiries.store') }}" method="POST" data-inquiry-form data-unsent="{{ $errors->any() || session()->hasOldInput() || $selectedExperience !== null ? 'true' : 'false' }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
                <p class="form-note">{{ __('site.inquiry.required_note') }}</p>
                <fieldset>
                    <legend>{{ __('site.inquiry.contact_legend') }}</legend>
                    @foreach(['name' => ['text', 'name', 120], 'email' => ['email', 'email', 254], 'phone' => ['tel', 'tel', 32]] as $fieldName => $settings)
                        <div class="field">
                            <label for="{{ $fieldName }}">{{ __('site.fields.'.$fieldName) }} <span class="field-qualifier">{{ $fieldName === 'phone' ? __('site.accessibility.optional') : __('site.accessibility.required') }}</span></label>
                            <input id="{{ $fieldName }}" name="{{ $fieldName }}" type="{{ $settings[0] }}" autocomplete="{{ $settings[1] }}" maxlength="{{ $settings[2] }}" value="{{ is_string(old($fieldName)) ? old($fieldName) : '' }}" @required($fieldName !== 'phone') @if($errors->has($fieldName)) aria-invalid="true" aria-describedby="{{ $fieldName }}-error" @endif>
                            @error($fieldName)<p id="{{ $fieldName }}-error" class="field-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </fieldset>
                <fieldset>
                    <legend>{{ __('site.inquiry.visit_legend') }}</legend>
                    <div class="field">
                        <label for="experience_id">{{ __('site.fields.experience_id') }} <span class="field-qualifier">{{ __('site.accessibility.optional') }}</span></label>
                        <select id="experience_id" name="experience_id" @if($errors->has('experience_id')) aria-invalid="true" aria-describedby="experience_id-error" @endif>
                            <option value="">{{ __('site.inquiry.general') }}</option>
                            @foreach($experiences as $experience)
                                <option value="{{ $experience->id }}" @selected((string) $selectedExperience === (string) $experience->id)>{{ $experience->localized('title') }}</option>
                            @endforeach
                        </select>
                        @error('experience_id')<p id="experience_id-error" class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label for="preferred_date">{{ __('site.fields.preferred_date') }} <span class="field-qualifier">{{ __('site.accessibility.optional') }}</span></label>
                        <input id="preferred_date" name="preferred_date" type="date" min="{{ now()->toDateString() }}" value="{{ is_string(old('preferred_date')) ? old('preferred_date') : '' }}" aria-describedby="preferred_date-hint{{ $errors->has('preferred_date') ? ' preferred_date-error' : '' }}" @if($errors->has('preferred_date')) aria-invalid="true" @endif>
                        <p id="preferred_date-hint" class="field-hint">{{ __('site.inquiry.date_hint') }}</p>
                        @error('preferred_date')<p id="preferred_date-error" class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="party_size">{{ __('site.fields.party_size') }} <span class="field-qualifier">{{ __('site.accessibility.required') }}</span></label>
                            <input id="party_size" name="party_size" type="number" inputmode="numeric" min="1" step="1" required value="{{ is_scalar(old('party_size')) ? old('party_size') : '' }}" aria-describedby="party_size-hint{{ $errors->has('party_size') ? ' party_size-error' : '' }}" @if($errors->has('party_size')) aria-invalid="true" @endif>
                            <p id="party_size-hint" class="field-hint">{{ __('site.inquiry.size_hint') }}</p>
                            @error('party_size')<p id="party_size-error" class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="group_type">{{ __('site.fields.group_type') }} <span class="field-qualifier">{{ __('site.accessibility.required') }}</span></label>
                            <select id="group_type" name="group_type" required @if($errors->has('group_type')) aria-invalid="true" aria-describedby="group_type-error" @endif>
                                <option value="individual" @selected(old('group_type', 'individual') === 'individual')>{{ __('site.inquiry.individual') }}</option>
                                <option value="group" @selected(old('group_type') === 'group')>{{ __('site.inquiry.group') }}</option>
                            </select>
                            @error('group_type')<p id="group_type-error" class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="field">
                        <label for="message">{{ __('site.fields.message') }} <span class="field-qualifier">{{ __('site.accessibility.optional') }}</span></label>
                        <textarea id="message" name="message" rows="6" maxlength="2000" aria-describedby="message-hint{{ $errors->has('message') ? ' message-error' : '' }}" @if($errors->has('message')) aria-invalid="true" @endif>{{ is_string(old('message')) ? old('message') : '' }}</textarea>
                        <p id="message-hint" class="field-hint">{{ __('site.inquiry.message_hint') }}</p>
                        @error('message')<p id="message-error" class="field-error">{{ $message }}</p>@enderror
                    </div>
                </fieldset>
                <div class="privacy-ack">
                    <label for="privacy_ack" class="checkbox-label">
                        <input id="privacy_ack" name="privacy_ack" type="checkbox" value="1" required @checked(in_array(old('privacy_ack'), ['1', 1, 'yes', 'on', 'true', true], true)) @if($errors->has('privacy_ack')) aria-invalid="true" aria-describedby="privacy_ack-error" @endif>
                        <span>{{ __('site.inquiry.privacy_label') }} <span class="field-qualifier">{{ __('site.accessibility.required') }}</span></span>
                    </label>
                    <a class="text-link" href="{{ route('privacy') }}">{{ __('site.inquiry.privacy_link') }}</a>
                    @error('privacy_ack')<p id="privacy_ack-error" class="field-error">{{ $message }}</p>@enderror
                </div>
                <p class="form-note">{{ __('site.inquiry.privacy_note') }}</p>
                <button type="submit" class="button" data-submit-button>{{ __('site.inquiry.submit') }}</button>
                <p class="form-progress" role="status" data-submit-status hidden>{{ __('site.inquiry.submitting') }}</p>
            </form>
            <aside class="inquiry-aside">
                <h2>{{ __('site.inquiry.guide_note') }}</h2>
                <p>{{ __('site.inquiry.guide_body') }}</p>
                <a class="text-link" href="{{ route('guide') }}">{{ __('site.nav.guide') }}</a>
                <p>{{ __('site.privacy.sensitive') }}</p>
            </aside>
        </div>
    @endif
</div>
@endsection
