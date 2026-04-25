<?php

namespace App\Observers;

use App\Models\Post;
use App\Services\ImageProcessingService;
use Illuminate\Support\Facades\Storage;

class PostObserver
{
    protected $imageService;

    public function __construct(ImageProcessingService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Handle the Post "saving" event - convert image to WebP before saving
     */
    public function saving(Post $post): void
    {
        if ($post->isDirty('featured_image') && $post->featured_image) {
            $this->convertImageToWebP($post);
        }
    }

    /**
     * Handle the Post "updated" event.
     */
    public function updated(Post $post): void
    {
        // Delete old image if featured_image was changed
        if ($post->wasChanged('featured_image')) {
            $oldImage = $post->getOriginal('featured_image');
            if ($oldImage && $oldImage !== $post->featured_image) {
                $this->imageService->deleteOldImage($oldImage);
            }
        }
    }

    /**
     * Handle the Post "deleted" event.
     */
    public function deleted(Post $post): void
    {
        // Delete the featured image when post is deleted
        if ($post->featured_image) {
            $this->imageService->deleteOldImage($post->featured_image);
        }
    }

    /**
     * Handle the Post "restored" event.
     */
    public function restored(Post $post): void
    {
        //
    }

    /**
     * Handle the Post "force deleted" event.
     */
    public function forceDeleted(Post $post): void
    {
        // Delete the featured image when post is force deleted
        if ($post->featured_image) {
            $this->imageService->deleteOldImage($post->featured_image);
        }
    }

    /**
     * Convert uploaded image to WebP format if it's not already
     */
    private function convertImageToWebP(Post $post): void
    {
        $imagePath = $post->featured_image;

        // Skip if already WebP
        if (str_ends_with($imagePath, '.webp')) {
            return;
        }

        // Get the full path
        $fullPath = Storage::disk('public')->path($imagePath);

        // Check if file exists
        if (!Storage::disk('public')->exists($imagePath)) {
            return;
        }

        try {
            // Use Intervention Image to convert to WebP
            $image = \Intervention\Image\Laravel\Facades\Image::read($fullPath);

            // Generate new WebP filename
            $pathInfo = pathinfo($imagePath);
            $newFilename = $pathInfo['filename'] . '.webp';
            $newPath = $pathInfo['dirname'] . '/' . $newFilename;

            // Encode to WebP with quality 85
            $encodedImage = $image->toWebp(85);

            // Save the new WebP file
            Storage::disk('public')->put($newPath, $encodedImage);

            // Delete the old image
            Storage::disk('public')->delete($imagePath);

            // Update the post's featured_image path
            $post->featured_image = $newPath;

        } catch (\Exception $e) {
            \Log::error('Failed to convert image to WebP: ' . $e->getMessage());
            // Keep the original image if conversion fails
        }
    }
}
