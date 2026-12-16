@props(['experience'])
@php
    $imagePath = (string) $experience->image_path;
    $hasImage = str_starts_with($imagePath, 'images/')
        && ! str_contains($imagePath, '..') && ! str_contains($imagePath, ':')
        && is_file(public_path($imagePath));
@endphp
    <article class="experience-card">
        @if($hasImage)
            <img src="{{ asset($imagePath) }}" alt="{{ $experience->localized('image_alt') }}" width="800" height="600" loading="lazy" decoding="async">
        @endif
        <div class="experience-card-body">
            @if($experience->category)<p class="category-label">{{ $experience->category }}</p>@endif
            <h3><a href="{{ route('experiences.show', ['experience' => $experience->slug]) }}">{{ $experience->localized('title') }}</a></h3>
            <p>{{ $experience->localized('summary') }}</p>
            @if(count($experience->translatedFacts()))
                <dl class="facts facts-compact">
                    @foreach(array_slice($experience->translatedFacts(), 0, 3) as $fact)
                        <x-fact-row :label="$fact['label']" :value="$fact['value']" />
                    @endforeach
                </dl>
            @endif
            <a class="text-link" href="{{ route('experiences.show', ['experience' => $experience->slug]) }}" aria-label="{{ __('site.catalog.details') }}: {{ $experience->localized('title') }}">{{ __('site.catalog.details') }}</a>
        </div>
    </article>
