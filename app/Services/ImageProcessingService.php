<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Laravel\Facades\Image;

class ImageProcessingService
{
    /**
     * Process uploaded image: compress and convert to WebP
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param int $quality Quality for WebP (0-100, default 85)
     * @param int $maxWidth Maximum width (optional, preserves aspect ratio)
     * @return string|null The path to the processed image
     */
    public function processAndConvertToWebP(
        UploadedFile $file,
        string $directory = 'blog-images',
        int $quality = 85,
        ?int $maxWidth = 1920
    ): ?string {
        try {
            // Generate unique filename
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $filename = preg_replace('/[^A-Za-z0-9\-_]/', '', str_replace(' ', '-', $filename));
            $newFilename = $filename . '-' . time() . '.webp';

            // Read and process image
            $image = Image::read($file->getRealPath());

            // Resize if width exceeds maxWidth
            if ($maxWidth && $image->width() > $maxWidth) {
                $image->scale(width: $maxWidth);
            }

            // Encode to WebP with quality setting
            $encodedImage = $image->toWebp($quality);

            // Store the WebP file
            $storagePath = $directory . '/' . $newFilename;
            Storage::disk('public')->put($storagePath, $encodedImage);

            return $storagePath;

        } catch (\Exception $e) {
            \Log::error('Image processing failed: ' . $e->getMessage());
            // Fallback: store original file
            return $file->store($directory, 'public');
        }
    }

    /**
     * Delete old image when updating
     *
     * @param string|null $oldPath
     * @return void
     */
    public function deleteOldImage(?string $oldPath): void
    {
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    /**
     * Get file size in human-readable format
     *
     * @param UploadedFile $file
     * @return string
     */
    public function getFileSize(UploadedFile $file): string
    {
        $bytes = $file->getSize();
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}
