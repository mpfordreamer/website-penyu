@props(['compact' => false])
@php
    $whatsappUrl = config('bulih.whatsapp_url');
    $label = $whatsappUrl ? __('bulih.reservation.'.($compact ? 'short_cta' : 'cta')) : __('bulih.reservation.contact_cta');
@endphp
<a {{ $attributes->class(['button', 'btn']) }} data-reservation-link href="{{ $whatsappUrl ?: route('contact') }}" @if($whatsappUrl) target="_blank" rel="noopener noreferrer" @if($compact) aria-label="{{ __('bulih.reservation.cta') }}" @endif @endif>{{ $label }}</a>
