<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Upload gambar: resize (tanpa memperbesar) + konversi ke WebP agar ringan.
 */
class ImageService
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver);
    }

    public function store(UploadedFile $file, string $directory, ?int $maxWidth = null, ?int $quality = null): string
    {
        $maxWidth ??= config('site.image.max_width', 1600);
        $quality ??= config('site.image.quality', 80);

        $image = $this->manager->read($file->getRealPath());
        $image->scaleDown(width: $maxWidth);

        $webp = function_exists('imagewebp');
        $encoded = $webp ? $image->toWebp($quality) : $image->toJpeg($quality);
        $path = trim($directory, '/').'/'.Str::uuid().($webp ? '.webp' : '.jpg');

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    /** Simpan apa adanya (mis. favicon .ico). */
    public function storeRaw(UploadedFile $file, string $directory): string
    {
        return $file->storeAs(
            trim($directory, '/'),
            Str::uuid().'.'.strtolower($file->getClientOriginalExtension() ?: $file->extension()),
            'public'
        );
    }

    /**
     * Ganti gambar lama dengan yang baru (jika ada upload). Mengembalikan path yang berlaku.
     */
    public function replace(?UploadedFile $file, ?string $oldPath, string $directory, ?int $maxWidth = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $path = $this->store($file, $directory, $maxWidth);
        $this->delete($oldPath);

        return $path;
    }

    public function delete(?string $path): void
    {
        // Aset statis bawaan (public/images/...) tidak pernah dihapus.
        if ($path && ! str_starts_with($path, 'images/') && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }
}
