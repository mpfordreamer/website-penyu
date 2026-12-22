@props(['index' => 0, 'photo' => null, 'moment' => false, 'eager' => false, 'ratio' => 'standard'])
@php
    if ($photo !== null) {
        $photoUrl = $photo['url'];
        $photoAlt = $photo['alt'];
        $photoWidth = $photo['width'];
        $photoHeight = $photo['height'];
    } else {
        $rawPhoto = config('bulih.gallery')[$index];
        $photoUrl = str_starts_with($rawPhoto, 'http') ? $rawPhoto : asset($rawPhoto);
        $photoAlt = config('bulih.gallery_alt.'.app()->getLocale())[$index];
        [$photoWidth, $photoHeight] = config('bulih.gallery_sizes')[$index];
    }
@endphp
<figure {{ $attributes->class(['photo-frame', 'photo-frame--'.$ratio]) }} @if($photo === null) data-photo-index="{{ $index }}" @endif>
    <a class="m-zoom" href="{{ $photoUrl }}" aria-label="{{ $photoAlt }}" data-image-frame @if($moment) data-moment="picture-develops" data-moment-opts='{"look":"film"}' @endif>
        <img src="{{ $photoUrl }}" alt="{{ $photoAlt }}" width="{{ $photoWidth }}" height="{{ $photoHeight }}" loading="{{ $eager ? 'eager' : 'lazy' }}" @if($eager) fetchpriority="high" @endif decoding="async" data-bulih-image>
        <span class="image-fallback" data-image-fallback hidden>{{ __('bulih.gallery.unavailable') }}</span>
    </a>
</figure>
