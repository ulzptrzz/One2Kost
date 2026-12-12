<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicUploadController extends Controller
{
    /**
     * Serve publicly uploaded media files from the public storage disk or legacy public/uploads folder.
     */
    public function __invoke(string $path): BinaryFileResponse|StreamedResponse
    {
        $normalized = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
        abort_if($normalized === '', 404);

        $disk = Storage::disk('public');
        $storagePath = 'uploads/'.$normalized;

        if ($disk->exists($storagePath)) {
            return $disk->response($storagePath, null, [
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }

        $publicFile = public_path('uploads/'.$normalized);

        if (is_file($publicFile)) {
            return response()->file($publicFile, [
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }

        if ($disk->exists($normalized)) {
            return $disk->response($normalized, null, [
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }

        abort(404);
    }
}
