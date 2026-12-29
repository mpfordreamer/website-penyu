@extends('layouts.admin')
@section('title', 'Pratinjau artikel')
@section('content')
<p class="admin-feedback">Pratinjau privat dari konten tersimpan. Status {{ $content['locale'] === 'en' ? 'Inggris' : 'Indonesia' }} tidak berubah.</p>
<article class="admin-preview prose" lang="{{ $content['locale'] }}">
    <p>{{ $content['topic'] }}</p><h1>{{ $content['title'] }}</h1><p>{{ $content['writer_name'] }}</p><p class="lead">{{ $content['summary'] }}</p>
    @if($content['photo'])<figure class="photo-frame" data-image-frame><x-article-image :photo="$content['photo']" :eager="true" /></figure><x-photo-credit :credit="$content['photo']['credit']" />@endif
    @foreach($content['sections'] as $section)<section><h2>{{ $section['heading'] }}</h2>@foreach($section['paragraphs'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach</section>@endforeach
    @if($content['sources'])<section><h2>{{ __('articles.sources_title') }}</h2><ul>@foreach($content['sources'] as $source)<li><a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer">{{ $source['name'] }}</a></li>@endforeach</ul></section>@endif
</article>
@endsection

