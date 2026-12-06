<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizationService
{
    public const MAX_WIDTH = 1280;

    public const WEBP_QUALITY = 80;

    /**
     * Convert an uploaded image into a resized WebP file on the public disk.
     */
    public function storeAsWebp(UploadedFile $file, string $directory): string
    {
        $rawBytes = file_get_contents($file->getRealPath());

        if ($rawBytes === false) {
            return $file->store($directory, 'public');
        }

        return $this->storeBytesAsWebp($rawBytes, $directory)
            ?? $file->store($directory, 'public');
    }

    /**
     * Convert raw image bytes into a resized WebP file on the public disk.
     */
    public function storeBytesAsWebp(string $bytes, string $directory): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return null;
        }

        $source = @imagecreatefromstring($bytes);
        if ($source === false) {
            return null;
        }

        try {
            $width = imagesx($source);
            $height = imagesy($source);

            if ($width <= 0 || $height <= 0) {
                return null;
            }

            $target = $source;

            if ($width > self::MAX_WIDTH) {
                $newHeight = (int) round(($height * self::MAX_WIDTH) / $width);
                $resized = imagescale($source, self::MAX_WIDTH, max(1, $newHeight), IMG_BICUBIC);
                if ($resized !== false) {
                    $target = $resized;
                }
            }

            if (function_exists('imagepalettetotruecolor') && ! imageistruecolor($target)) {
                imagepalettetotruecolor($target);
            }

            imagealphablending($target, true);
            imagesavealpha($target, true);

            ob_start();
            $encoded = imagewebp($target, null, self::WEBP_QUALITY);
            $webpBytes = ob_get_clean();

            if ($target !== $source) {
                imagedestroy($target);
            }

            if (! $encoded || $webpBytes === false || $webpBytes === '') {
                return null;
            }

            $folder = match (trim($directory, '/')) {
                'destinations' => 'destinasi',
                'destinations/gallery' => 'destinasi/gallery',
                'culinary' => 'kuliner',
                'cultures' => 'budaya',
                'articles' => 'berita',
                'events' => 'agenda',
                default => trim($directory, '/'),
            };

            $targetDir = public_path('images/'.$folder);
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $file = Str::ulid().'.webp';
            file_put_contents($targetDir.'/'.$file, $webpBytes);

            return '/images/'.$folder.'/'.$file;
        } finally {
            imagedestroy($source);
        }
    }

    public function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (str_starts_with($path, '/images/')) {
            $fullPath = public_path(ltrim($path, '/'));
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }

            return;
        }

        Storage::disk('public')->delete($path);
    }
}
