<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function storeCompressed(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $directory = trim($directory, '/');
        $sourcePath = $file->getRealPath();

        if (!$sourcePath) {
            return $file->store($directory, $disk);
        }

        $mime = strtolower($file->getMimeType() ?? '');
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $file->store($directory, $disk);
        }

        $binary = $this->encodeCompressed($sourcePath, $mime);
        if ($binary === null) {
            return $file->store($directory, $disk);
        }

        $path = ($directory !== '' ? $directory . '/' : '') . Str::uuid()->toString() . '.' . $this->extensionForMime($mime);
        Storage::disk($disk)->put($path, $binary, ['visibility' => 'public']);

        return $path;
    }

    private function encodeCompressed(string $sourcePath, string $mime): ?string
    {
        if (!function_exists('imagecreatefromstring')) {
            return null;
        }

        $raw = file_get_contents($sourcePath);
        if ($raw === false) {
            return null;
        }

        $image = @imagecreatefromstring($raw);
        if ($image === false) {
            return null;
        }

        ob_start();

        $encoded = false;
        if ($mime === 'image/jpeg') {
            imageinterlace($image, true);
            $encoded = imagejpeg($image, null, $this->jpegQuality());
        } elseif ($mime === 'image/png') {
            imagesavealpha($image, true);
            $encoded = imagepng($image, null, $this->pngCompressionLevel());
        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
            $encoded = imagewebp($image, null, $this->webpQuality());
        }

        $output = $encoded ? ob_get_clean() : null;
        if (!$encoded) {
            ob_end_clean();
        }

        imagedestroy($image);

        return is_string($output) && $output !== '' ? $output : null;
    }

    private function extensionForMime(string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };
    }

    private function jpegQuality(): int
    {
        return $this->clamp((int) config('image_upload.jpeg_quality', 82), 0, 100);
    }

    private function pngCompressionLevel(): int
    {
        return $this->clamp((int) config('image_upload.png_compression_level', 8), 0, 9);
    }

    private function webpQuality(): int
    {
        return $this->clamp((int) config('image_upload.webp_quality', 80), 0, 100);
    }

    private function clamp(int $value, int $min, int $max): int
    {
        return max($min, min($max, $value));
    }
}
