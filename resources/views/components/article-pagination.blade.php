@props(['paginator'])
@if($paginator->hasPages())
    <nav class="article-pagination" aria-label="{{ __('articles.pagination') }}">
        @if(! $paginator->onFirstPage())
            <a class="button button-secondary" rel="prev" href="{{ $paginator->previousPageUrl() }}">{{ __('articles.previous') }}</a>
        @endif
        <span aria-current="page">{{ __('articles.page', ['page' => $paginator->currentPage()]) }}</span>
        @if($paginator->hasMorePages())
            <a class="button button-secondary" rel="next" href="{{ $paginator->nextPageUrl() }}">{{ __('articles.next') }}</a>
        @endif
    </nav>
@endif
