@extends('layouts.app')
@section('title', __('site.catalog.title'))
@section('content')
<div class="container page-space">
    <header class="page-heading">
        <h1>{{ __('site.catalog.title') }}</h1>
        <p class="lead">{{ __('site.catalog.intro') }}</p>
    </header>
    @if($errors->has('q') || $errors->has('category'))
        <section class="error-summary" role="alert" tabindex="-1" data-error-summary aria-labelledby="filter-error-title">
            <h2 id="filter-error-title">{{ __('site.catalog.filters_error_title') }}</h2>
            <ul>
                @foreach(['q', 'category'] as $filterField)
                    @foreach($errors->get($filterField) as $message)<li><a href="#{{ $filterField }}">{{ $message }}</a></li>@endforeach
                @endforeach
            </ul>
        </section>
    @endif
    <form class="catalog-filters" method="GET" action="{{ route('experiences.index') }}" data-navigation-form>
        <div class="field">
            <label for="q">{{ __('site.catalog.search') }}</label>
            <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" @if($errors->has('q')) aria-invalid="true" aria-describedby="q-error" @endif>
            @error('q')<p id="q-error" class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="category">{{ __('site.catalog.category') }}</label>
            <select id="category" name="category" @if($errors->has('category')) aria-invalid="true" aria-describedby="category-error" @endif>
                <option value="">{{ __('site.catalog.all_categories') }}</option>
                @if(($filters['category'] ?? '') !== '' && !in_array($filters['category'], $categories, true))
                    <option value="{{ $filters['category'] }}" selected>{{ __('site.catalog.unpublished_category') }}</option>
                @endif
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')<p id="category-error" class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="filter-actions">
            <button type="submit" class="button">{{ __('site.catalog.apply') }}</button>
            @if(($filters['q'] ?? '') !== '' || ($filters['category'] ?? '') !== '')
                <a class="text-link" href="{{ route('experiences.index') }}">{{ __('site.catalog.clear') }}</a>
            @endif
        </div>
        <p class="form-progress" role="status" data-navigation-status hidden>{{ __('site.catalog.loading') }}</p>
    </form>
    @if($experiences->isNotEmpty())
        <section aria-labelledby="program-results-title">
            <h2 id="program-results-title" class="sr-only">{{ __('site.home.programs_title') }}</h2>
            <div class="experience-grid">
                @foreach($experiences as $experience)<x-experience-card :experience="$experience" />@endforeach
            </div>
        </section>
        @if($experiences->hasPages())
            <nav class="pagination" aria-label="{{ __('site.accessibility.pagination') }}">
                @if($experiences->onFirstPage())
                    <span>{{ __('site.catalog.previous') }}</span>
                @else
                    <a class="button button-secondary" href="{{ route('experiences.index', array_merge($filters, ['page' => $experiences->currentPage() - 1])) }}">{{ __('site.catalog.previous') }}</a>
                @endif
                <p>{{ __('site.catalog.page', ['current' => $experiences->currentPage(), 'last' => $experiences->lastPage()]) }}</p>
                @if($experiences->hasMorePages())
                    <a class="button button-secondary" href="{{ route('experiences.index', array_merge($filters, ['page' => $experiences->currentPage() + 1])) }}">{{ __('site.catalog.next') }}</a>
                @else
                    <span>{{ __('site.catalog.next') }}</span>
                @endif
            </nav>
        @endif
    @elseif(($filters['q'] ?? '') !== '' || ($filters['category'] ?? '') !== '' || $experiences->currentPage() > 1)
        <x-state-panel :title="__('site.catalog.no_results_title')" :body="__('site.catalog.no_results_body')">
            <a class="button button-secondary" href="{{ route('experiences.index') }}">{{ __('site.catalog.clear') }}</a>
        </x-state-panel>
    @else
        <x-state-panel :title="__('site.catalog.empty_title')" :body="__('site.catalog.empty_body')">
            <a class="text-link" href="{{ route('guide') }}">{{ __('site.nav.guide') }}</a>
            <a class="text-link" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
        </x-state-panel>
    @endif
</div>
@endsection
