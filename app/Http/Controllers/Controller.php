<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

abstract class Controller
{
    /**
     * Store an uploaded file on the specified disk and remove the previous file if present.
     */
    protected function replaceDiskFile(?UploadedFile $file, string $directory, ?string $previousPath = null, string $disk = 'public'): ?string
    {
        if (! $file) {
            return $previousPath;
        }

        $newPath = $file->store($directory, $disk);

        if ($previousPath && Storage::disk($disk)->exists($previousPath)) {
            Storage::disk($disk)->delete($previousPath);
        }

        return $newPath;
    }

    /**
     * Store an uploaded image on the public disk and remove the previous file if present.
     */
    protected function replacePublicImage(?UploadedFile $file, string $directory, ?string $previousPath = null): ?string
    {
        return $this->replaceDiskFile($file, $directory, $previousPath, 'public');
    }

    /**
     * Delete a stored file from a disk when it exists.
     */
    protected function deleteDiskFile(?string $path, string $disk = 'public'): void
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    /**
     * Delete a stored file from the public disk when it exists.
     */
    protected function deletePublicImage(?string $path): void
    {
        $this->deleteDiskFile($path, 'public');
    }
}
