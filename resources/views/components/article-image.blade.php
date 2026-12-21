@props(['photo', 'eager' => false])
<img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" loading="{{ $eager ? 'eager' : 'lazy' }}" @if($eager) fetchpriority="high" @endif decoding="async" data-bulih-image>
<span class="image-fallback" data-image-fallback hidden>{{ __('bulih.gallery.unavailable') }}</span>
