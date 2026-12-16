<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Experience extends Model
{
    protected $fillable = ['slug', 'category', 'title', 'summary', 'description', 'outline', 'inclusions', 'exclusions', 'facts', 'image_path', 'image_alt', 'is_published', 'approved_at', 'published_at'];

    protected function casts(): array
    {
        return [
            'title' => 'array', 'summary' => 'array', 'description' => 'array', 'outline' => 'array',
            'inclusions' => 'array', 'exclusions' => 'array', 'facts' => 'array', 'image_alt' => 'array',
            'is_published' => 'boolean', 'approved_at' => 'datetime', 'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $experience): void {
            if ($experience->image_path && (! str_starts_with($experience->image_path, 'images/') || str_contains($experience->image_path, '..') || str_contains($experience->image_path, ':'))) {
                throw new InvalidArgumentException('Experience images must use local images/ paths.');
            }
            if ($experience->is_published && ! $experience->readyForPublication()) {
                throw new InvalidArgumentException('Publication requires approval, a date and complete bilingual content.');
            }
        });
    }

    public function readyForPublication(): bool
    {
        if (! $this->approved_at || ! $this->published_at) { return false; }
        foreach (['en', 'id'] as $locale) {
            foreach (['title', 'summary', 'description'] as $field) {
                $value = $this->{$field}[$locale] ?? null;
                if (! is_string($value) || trim($value) === '') { return false; }
            }
            foreach (['outline', 'inclusions', 'exclusions'] as $field) {
                $values = $this->{$field} ?? [];
                if ($values && (! isset($values[$locale]) || ! is_array($values[$locale]) || count(array_filter($values[$locale], 'is_string')) !== count($values[$locale]))) { return false; }
                if (($values['en'] ?? []) && empty($values[$locale])) { return false; }
                if (($values['id'] ?? []) && empty($values[$locale])) { return false; }
            }
            if ($this->image_path && trim((string) ($this->image_alt[$locale] ?? '')) === '') { return false; }
            foreach ($this->facts ?? [] as $fact) {
                foreach (['label', 'value'] as $field) {
                    if (! is_string($fact[$field][$locale] ?? null) || trim($fact[$field][$locale]) === '') { return false; }
                }
            }
        }

        return true;
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->whereNotNull('approved_at')->where('published_at', '<=', now());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function localized(string $field, ?string $locale = null): string
    {
        $values = $this->getAttribute($field) ?? [];
        $value = $values[$locale ?? app()->getLocale()] ?? null;

        return (string) ($value ?: ($values[config('app.fallback_locale', 'en')] ?? ''));
    }

    public function localizedList(string $field): array
    {
        $values = $this->getAttribute($field) ?? [];
        $list = $values[app()->getLocale()] ?? $values[config('app.fallback_locale', 'en')] ?? [];

        return array_values(array_filter($list, 'is_string'));
    }

    public function translatedFacts(): array
    {
        $locale = app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        return array_map(fn (array $fact) => [
            'label' => (string) ($fact['label'][$locale] ?? $fact['label'][$fallback] ?? ''),
            'value' => (string) ($fact['value'][$locale] ?? $fact['value'][$fallback] ?? ''),
        ], $this->facts ?? []);
    }
}
