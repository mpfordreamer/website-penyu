@extends('layouts.app')
@section('title', $experience->localized('title'))
@section('content')
<article class="container page-space">
    <a class="text-link back-link" href="{{ route('experiences.index') }}">{{ __('site.experience.back') }}</a>
    <header class="detail-heading">
        <div>
            @if($experience->category)<p class="category-label">{{ $experience->category }}</p>@endif
            <h1>{{ $experience->localized('title') }}</h1>
            <p class="lead">{{ $experience->localized('summary') }}</p>
        </div>
        @if($experience->image_path)
            <img class="detail-image" src="{{ asset($experience->image_path) }}" alt="{{ $experience->localized('image_alt') }}" width="1200" height="900" fetchpriority="high" loading="eager" decoding="async">
        @endif
    </header>
    <div class="detail-layout">
        <div class="prose">
            @if($experience->localized('description') !== '')
                <section>
                    <h2>{{ __('site.experience.description') }}</h2>
                    <div class="plain-text">{{ $experience->localized('description') }}</div>
                </section>
            @endif
            @if(count($experience->localizedList('outline')))
                <section>
                    <h2>{{ __('site.experience.outline') }}</h2>
                    <ol class="visit-outline">
                        @foreach($experience->localizedList('outline') as $item)<li>{{ $item }}</li>@endforeach
                    </ol>
                </section>
            @endif
            @foreach(['inclusions', 'exclusions'] as $listField)
                @if(count($experience->localizedList($listField)))
                    <section>
                        <h2>{{ __('site.experience.'.$listField) }}</h2>
                        <ul>@foreach($experience->localizedList($listField) as $item)<li>{{ $item }}</li>@endforeach</ul>
                    </section>
                @endif
            @endforeach
            <section>
                <h2>{{ __('site.experience.prepare') }}</h2>
                <p>{{ __('site.home.care_body') }}</p>
                <a class="text-link" href="{{ route('guide') }}">{{ __('site.home.guide_link') }}</a>
            </section>
        </div>
        <aside class="detail-aside">
            @if(count($experience->translatedFacts()))
                <section>
                    <h2>{{ __('site.experience.facts') }}</h2>
                    <dl class="facts">
                        @foreach($experience->translatedFacts() as $fact)<x-fact-row :label="$fact['label']" :value="$fact['value']" />@endforeach
                    </dl>
                </section>
            @endif
            <p>{{ __('site.experience.note') }}</p>
            <a class="button" href="{{ route('inquiries.create', ['experience' => $experience->slug]) }}">{{ __('site.experience.inquiry') }}</a>
        </aside>
    </div>
</article>
@endsection
