<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ArticleTranslation extends Model
{
    public const CONTENT_FIELDS = ['topic', 'title', 'summary', 'meta_title', 'meta_description', 'sections', 'sources'];

    protected $fillable = ['locale', 'topic', 'title', 'summary', 'meta_title', 'meta_description', 'sections', 'sources', 'status', 'reviewed_at', 'published_at', 'content_updated_at'];

    protected function casts(): array
    {
        return ['sections' => 'array', 'sources' => 'array', 'reviewed_at' => 'datetime', 'published_at' => 'datetime', 'content_updated_at' => 'datetime'];
    }

    public function originalIsEquivalent($key)
    {
        if (! in_array($key, ['sections', 'sources'], true) || ! array_key_exists($key, $this->original) || ! array_key_exists($key, $this->attributes)) {
            return parent::originalIsEquivalent($key);
        }
        // MySQL stores JSON object keys in a different order.
        $normalize = static function (mixed $value) use (&$normalize): mixed {
            if (! is_array($value)) {
                return $value;
            }
            if (! array_is_list($value)) {
                ksort($value);
            }

            return array_map($normalize, $value);
        };

        return $normalize($this->castAttribute($key, $this->attributes[$key])) === $normalize($this->castAttribute($key, $this->original[$key]));
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function scopePublished(Builder $query): void
    {
        // Existing public articles have no verifiable original publication date.
        $query->whereHas('article')->where('status', 'published')->where(function (Builder $dates): void {
            $dates->whereNull('published_at')->orWhere('published_at', '<=', now());
        });
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderBy('id');
    }

    public static function validateRecord(array $record, bool $publishing = false): array
    {
        $keys = ['slug', 'locale', 'writer_name', 'writer_type', 'image_index', ...self::CONTENT_FIELDS];
        $rules = [
            'record' => ['required', 'array:'.implode(',', $keys)],
            'record.slug' => ['required', 'string', 'max:255', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/'],
            'record.locale' => ['required', Rule::in(['en', 'id'])],
            'record.writer_name' => [$publishing ? 'required' : 'nullable', 'string', 'max:255'],
            'record.writer_type' => [$publishing ? 'required' : 'nullable', Rule::in(['Person', 'Organization'])],
            'record.image_index' => ['nullable', 'integer', Rule::in(array_keys(config('bulih.gallery', [])))],
            'record.topic' => ['required', 'string', 'max:100'],
            'record.title' => ['required', 'string', 'max:255'],
            'record.summary' => ['required', 'string'],
            'record.meta_title' => ['required', 'string', 'max:255'],
            'record.meta_description' => ['required', 'string'],
            'record.sections' => ['required', 'array', 'min:1', 'list'],
            'record.sections.*' => ['required', 'array:heading,paragraphs'],
            'record.sections.*.heading' => ['required', 'string'],
            'record.sections.*.paragraphs' => ['required', 'array', 'min:1', 'list'],
            'record.sections.*.paragraphs.*' => ['required', 'string'],
            'record.sources' => ['nullable', 'array', 'list'],
            'record.sources.*' => ['required', 'array:name,url'],
            'record.sources.*.name' => ['required', 'string'],
            'record.sources.*.url' => ['required', 'string', 'url:http,https'],
        ];

        return Validator::make(['record' => $record], $rules)->validate()['record'];
    }

    /** After a person approved it, or after the engine found no open problems. False means that it was public already, and its dates stay as they were. */
    public function publish(): bool
    {
        if ($this->status === 'published') {
            return false;
        }
        self::validateRecord($this->importRecord(), publishing: true);
        $this->article->validatePhotoForPublication($this->locale);

        return $this->forceFill(['status' => 'published', 'reviewed_at' => now(), 'published_at' => $this->published_at ?? now(), 'content_updated_at' => now()])->save();
    }

    public function importRecord(): array
    {
        return array_merge($this->only(['locale', ...self::CONTENT_FIELDS]), $this->article->only(['slug', 'writer_name', 'writer_type', 'image_index']));
    }

    public function publicData(): array
    {
        return array_merge($this->importRecord(), [
            'photo' => $this->article->photo($this->locale),
            'published_at' => $this->published_at,
            'content_updated_at' => $this->content_updated_at,
        ]);
    }
}
