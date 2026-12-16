<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Fallback untuk hosting yang tidak mendukung symlink (php artisan storage:link).
 * Melayani file dari storage/app/public melalui /media/{path}.
 */
class MediaController extends Controller
{
    public function show(string $path): BinaryFileResponse
    {
        abort_if(str_contains($path, '..') || str_starts_with($path, '.'), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Cache-Control' => 'public, max-age=2592000, immutable',
        ]);
    }
}
