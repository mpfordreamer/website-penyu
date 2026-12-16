@props(['title', 'body'])
<section {{ $attributes->class(['state-panel']) }}>
    <h2>{{ $title }}</h2>
    <p>{{ $body }}</p>
    @if($slot->isNotEmpty())<div class="actions">{{ $slot }}</div>@endif
</section>
