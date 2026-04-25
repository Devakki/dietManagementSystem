<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->after(function ($record) {
                    // Delete the featured image when post is deleted
                    if ($record->featured_image) {
                        Storage::disk('public')->delete($record->featured_image);
                    }
                }),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = $this->convertImageToWebP($data);
        return $data;
    }

    private function convertImageToWebP(array $data): array
    {
        if (empty($data['featured_image'])) {
            return $data;
        }

        $imagePath = $data['featured_image'];
        $oldImage = $this->record->getOriginal('featured_image');

        // Skip if already WebP
        if (str_ends_with($imagePath, '.webp')) {
            return $data;
        }

        // Skip if image hasn't changed
        if ($imagePath === $oldImage) {
            return $data;
        }

        try {
            // Get full path
            $fullPath = Storage::disk('public')->path($imagePath);

            // Check if file exists
            if (!Storage::disk('public')->exists($imagePath)) {
                return $data;
            }

            // Read and convert image
            $image = Image::read($fullPath);

            // Generate new WebP filename
            $pathInfo = pathinfo($imagePath);
            $newFilename = $pathInfo['filename'] . '.webp';
            $newPath = $pathInfo['dirname'] . '/' . $newFilename;

            // Encode to WebP with quality 85
            $encodedImage = $image->toWebp(85);

            // Save the new WebP file
            Storage::disk('public')->put($newPath, $encodedImage);

            // Delete the old image (both the original format and the old featured image)
            Storage::disk('public')->delete($imagePath);
            if ($oldImage && $oldImage !== $newPath) {
                Storage::disk('public')->delete($oldImage);
            }

            // Update the data
            $data['featured_image'] = $newPath;

        } catch (\Exception $e) {
            \Log::error('Failed to convert image to WebP: ' . $e->getMessage());
        }

        return $data;
    }
}
