@props(['index' => 0, 'moment' => false, 'eager' => false, 'ratio' => 'standard'])
@php
    $rawPhoto = config('bulih.gallery')[$index];
    $photoUrl = str_starts_with($rawPhoto, 'http') ? $rawPhoto : asset($rawPhoto);
    $photoAlt = config('bulih.gallery_alt.'.app()->getLocale())[$index];
    [$photoWidth, $photoHeight] = config('bulih.gallery_sizes')[$index];
@endphp
<figure {{ $attributes->class(['photo-frame', 'photo-frame--'.$ratio]) }} data-photo-index="{{ $index }}">
    <a class="m-zoom" href="{{ $photoUrl }}" aria-label="{{ $photoAlt }}" data-image-frame @if($moment) data-moment="picture-develops" data-moment-opts='{"look":"film"}' @endif>
        <img src="{{ $photoUrl }}" alt="{{ $photoAlt }}" width="{{ $photoWidth }}" height="{{ $photoHeight }}" loading="{{ $eager ? 'eager' : 'lazy' }}" @if($eager) fetchpriority="high" @endif decoding="async" data-bulih-image>
        <span class="image-fallback" data-image-fallback hidden>{{ __('bulih.gallery.unavailable') }}</span>
    </a>
</figure>
