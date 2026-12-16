@extends('layouts.app')
@section('title', __('bulih.nav.gallery'))
@section('description', __('bulih.gallery.intro'))
@section('content')
<div class="container page-space">
    <header class="hero page-heading" data-enter><h1>{{ __('bulih.gallery.title') }}</h1><p class="lead">{{ __('bulih.gallery.intro') }}</p></header>
    <div class="bulih-gallery">
        @foreach([14, 0, 13, 1, 2, 4, 6, 7, 8, 11, 3, 5, 10, 9, 12] as $index)
            <x-bulih-photo :index="$index" :eager="$loop->first" :moment="$loop->first" :ratio="in_array($index, [14, 4, 6, 7, 8, 11], true) ? 'portrait' : 'landscape'" />
        @endforeach
    </div>
</div>
@endsection
