<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ArticleEditor
{
    public function fingerprint(Article $article): string
    {
        return hash('sha256', json_encode([$article->getAttributes(), $article->translations()->orderBy('locale')->get()->map->getAttributes()->all()], JSON_THROW_ON_ERROR));
    }

    public function save(Request $request, ?Article $existing): Article
    {
        $data = $request->validate([
            'locale' => ['required', Rule::in(['en', 'id'])],
            'slug' => ['required', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', 'max:255'],
            'fingerprint' => [$existing ? 'required' : 'nullable', 'string'],
            'writer_name' => 'required|string|max:255', 'writer_type' => ['required', Rule::in(['Person', 'Organization'])],
            'image_index' => ['nullable', 'integer', Rule::in(array_keys(config('bulih.gallery', [])))],
            'image_alt_en' => 'nullable|string|max:500', 'image_alt_id' => 'nullable|string|max:500',
            'photo' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:max_width=6000,max_height=6000',
            'remove_photo' => 'nullable|boolean', 'topic' => 'required|string|max:100', 'title' => 'required|string|max:255',
            'summary' => 'required|string|max:10000', 'meta_title' => 'required|string|max:255', 'meta_description' => 'required|string|max:2000',
            'sections' => 'required|array|min:1|max:40', 'sections.*.heading' => 'required|string|max:255',
            'sections.*.text' => 'required|string|max:20000', 'sources_text' => 'nullable|string|max:10000',
            'intent' => ['required', Rule::in(['save', 'publish'])], 'confirm_public' => 'sometimes|accepted',
        ]);
        $sections = array_values(array_map(fn ($section) => ['heading' => $section['heading'], 'paragraphs' => preg_split('/\R\s*\R/u', trim($section['text']))], $data['sections']));
        $sources = [];
        foreach (preg_split('/\R/u', trim($data['sources_text'] ?? '')) as $line) {
            if (trim($line) === '') {
                continue;
            }
            [$name, $url] = array_pad(explode('|', $line, 2), 2, '');
            $sources[] = ['name' => trim($name), 'url' => trim($url)];
        }
        $record = ArticleTranslation::validateRecord([
            'slug' => $data['slug'], 'locale' => $data['locale'], 'writer_name' => $data['writer_name'], 'writer_type' => $data['writer_type'],
            ...array_intersect_key($data, array_flip(['topic', 'title', 'summary', 'meta_title', 'meta_description'])), 'sections' => $sections, 'sources' => $sources,
        ], publishing: $data['intent'] === 'publish');
        $upload = $request->hasFile('photo') ? app(ArticlePhoto::class)->store($request->file('photo')) : [];
        $oldPath = null;
        try {
            $article = DB::transaction(function () use ($data, $record, $upload, $existing, &$oldPath): Article {
                $article = $existing ? Article::whereKey($existing->id)->lockForUpdate()->firstOrFail() : new Article;
                if ($existing && ($article->slug !== $data['slug'] || ! hash_equals($this->fingerprint($article), $data['fingerprint']))) {
                    throw ValidationException::withMessages(['fingerprint' => 'Artikel berubah setelah formulir dibuka. Muat ulang sebelum menyimpan.']);
                }
                if (! $existing && Article::withTrashed()->where('slug', $data['slug'])->exists()) {
                    throw ValidationException::withMessages(['slug' => 'Slug sudah digunakan, termasuk artikel dalam Sampah.']);
                }
                $article->fill(array_intersect_key($data, array_flip(['slug', 'writer_name', 'writer_type', 'image_index', 'image_alt_en', 'image_alt_id'])));
                if (($data['remove_photo'] ?? false) && ! $upload) {
                    $article->fill(array_fill_keys(['image_path', 'image_mime', 'image_width', 'image_height', 'image_credit'], null));
                }
                // The credit belongs to the photo that the writing engine sent, not to a new upload.
                $article->fill($upload ? [...$upload, 'image_credit' => null] : []);
                $translation = $article->exists ? $article->translations()->where('locale', $data['locale'])->lockForUpdate()->first() : null;
                $translation ??= new ArticleTranslation(['locale' => $data['locale'], 'status' => 'draft']);
                $translation->fill(array_intersect_key($record, array_flip(ArticleTranslation::CONTENT_FIELDS)));
                $sharedChanged = $article->isDirty();
                $contentChanged = $translation->isDirty(ArticleTranslation::CONTENT_FIELDS);
                $wasPublished = $translation->status === 'published';
                $otherPublished = $article->exists && $article->translations()->where('status', 'published')->exists();
                if (($wasPublished && ($contentChanged || $sharedChanged)) || ($sharedChanged && $otherPublished) || $data['intent'] === 'publish') {
                    if (empty($data['confirm_public'])) {
                        throw ValidationException::withMessages(['confirm_public' => 'Konfirmasikan tinjauan sebelum mengubah konten publik.']);
                    }
                }
                $requiredLocales = $article->exists ? $article->translations()->where('status', 'published')->pluck('locale')->all() : [];
                if ($data['intent'] === 'publish') {
                    $requiredLocales[] = $data['locale'];
                }
                foreach (array_unique($requiredLocales) as $locale) {
                    $article->validatePhotoForPublication($locale);
                }
                $oldPath = $article->getOriginal('image_path');
                if ($sharedChanged) {
                    $article->save();
                }
                if ($sharedChanged && $article->exists) {
                    $article->translations()->update(['content_updated_at' => now()]);
                    $article->translations()->where('status', 'published')->update(['reviewed_at' => now()]);
                }
                if ($contentChanged || $sharedChanged) {
                    $translation->content_updated_at = now();
                }
                if ($wasPublished && ($contentChanged || $sharedChanged)) {
                    $translation->reviewed_at = now();
                }
                if ($data['intent'] === 'publish' && ! $wasPublished) {
                    $translation->fill(['status' => 'published', 'reviewed_at' => now(), 'published_at' => $translation->published_at ?? now()]);
                    $translation->content_updated_at ??= now();
                }
                if ($translation->isDirty()) {
                    $article->translations()->save($translation);
                }
                if ($contentChanged && ! $sharedChanged) {
                    $article->touch();
                }

                return $article;
            });
        } catch (\Throwable $exception) {
            if ($upload) {
                try {
                    Storage::disk('article_images')->delete($upload['image_path']);
                } catch (\Throwable $cleanupException) {
                    report($cleanupException);
                }
            }
            throw $exception;
        }
        if ($oldPath && $oldPath !== $article->image_path) {
            try {
                Storage::disk('article_images')->delete($oldPath);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return $article;
    }
}
