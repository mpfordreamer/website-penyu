@props(['credit', 'locale' => null])
@if(($credit['source'] ?? '') === 'stock')
<p class="photo-credit">{{ __('articles.photo_by', [], $locale) }}
    @if($credit['url'])<a class="photo-credit__link" href="{{ $credit['url'] }}" target="_blank" rel="noopener noreferrer">{{ $credit['creator'] ?: parse_url($credit['url'], PHP_URL_HOST) }}</a>@else{{ $credit['creator'] }}@endif,
    @if($credit['license_url'])<a class="photo-credit__link" href="{{ $credit['license_url'] }}" target="_blank" rel="noopener noreferrer">{{ $credit['license'] }}</a>@else{{ $credit['license'] }}@endif,
    {{ __('articles.photo_changed', [], $locale) }}</p>
@endif
