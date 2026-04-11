<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProfilePhotoService
{
    /**
     * Update the user's profile photo with optimization.
     *
     * @param  \App\Models\User  $user
     * @param  \Illuminate\Http\UploadedFile  $photo
     * @return array
     * @throws \Exception
     */
    public function update($user, UploadedFile $photo): array
    {
        try {
            $directory = 'profile-photos';
            
            // Ensure the directory exists
            $this->ensureDirectoryExists($directory);

            // Delete old photo if exists
            $this->deleteOldPhoto($user->profile_photo_path);

            // Optimize the image
            $optimizedImage = $this->optimizeImage($photo);
            
            // Generate a unique filename (use webp if supported, otherwise jpg)
            $extension = $optimizedImage['extension'];
            $filename = 'profile-' . $user->id . '-' . time() . '.' . $extension;
            
            // Store the optimized photo
            $path = $directory . '/' . $filename;
            Storage::disk('public')->put($path, $optimizedImage['data']);
            
            if (!Storage::disk('public')->exists($path)) {
                throw new \Exception('Failed to store the uploaded file.');
            }

            // Update user's profile photo path
            $user->profile_photo_path = $path;
            $user->save();

            // Generate the full public URL
            $url = Storage::disk('public')->url($path);
            
            // Ensure the URL is absolute
            if (!str_starts_with($url, 'http')) {
                $url = url($url);
            }

            Log::info('Profile photo optimized and saved', [
                'user_id' => $user->id,
                'original_size' => $photo->getSize(),
                'optimized_size' => strlen($optimizedImage['data']),
                'compression_ratio' => round((1 - strlen($optimizedImage['data']) / $photo->getSize()) * 100, 1) . '%'
            ]);

            return [
                'path' => $path,
                'url' => $url . '?v=' . time() // Add cache-busting parameter
            ];
            
        } catch (\Exception $e) {
            Log::error('Profile photo update failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'exception' => $e
            ]);
            throw $e;
        }
    }

    /**
     * Optimize image: resize to max 400x400 and compress.
     *
     * @param UploadedFile $photo
     * @return array ['data' => binary, 'extension' => string]
     */
    protected function optimizeImage(UploadedFile $photo): array
    {
        $sourcePath = $photo->getPathname();
        $mimeType = $photo->getMimeType();
        
        // Create image resource based on type
        switch ($mimeType) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($sourcePath);
                break;
            case 'image/gif':
                $sourceImage = imagecreatefromgif($sourcePath);
                break;
            default:
                throw new \Exception('Unsupported image type: ' . $mimeType);
        }

        if (!$sourceImage) {
            throw new \Exception('Failed to create image resource');
        }

        // Get original dimensions
        $origWidth = imagesx($sourceImage);
        $origHeight = imagesy($sourceImage);

        // Calculate new dimensions (max 400x400)
        $maxSize = 400;
        if ($origWidth > $maxSize || $origHeight > $maxSize) {
            if ($origWidth >= $origHeight) {
                $newWidth = $maxSize;
                $newHeight = (int) ($origHeight * ($maxSize / $origWidth));
            } else {
                $newHeight = $maxSize;
                $newWidth = (int) ($origWidth * ($maxSize / $origHeight));
            }
        } else {
            $newWidth = $origWidth;
            $newHeight = $origHeight;
        }

        // Create new image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG
        if ($mimeType === 'image/png') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        // Resize
        imagecopyresampled(
            $newImage, $sourceImage,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $origWidth, $origHeight
        );

        // Free original image memory
        imagedestroy($sourceImage);

        // Output to string
        ob_start();
        
        // Try WebP first (best compression), fallback to JPEG
        if (function_exists('imagewebp') && $mimeType !== 'image/png') {
            imagewebp($newImage, null, 85); // 85% quality
            $extension = 'webp';
        } elseif ($mimeType === 'image/png') {
            imagepng($newImage, null, 8); // Compression level 8
            $extension = 'png';
        } else {
            imagejpeg($newImage, null, 85); // 85% quality
            $extension = 'jpg';
        }
        
        $imageData = ob_get_clean();
        imagedestroy($newImage);

        return [
            'data' => $imageData,
            'extension' => $extension
        ];
    }

    /**
     * Ensure the storage directory exists.
     *
     * @param string $directory
     * @return void
     */
    protected function ensureDirectoryExists(string $directory): void
    {
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory, 0755, true);
        }
    }

    /**
     * Delete the old profile photo.
     *
     * @param string|null $oldPhotoPath
     * @return void
     */
    protected function deleteOldPhoto(?string $oldPhotoPath): void
    {
        if ($oldPhotoPath) {
            $oldPhotoPath = str_replace('/storage/', '', $oldPhotoPath);
            if (Storage::disk('public')->exists($oldPhotoPath)) {
                Storage::disk('public')->delete($oldPhotoPath);
                Log::info('Deleted old profile photo', ['path' => $oldPhotoPath]);
            }
        }
    }

    /**
     * Store the uploaded photo.
     *
     * @param UploadedFile $photo
     * @param string $directory
     * @return string
     * @throws \Exception
     */
    protected function storePhoto(UploadedFile $photo, string $directory): string
    {
        $path = $photo->store($directory, 'public');
        
        if (!$path) {
            Log::error('Failed to store profile photo');
            throw new \Exception('Failed to store the uploaded file.');
        }

        Log::info('Profile photo stored successfully', ['path' => $path]);
        return $path;
    }
}
