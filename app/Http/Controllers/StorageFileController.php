<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Fallback for /storage/... URLs on hosting where `php artisan storage:link` cannot create a symlink.
 * Only image/media files inside storage/app/public are served; anything else is a 404.
 */
class StorageFileController extends Controller
{
    private const TYPES = [
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
        'webp' => 'image/webp', 'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon',
    ];

    public function __invoke(Request $request, string $path)
    {
        $path = ltrim(rawurldecode($path), '/');
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if ($path === '' || str_contains($path, '..') || str_contains($path, "\0") || !isset(self::TYPES[$ext])) abort(404);

        $disk = Storage::disk('public');
        if (!$disk->exists($path)) abort(404);

        $headers = [
            'Content-Type' => self::TYPES[$ext],
            'Cache-Control' => 'public, max-age=2592000',
            'X-Content-Type-Options' => 'nosniff',
        ];
        // SVG can contain scripts: never let it run in the site's origin.
        if ($ext === 'svg') $headers['Content-Security-Policy'] = "default-src 'none'; style-src 'unsafe-inline'; sandbox";

        return response()->file($disk->path($path), $headers);
    }
}
