<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PortalImage
{
    public static function store(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        $path = $file->store('portal', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Gambar gagal disimpan.');
        }

        return $path;
    }

    public static function deleteReplaced(?string $oldPath, ?string $newPath): void
    {
        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }
    }
}
