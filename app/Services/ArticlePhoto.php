<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SplFileInfo;

class ArticlePhoto
{
    public function store(SplFileInfo $file): array
    {
        $size = @getimagesize($file->getPathname());
        if (! $size || ! in_array($size['mime'], ['image/jpeg', 'image/png', 'image/webp'], true) || $size[0] * $size[1] > 20000000 || ! function_exists('imagecreatefromstring')) {
            throw ValidationException::withMessages(['photo' => 'Foto harus valid, maksimal 20 megapiksel, dan diproses melalui backend Docker.']);
        }
        $image = @imagecreatefromstring(file_get_contents($file->getPathname()));
        if (! $image) {
            throw ValidationException::withMessages(['photo' => 'Isi foto tidak dapat dibaca.']);
        }
        $mime = $size['mime'];
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($file->getPathname())['Orientation'] ?? 1);
            if (in_array($orientation, [2, 5, 7], true)) {
                imageflip($image, IMG_FLIP_HORIZONTAL);
            }
            if ($orientation === 4) {
                imageflip($image, IMG_FLIP_VERTICAL);
            }
            $degrees = match ($orientation) {
                3 => 180, 5, 8 => 90, 6, 7 => -90, default => 0
            };
            if ($degrees) {
                $image = imagerotate($image, $degrees, 0);
            }
        }
        $scale = min(1, 2400 / max(imagesx($image), imagesy($image)));
        if ($scale < 1) {
            $image = imagescale($image, max(1, (int) (imagesx($image) * $scale)), max(1, (int) (imagesy($image) * $scale)));
        }
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $extension = match ($mime) {
            'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'
        };
        ob_start();
        try {
            $ok = match ($mime) {
                'image/jpeg' => imagejpeg($image, null, 85), 'image/png' => imagepng($image, null, 6), 'image/webp' => imagewebp($image, null, 85)
            };
            $bytes = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        if (! $ok) {
            throw ValidationException::withMessages(['photo' => 'Foto gagal diproses.']);
        }
        $path = Str::uuid().'.'.$extension;
        Storage::disk('article_images')->put($path, $bytes);

        return ['image_path' => $path, 'image_mime' => $mime, 'image_width' => imagesx($image), 'image_height' => imagesy($image)];
    }
}
