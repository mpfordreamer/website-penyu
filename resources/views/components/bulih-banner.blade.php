@props(['reservation' => false])
@php
    $bannerPath = (string) config('penyu.banner_image', '');
    $bannerSize = null;
    if (str_starts_with($bannerPath, 'images/') && ! str_contains($bannerPath, '..') && ! str_contains($bannerPath, ':') && is_file(public_path($bannerPath))) {
        $size = @getimagesize(public_path($bannerPath));
        if ($size && in_array($size['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) $bannerSize = $size;
    }
@endphp
<section {{ $attributes->class(['home-visit-band']) }} aria-labelledby="bulih-banner-title">
    <div class="container home-band-layout">
        <div class="home-band-copy">
            <h2 id="bulih-banner-title">{{ __($reservation ? 'bulih.home.closing.title' : 'bulih.banner.title') }}</h2>
            <p>{{ __($reservation ? 'bulih.home.closing.body' : 'bulih.banner.body') }}</p>
            <div class="actions">
                @if($reservation)
                    <x-reservation-link placement="closing" />
                    <a class="button btn button-outline-light" href="{{ route('donation') }}">{{ __('bulih.nav.donation') }}</a>
                @else
                    <a class="button btn" href="{{ route('donation') }}">{{ __('bulih.banner.link') }}</a>
                @endif
            </div>
            @if($reservation)<p class="reservation-note">{{ __('bulih.home.closing.note') }}</p>@endif
        </div>
        @if($bannerSize)
            <div class="home-band-photo"><img class="home-band-image" src="{{ asset($bannerPath) }}" alt="" width="{{ $bannerSize[0] }}" height="{{ $bannerSize[1] }}" loading="lazy" decoding="async"></div>
        @endif
    </div>
</section>
