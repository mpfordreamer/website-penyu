<?php

namespace App\Models;

use App\Support\Seo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = ['slug', 'writer_name', 'writer_type', 'image_index', 'image_path', 'image_mime', 'image_width', 'image_height', 'image_alt_en', 'image_alt_id', 'image_credit'];

    protected function casts(): array
    {
        return ['image_index' => 'integer', 'image_credit' => 'array'];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ArticleTranslation::class);
    }

    public function validatePhotoForPublication(string $locale): void
    {
        if ($this->image_path && (! trim((string) $this->{'image_alt_'.$locale}) || ! Storage::disk('article_images')->exists($this->image_path))) {
            throw ValidationException::withMessages(['image_alt_'.$locale => 'Foto upload harus tersedia dan memiliki alt untuk bahasa yang terbit.']);
        }
    }

    public function photo(string $locale): ?array
    {
        if ($this->image_path && Storage::disk('article_images')->exists($this->image_path) && trim((string) $this->{'image_alt_'.$locale})) {
            return ['url' => Seo::url('article.photo', ['article' => $this->id, 'file' => $this->image_path]), 'alt' => $this->{'image_alt_'.$locale}, 'width' => $this->image_width, 'height' => $this->image_height, 'credit' => $this->image_credit];
        }
        if ($this->image_index === null) {
            return null;
        }
        $index = $this->image_index;
        $path = config('bulih.gallery')[$index] ?? null;
        $alt = config('bulih.gallery_alt.'.$locale)[$index] ?? null;
        $size = config('bulih.gallery_sizes')[$index] ?? null;
        if (! is_string($path) || ! is_string($alt) || trim($alt) === '' || ! is_array($size) || count($size) !== 2) {
            return null;
        }
        if (str_starts_with($path, 'https://')) {
            if (parse_url($path, PHP_URL_HOST) !== 'www.bulihbalinusapenida.org') {
                return null;
            }
        } elseif (! str_starts_with($path, 'images/') || str_contains($path, '..') || str_contains($path, ':') || ! is_file(public_path($path))) {
            return null;
        }

        return ['url' => Seo::absolute($path), 'alt' => $alt, 'width' => $size[0], 'height' => $size[1], 'credit' => null];
    }
}
