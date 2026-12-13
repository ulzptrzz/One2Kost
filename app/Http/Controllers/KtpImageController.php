<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KtpImageController extends Controller
{
    /**
     * Serve the user's KTP image from persistent database storage (Data URI)
     * or legacy disk storage, restricted to the tenant owner and administrators.
     */
    public function __invoke(Request $request, User $user): Response|BinaryFileResponse|StreamedResponse
    {
        $viewer = $request->user();
        abort_unless($viewer && ($viewer->isAdmin() || $viewer->is($user)), 403);

        $stored = trim((string) ($user->ktp_image ?? ''));
        abort_if($stored === '', 404);

        $decoded = FileUploadService::decodeDataUri($stored);

        if ($decoded !== null) {
            $extension = match ($decoded['mime']) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };

            return response($decoded['binary'], 200, [
                'Content-Type' => $decoded['mime'],
                'Content-Disposition' => 'inline; filename="ktp-'.$user->id.'.'.$extension.'"',
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        $normalized = ltrim(str_replace(['..', '\\'], ['', '/'], $stored), '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        $disk = Storage::disk('public');

        if ($disk->exists($normalized)) {
            return $disk->response($normalized, null, [
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        $withUploads = str_starts_with($normalized, 'uploads/') ? $normalized : 'uploads/'.$normalized;

        if ($disk->exists($withUploads)) {
            return $disk->response($withUploads, null, [
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        $publicFile = public_path($withUploads);
        if (is_file($publicFile)) {
            return response()->file($publicFile, [
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        abort(404);
    }
}
