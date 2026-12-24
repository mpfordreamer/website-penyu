@extends('layouts.admin')
@section('title', request()->boolean('trash') ? 'Sampah artikel' : 'Kelola artikel')
@section('content')
<div class="admin-heading">
    <div><h1>{{ request()->boolean('trash') ? 'Sampah artikel' : 'Kelola artikel' }}</h1><p>Konten Inggris dan Indonesia dapat diterbitkan secara terpisah.</p></div>
    <a class="button" href="{{ route('admin.articles.create') }}">Tambah artikel</a>
</div>
@if($articleRequests)
    @include('admin.articles.requests')
@endif
<div class="admin-tools">
    <nav aria-label="Status artikel"><a href="{{ route('admin.articles.index') }}" @unless(request()->boolean('trash')) aria-current="page" @endunless>Artikel aktif</a><a href="{{ route('admin.articles.index', ['trash' => 1]) }}" @if(request()->boolean('trash')) aria-current="page" @endif>Sampah</a></nav>
    <form method="get" class="admin-search">
        @if(request()->boolean('trash'))<input type="hidden" name="trash" value="1">@endif
        <label for="q">Cari judul atau slug<input type="search" id="q" name="q" value="{{ request('q') }}" maxlength="100"></label>
        <button class="button button-secondary" type="submit">Cari artikel</button>
    </form>
</div>
<ul class="admin-articles">
@forelse($articles as $article)
    @php($articleTitle = $article->translations->firstWhere('locale', 'en')?->title ?? $article->translations->first()?->title ?? $article->slug)
    <li class="admin-article">
        <div class="admin-article__heading">
            <div><h2>{{ $articleTitle }}</h2><p class="admin-slug">{{ $article->slug }}</p></div>
            @unless($article->trashed())
                <details class="admin-article-menu" data-article-menu>
                    <summary aria-label="Aksi artikel {{ $articleTitle }}"><span aria-hidden="true">&#8942;</span></summary>
                    <div class="admin-article-menu__links">
                        <a href="{{ route('admin.articles.edit', ['article' => $article, 'locale' => 'en']) }}" lang="en">Edit</a>
                        <a href="{{ route('admin.articles.delete', $article) }}" lang="en">Delete</a>
                    </div>
                </details>
            @endunless
        </div>
        <dl class="admin-article__meta">
            <div><dt>Penulis</dt><dd>{{ $article->writer_name ?: 'Belum diisi' }}</dd></div>
            <div><dt>Perubahan terakhir</dt><dd><time datetime="{{ $article->updated_at->toIso8601String() }}">{{ $article->updated_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA</time></dd></div>
            @foreach(['en' => 'Inggris', 'id' => 'Indonesia'] as $language => $label)
                @php($version = $article->translations->firstWhere('locale', $language))
                <div><dt>{{ $label }}</dt><dd>{{ $version ? ($version->status === 'published' ? 'Terbit' : 'Draf') : 'Belum tersedia' }}</dd></div>
            @endforeach
        </dl>
        @if($article->trashed())
            <div class="admin-actions">
                <form action="{{ route('admin.articles.restore', $article->id) }}" method="post">@csrf<button class="button button-secondary" type="submit">Pulihkan artikel</button></form>
            </div>
        @endif
    </li>
@empty
    <li class="admin-empty">{{ request('q') ? 'Tidak ada artikel yang sesuai pencarian.' : (request()->boolean('trash') ? 'Sampah kosong. Artikel yang dihapus dapat dipulihkan di sini.' : 'Belum ada artikel. Tambahkan artikel pertama untuk mulai menulis.') }}</li>
@endforelse
</ul>
@if($articles->hasPages())<nav class="admin-pagination" aria-label="Halaman daftar artikel">@if($articles->previousPageUrl())<a href="{{ $articles->previousPageUrl() }}">Sebelumnya</a>@endif<span>Halaman {{ $articles->currentPage() }} dari {{ $articles->lastPage() }}</span>@if($articles->nextPageUrl())<a href="{{ $articles->nextPageUrl() }}">Berikutnya</a>@endif</nav>@endif
@endsection

