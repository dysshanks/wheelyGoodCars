<?php

namespace App\Services;

use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\File\File;

class ImageService
{
    protected string $storagePath;

    protected array $allowedExtensions = ['.jpg', '.jpeg', '.png', '.webp'];

    protected int $maxSize = 10 * 1024 * 1024; // 10 MB

    public function __construct()
    {
        $this->storagePath = storage_path('app/public/car-images');
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0755, true);
        }
    }

    public function upload(string $filePath, ?string $originalName = null): ?string
    {
        try {
            $extension = strtolower(pathinfo($originalName ?? $filePath, PATHINFO_EXTENSION));

            if (!in_array(".{$extension}", $this->allowedExtensions, true)) {
                logger()->warning('Image upload rejected: invalid extension', ['extension' => $extension]);
                return null;
            }

            if (filesize($filePath) > $this->maxSize) {
                logger()->warning('Image upload rejected: file too large', ['size' => filesize($filePath)]);
                return null;
            }

            $filename = Str::uuid()->toString() . ".{$extension}";

            $destPath = "{$this->storagePath}/{$filename}";

            if (!copy($filePath, $destPath)) {
                logger()->error('Image upload failed: could not copy file', ['from' => $filePath, 'to' => $destPath]);
                return null;
            }

            return $filename;
        } catch (\Exception $e) {
            logger()->error('Image upload exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function delete(string $filename): bool
    {
        try {
            $path = "{$this->storagePath}/{$filename}";
            if (file_exists($path)) {
                return unlink($path);
            }
            return true;
        } catch (\Exception $e) {
            logger()->error('Image delete exception', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
