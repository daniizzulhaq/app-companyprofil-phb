<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Upload gambar dari editor artikel (TinyMCE). */
class EditorUploadController extends Controller
{
    public function __invoke(Request $request, ImageService $images): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('site.image.max_upload_kb', 4096)],
        ]);

        $path = $images->store($request->file('file'), 'posts/content', 1400);

        return response()->json(['location' => media_url($path)]);
    }
}
