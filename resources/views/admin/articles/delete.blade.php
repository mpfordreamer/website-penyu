@extends('layouts.admin')
@section('title', 'Pindahkan artikel ke Sampah')
@section('content')
<div class="admin-preview"><h1>Pindahkan artikel ke Sampah</h1><p>{{ $article->slug }}</p><p>Kedua bahasa akan hilang dari website dan sitemap. Artikel serta fotonya tetap dapat dipulihkan.</p>
<form action="{{ route('admin.articles.destroy', $article) }}" method="post" class="admin-actions">@csrf @method('DELETE')<input type="hidden" name="fingerprint" value="{{ $fingerprint }}"><button class="button" type="submit">Pindahkan ke Sampah</button><a href="{{ route('admin.articles.index') }}">Batalkan penghapusan</a></form></div>
@endsection

