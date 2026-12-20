@extends('layouts.app')
@section('title', __('bulih.nav.gallery'))
@section('description', __('bulih.gallery.intro'))
@section('content')
<div class="container page-space">
    <header class="hero page-heading" data-enter><h1>{{ __('bulih.gallery.title') }}</h1><p class="lead">{{ __('bulih.gallery.intro') }}</p></header>
    <x-bulih-gallery :eager-first="true" />
</div>
@endsection
