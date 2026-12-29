<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PhotoService
{
    public function store(UploadedFile $file, int $umkmId): string
    {
        $filename = Str::uuid().'.webp';
        $relativePath = "umkm/{$umkmId}/{$filename}";

        $manager = new ImageManager(new Driver);
        $image = $manager->decode($file->getRealPath());

        if ($image->width() > 1200 || $image->height() > 1200) {
            $image->scaleDown(width: 1200, height: 1200);
        }

        $encoded = $image->encodeUsingFileExtension('webp', quality: 80);

        Storage::disk('public')->put($relativePath, (string) $encoded);

        return $relativePath;
    }

    public function delete(string $path): void
    {
        if ($path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
