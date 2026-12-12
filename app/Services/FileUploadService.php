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
