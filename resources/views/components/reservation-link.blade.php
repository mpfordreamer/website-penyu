@props(['compact' => false, 'placement' => 'article'])
@php
    $whatsappUrl = config('bulih.whatsapp_url');
    $label = $whatsappUrl ? __('bulih.reservation.'.($compact ? 'short_cta' : 'cta')) : __('bulih.reservation.contact_cta');
@endphp
<a {{ $attributes->class(['button', 'btn']) }} data-reservation-link data-analytics-action="reservation_clicked" data-analytics-placement="{{ $placement }}" href="{{ $whatsappUrl ?: route('contact') }}" @if($whatsappUrl) target="_blank" rel="noopener noreferrer" @if($compact) aria-label="{{ __('bulih.reservation.cta') }}" @endif @endif>{{ $label }}</a>
