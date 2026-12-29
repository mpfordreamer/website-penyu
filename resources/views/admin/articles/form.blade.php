@extends('layouts.admin')
@section('title', $article->exists ? 'Edit artikel' : 'Tambah artikel')
@section('content')
<div class="admin-heading">
    <div><h1>{{ $article->exists ? 'Edit artikel' : 'Tambah artikel' }}</h1><p>Versi {{ $locale === 'en' ? 'Inggris' : 'Indonesia' }} · {{ $translation?->status === 'published' ? 'Terbit' : 'Draf' }}</p></div>
    <a href="{{ route('admin.articles.index') }}">Kembali ke artikel</a>
</div>
<nav class="admin-language" aria-label="Bahasa artikel">@foreach(['en' => 'Inggris', 'id' => 'Indonesia'] as $language => $label)<a href="{{ $article->exists ? route('admin.articles.edit', ['article' => $article, 'locale' => $language]) : route('admin.articles.create', ['locale' => $language]) }}" @if($locale === $language) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
<form class="admin-form admin-editor" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="post" enctype="multipart/form-data" data-admin-form>
    @csrf @if($article->exists) @method('PUT') @endif
    <input type="hidden" name="locale" value="{{ $locale }}">
    <input type="hidden" name="fingerprint" value="{{ old('fingerprint', $fingerprint) }}">
    <div class="admin-editor__content">
        <fieldset><legend>Konten {{ $locale === 'en' ? 'Inggris' : 'Indonesia' }}</legend>
            @foreach(['topic' => 'Topik', 'title' => 'Judul artikel', 'summary' => 'Ringkasan', 'meta_title' => 'Judul SEO', 'meta_description' => 'Deskripsi SEO'] as $field => $label)
                <label for="{{ $field }}">{{ $label }}
                    @if(in_array($field, ['summary', 'meta_description']))<textarea id="{{ $field }}" name="{{ $field }}" rows="3" required>{{ old($field, $translation?->{$field}) }}</textarea>@else<input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $translation?->{$field}) }}" required maxlength="{{ $field === 'topic' ? 100 : 255 }}">@endif
                </label>
            @endforeach
        </fieldset>
        <fieldset><legend>Isi artikel</legend><p>Pisahkan paragraf dengan satu baris kosong.</p>
            @php($sections = old('sections', array_map(fn($section) => ['heading' => $section['heading'], 'text' => implode("\n\n", $section['paragraphs'])], $translation?->sections ?? [['heading' => '', 'paragraphs' => ['']]])))
            <div data-sections>
            @foreach($sections as $index => $section)
                <div class="admin-section" data-section>
                    <label for="section-heading-{{ $index }}">Judul bagian<input id="section-heading-{{ $index }}" name="sections[{{ $index }}][heading]" value="{{ $section['heading'] }}" required maxlength="255" data-section-heading></label>
                    <label for="section-text-{{ $index }}">Paragraf<textarea id="section-text-{{ $index }}" name="sections[{{ $index }}][text]" rows="7" required data-section-text>{{ $section['text'] }}</textarea></label>
                    <button class="admin-link" type="button" data-remove-section>Hapus bagian</button>
                </div>
            @endforeach
            </div>
            <button class="button button-secondary" type="button" data-add-section>Tambah bagian</button>
        </fieldset>
        <label for="sources_text">Referensi<textarea id="sources_text" name="sources_text" rows="4" aria-describedby="source-help">{{ old('sources_text', implode("\n", array_map(fn($source) => $source['name'].' | '.$source['url'], $translation?->sources ?? []))) }}</textarea></label>
        <p id="source-help" class="admin-help">Satu referensi per baris. Tulis nama sumber, tanda |, lalu URL lengkap.</p>
    </div>
    <aside class="admin-editor__metadata">
        <fieldset><legend>Metadata bersama</legend><p>Slug, penulis, dan foto digunakan oleh kedua bahasa.</p>
            <label for="slug">Slug URL<input id="slug" name="slug" value="{{ old('slug', $article->slug) }}" required maxlength="255" @if($article->exists) readonly @endif></label>
            <label for="writer_name">Nama penulis<input id="writer_name" name="writer_name" value="{{ old('writer_name', $article->writer_name) }}" required maxlength="255"></label>
            <label for="writer_type">Tipe penulis<select id="writer_type" name="writer_type"><option value="Organization" @selected(old('writer_type', $article->writer_type) === 'Organization')>Organisasi</option><option value="Person" @selected(old('writer_type', $article->writer_type) === 'Person')>Individu</option></select></label>
            <label for="image_index">Foto galeri<select id="image_index" name="image_index"><option value="">Tanpa foto galeri</option>@foreach(config('bulih.gallery') as $index => $path)<option value="{{ $index }}" @selected((string) old('image_index', $article->image_index) !== '' && (string) old('image_index', $article->image_index) === (string) $index)>Foto {{ $index + 1 }}</option>@endforeach</select></label>
            <label for="photo">Upload foto baru<input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-help"></label>
            <p id="photo-help" class="admin-help">JPEG, PNG, atau WebP. Maksimal 5 MB dan 20 megapiksel. Upload diprioritaskan dari foto galeri.</p>
            <x-photo-credit :credit="$article->image_credit" locale="id" />
            @if($article->image_path)<label class="admin-check"><input type="checkbox" name="remove_photo" value="1">Hapus foto upload saat disimpan</label>@endif
            @foreach(['en' => 'Inggris', 'id' => 'Indonesia'] as $language => $label)<label for="image_alt_{{ $language }}">Alt foto {{ $label }}<input id="image_alt_{{ $language }}" name="image_alt_{{ $language }}" value="{{ old('image_alt_'.$language, $article->{'image_alt_'.$language}) }}" maxlength="500"></label>@endforeach
        </fieldset>
        @if($article->exists && $translation)<a href="{{ route('admin.articles.preview', ['article' => $article, 'locale' => $locale]) }}" target="_blank" rel="noopener noreferrer">Pratinjau konten tersimpan</a>@endif
        <div class="admin-publish">
            <p>Perubahan pada versi terbit langsung tampil di website. Perubahan metadata bersama juga dapat memengaruhi bahasa lainnya.</p>
            <label class="admin-check"><input type="checkbox" name="confirm_public" value="1">Saya sudah meninjau konten dan perubahan publik ini</label>
            <div class="admin-actions">
                <button class="button" type="submit" name="intent" value="save">{{ $translation?->status === 'published' ? 'Perbarui artikel terbit' : 'Simpan draf' }}</button>
                @if($translation?->status !== 'published')<button class="button button-secondary" type="submit" name="intent" value="publish">Terbitkan versi {{ $locale === 'en' ? 'Inggris' : 'Indonesia' }}</button>@endif
            </div>
            <p role="status" data-save-status hidden>Menyimpan artikel…</p>
        </div>
    </aside>
</form>
@endsection

