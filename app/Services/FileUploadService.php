<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Store an uploaded file on the public disk under uploads/{folder}
     * and return a clean relative path served publicly via /uploads/{folder}/{filename}.
     */
    public static function upload($file, string $folder): string
    {
        $cleanFolder = trim(str_replace(['..', '\\'], ['', '/'], $folder), '/');
        $extension = strtolower((string) ($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg'));
        $filename = time().'_'.Str::random(10).'.'.$extension;
        $directory = 'uploads/'.$cleanFolder;

        if (method_exists($file, 'storeAs')) {
            $storedPath = $file->storeAs($directory, $filename, 'public');

            if (is_string($storedPath) && $storedPath !== '') {
                return ltrim($storedPath, '/');
            }
        }

        $relativePath = $directory.'/'.$filename;
        $realPath = method_exists($file, 'getRealPath') ? $file->getRealPath() : null;

        if (is_string($realPath) && is_file($realPath)) {
            Storage::disk('public')->put($relativePath, file_get_contents($realPath));

            return $relativePath;
        }

        throw new \RuntimeException('Gagal menyimpan file yang diunggah.');
    }

    /**
     * Compress and resize an uploaded image into a lightweight JPEG Data URI
     * so it persists in the database across ephemeral container redeployments (e.g., Railway).
     */
    public static function uploadAsDataUri($file, int $maxDimension = 1200, int $quality = 80): string
    {
        $realPath = method_exists($file, 'getRealPath') ? $file->getRealPath() : null;
        $rawBytes = null;

        if (is_string($realPath) && is_file($realPath)) {
            $rawBytes = file_get_contents($realPath);
        } elseif (method_exists($file, 'get')) {
            $rawBytes = $file->get();
        }

        if (! is_string($rawBytes) || $rawBytes === '') {
            throw new \RuntimeException('Gagal membaca file gambar yang diunggah.');
        }

        if (function_exists('imagecreatefromstring')) {
            $source = @imagecreatefromstring($rawBytes);

            if ($source !== false) {
                $source = self::normalizeOrientation($source, $realPath);

                $width = imagesx($source);
                $height = imagesy($source);

                if ($width > 0 && $height > 0) {
                    $scale = min(1.0, $maxDimension / max($width, $height));
                    $targetWidth = max(1, (int) round($width * $scale));
                    $targetHeight = max(1, (int) round($height * $scale));

                    $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

                    if ($canvas !== false) {
                        $white = imagecolorallocate($canvas, 255, 255, 255);
                        imagefill($canvas, 0, 0, $white);
                        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

                        ob_start();
                        imagejpeg($canvas, null, max(50, min(92, $quality)));
                        $encoded = ob_get_clean();

                        imagedestroy($canvas);
                        imagedestroy($source);

                        if (is_string($encoded) && $encoded !== '') {
                            return 'data:image/jpeg;base64,'.base64_encode($encoded);
                        }
                    } else {
                        imagedestroy($source);
                    }
                } else {
                    imagedestroy($source);
                }
            }
        }

        $mime = method_exists($file, 'getMimeType') ? (string) ($file->getMimeType() ?: 'image/jpeg') : 'image/jpeg';
        if (! str_starts_with($mime, 'image/')) {
            $mime = 'image/jpeg';
        }

        return 'data:'.$mime.';base64,'.base64_encode($rawBytes);
    }

    /**
     * Decode a base64 image Data URI into its MIME type and raw binary bytes.
     *
     * @return array{mime: string, binary: string}|null
     */
    public static function decodeDataUri(?string $value): ?array
    {
        if ($value === null) {
            return null;
        }

        if (! preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/s', trim($value), $matches)) {
            return null;
        }

        $binary = base64_decode($matches[2], true);

        if ($binary === false || $binary === '') {
            return null;
        }

        return [
            'mime' => strtolower($matches[1]),
            'binary' => $binary,
        ];
    }

    /**
     * Apply EXIF orientation rotation for uploaded JPEG photos when supported.
     */
    protected static function normalizeOrientation(\GdImage $image, ?string $realPath): \GdImage
    {
        if (! is_string($realPath) || ! is_file($realPath) || ! function_exists('exif_read_data') || ! function_exists('imagerotate')) {
            return $image;
        }

        $exif = @exif_read_data($realPath);
        $orientation = is_array($exif) ? ($exif['Orientation'] ?? null) : null;

        $degrees = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($degrees === 0) {
            return $image;
        }

        $rotated = @imagerotate($image, $degrees, 0);

        if ($rotated !== false) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    /**
     * Resolve any stored image path into a valid public URL without colliding
     * with Laravel's private /storage local disk route.
     */
    public static function url(?string $path, string $fallback = ''): string
    {
        if ($path === null || trim($path) === '') {
            return $fallback;
        }

        $trimmed = trim($path);

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, 'data:')) {
            return $trimmed;
        }

        $normalized = ltrim(str_replace('\\', '/', $trimmed), '/');

        if (str_starts_with($normalized, 'images/')) {
            return asset($normalized);
        }

        if (str_starts_with($normalized, 'storage/uploads/')) {
            return asset(substr($normalized, strlen('storage/')));
        }

        if (str_starts_with($normalized, 'uploads/')) {
            return asset($normalized);
        }

        if (str_starts_with($normalized, 'storage/')) {
            return asset('uploads/'.substr($normalized, strlen('storage/')));
        }

        if (
            Storage::disk('public')->exists('uploads/'.$normalized)
            || is_file(public_path('uploads/'.$normalized))
            || Storage::disk('public')->exists($normalized)
        ) {
            return asset('uploads/'.$normalized);
        }

        if (is_file(public_path($normalized))) {
            return asset($normalized);
        }

        return asset('uploads/'.$normalized);
    }
}
