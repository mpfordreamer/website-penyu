<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ __('site.mail.heading') }} | {{ config('app.name') }}</title></head>
<body style="margin:0;padding:24px;background:#F5F8F4;color:#233A2F;font-family:Arial,sans-serif;line-height:1.6;">
    <main style="max-width:640px;margin:auto;">
        <p style="font-family:Georgia,serif;font-size:24px;">{{ config('app.name') }}</p>
        <h1 style="font-family:Georgia,serif;font-size:28px;">{{ __('site.mail.heading') }}</h1>
        <dl>
            <dt><strong>{{ __('site.mail.reference') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->reference }}</dd>
            @if($inquiry->created_at)<dt><strong>{{ __('site.mail.received') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->created_at->locale(app()->getLocale())->isoFormat('LLL') }}</dd>@endif
            <dt><strong>{{ __('site.mail.locale') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->locale === 'id' ? 'Bahasa Indonesia' : 'English' }}</dd>
            <dt><strong>{{ __('site.fields.name') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->name }}</dd>
            <dt><strong>{{ __('site.fields.email') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->email }}</dd>
            @if($inquiry->phone)<dt><strong>{{ __('site.fields.phone') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->phone }}</dd>@endif
            <dt><strong>{{ __('site.fields.experience_id') }}</strong></dt><dd style="margin:0 0 16px;">{{ $experienceTitle ?: __('site.mail.general') }}</dd>
            @if($inquiry->preferred_date)<dt><strong>{{ __('site.fields.preferred_date') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->preferred_date->locale(app()->getLocale())->isoFormat('LL') }}</dd>@endif
            <dt><strong>{{ __('site.fields.party_size') }}</strong></dt><dd style="margin:0 0 16px;">{{ $inquiry->party_size }}</dd>
            <dt><strong>{{ __('site.fields.group_type') }}</strong></dt><dd style="margin:0 0 16px;">{{ __('site.inquiry.'.($inquiry->group_type === 'group' ? 'group' : 'individual')) }}</dd>
            @if($inquiry->message)<dt><strong>{{ __('site.fields.message') }}</strong></dt><dd style="margin:0 0 16px;white-space:pre-wrap;overflow-wrap:anywhere;">{{ $inquiry->message }}</dd>@endif
        </dl>
        <p>{{ __('site.mail.footer') }}</p>
    </main>
</body>
</html>
