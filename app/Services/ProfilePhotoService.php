<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProfilePhotoService
{
    /**
     * Update the user's profile photo.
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

            // Generate a unique filename
            $filename = 'profile-' . $user->id . '-' . time() . '.' . $photo->getClientOriginalExtension();
            
            // Store the new photo with the generated filename
            $path = $photo->storeAs($directory, $filename, 'public');
            
            if (!$path) {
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
