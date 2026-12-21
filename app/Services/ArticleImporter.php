<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleTranslation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class ArticleImporter
{
    public function read(string $file): array
    {
        $path = realpath($file);
        if ($path === false || ! is_file($path) || ! is_readable($path)) {
            throw new InvalidArgumentException('Article import requires a readable local JSON file.');
        }
        $records = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        if (! is_array($records) || ! array_is_list($records) || $records === []) {
            throw new InvalidArgumentException('Article import must be a non-empty JSON array.');
        }

        return $records;
    }

    public function import(array $records, bool $dryRun = false, bool $current = false): array
    {
        $seen = [];
        $shared = [];
        foreach ($records as $index => $record) {
            if (! is_array($record)) {
                throw new InvalidArgumentException('Each article entry must be an object.');
            }
            $record = ArticleTranslation::validateRecord($record);
            $key = $record['slug'].'/'.$record['locale'];
            if (isset($seen[$key])) {
                throw ValidationException::withMessages(['records' => 'Duplicate article translation '.$key]);
            }
            $seen[$key] = true;
            $record['sources'] ??= [];
            if (array_key_exists('image_index', $record) && $record['image_index'] !== null) {
                $record['image_index'] = (int) $record['image_index'];
            }
            foreach (['writer_name', 'writer_type', 'image_index'] as $field) {
                if (! array_key_exists($field, $record)) {
                    continue;
                }
                if (array_key_exists($field, $shared[$record['slug']] ?? []) && $shared[$record['slug']][$field] !== $record[$field]) {
                    throw ValidationException::withMessages(['records' => 'Conflicting shared metadata for '.$record['slug']]);
                }
                $shared[$record['slug']][$field] = $record[$field];
            }
            $records[$index] = $record;
        }

        return DB::transaction(function () use ($records, $shared, $dryRun, $current): array {
            $articles = [];
            $result = ['created' => 0, 'updated' => 0, 'unchanged' => 0];
            foreach ($records as $record) {
                $slug = $record['slug'];
                $article = $articles[$slug] ?? Article::withTrashed()->where('slug', $slug)->lockForUpdate()->first() ?? new Article(['slug' => $slug]);
                if ($article->trashed()) {
                    throw ValidationException::withMessages(['records' => 'Restore the trashed article before importing '.$slug.'.']);
                }
                $metadata = $shared[$slug] ?? [];
                $article->fill($metadata);
                if ($article->exists && $article->isDirty(['writer_name', 'writer_type', 'image_index']) && $article->translations()->where('status', 'published')->exists()) {
                    throw ValidationException::withMessages(['records' => 'Import cannot change published article metadata for '.$slug.'.']);
                }
                if (! $dryRun && $article->isDirty()) {
                    $article->save();
                }
                $articles[$slug] = $article;
                $translation = $article->exists ? $article->translations()->where('locale', $record['locale'])->lockForUpdate()->first() : null;
                if ($current && $translation) {
                    $result['unchanged']++;

                    continue;
                }
                $new = $translation === null;
                $translation ??= new ArticleTranslation(['locale' => $record['locale'], 'status' => 'draft']);
                $translation->fill(array_intersect_key($record, array_flip(ArticleTranslation::CONTENT_FIELDS)));
                if (! $new && $translation->isDirty(ArticleTranslation::CONTENT_FIELDS) && $translation->status === 'published') {
                    throw ValidationException::withMessages(['records' => 'Import cannot change published translation '.$slug.'/'.$record['locale'].'.']);
                }
                if (! $new && ! $translation->isDirty(ArticleTranslation::CONTENT_FIELDS)) {
                    $result['unchanged']++;

                    continue;
                }
                $translation->content_updated_at = now();
                if ($current) {
                    $translation->status = 'published';
                    // This imports existing displayed content, without claiming an original publication or review date.
                    $translation->published_at = null;
                    $translation->reviewed_at = null;
                }
                if (! $dryRun) {
                    $article->translations()->save($translation);
                }
                $result[$new ? 'created' : 'updated']++;
            }

            return $result;
        });
    }
}
