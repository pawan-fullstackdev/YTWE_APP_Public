<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ProfilePhotoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * The maximum number of attempts a user can upload a profile photo within the decay minutes.
     *
     * @var int
     */
    protected $maxAttempts = 5;

    /**
     * The number of minutes to throttle the profile photo uploads.
     *
     * @var int
     */
    protected $decayMinutes = 15;

    /**
     * The profile photo service instance.
     *
     * @var ProfilePhotoService
     */
    protected $profilePhotoService;

    /**
     * Create a new controller instance.
     *
     * @param  ProfilePhotoService  $profilePhotoService
     * @return void
     */
    public function __construct(ProfilePhotoService $profilePhotoService)
    {
        $this->profilePhotoService = $profilePhotoService;
    }
    /**
     * Display the user's profile form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user()
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Check if email is verified
        if (!$request->user()->hasVerifiedEmail()) {
            return Redirect::route('profile.edit')
                ->with('error', 'You must verify your email address before updating your profile.');
        }

        try {
            // Don't allow email updates
            $data = $request->validated();
            unset($data['email']); // Remove email from update

            $request->user()->fill($data);
            $request->user()->save();

            return Redirect::route('profile.edit')
                ->with('success', 'Profile updated successfully!');
                
        } catch (\Exception $e) {
            \Log::error('Profile update failed: ' . $e->getMessage());
            
            return Redirect::route('profile.edit')
                ->with('error', 'Failed to update profile. Please try again.');
        }
    }

    /**
     * Update the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        // Check if email is verified
        if (!$request->user()->hasVerifiedEmail()) {
            return back()->with('error', 'You must verify your email address before updating your password.');
        }

        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            // Get the authenticated user
            $user = $request->user();
            
            // Update the password using the setPasswordAttribute mutator if available
            // or directly hash the password
            $user->password = $validated['password'];
            
            // Save the user model to trigger any model events
            $user->save();

            // Log the user out from other devices
            Auth::logoutOtherDevices($validated['password']);
            
            // Regenerate session to prevent session fixation
            $request->session()->regenerate();

            return back()->with([
                'status' => 'Password updated successfully!',
                'status-type' => 'success'
            ]);
                
        } catch (\Exception $e) {
            \Log::error('Password update failed: ' . $e->getMessage(), [
                'user_id' => $request->user()?->id,
                'error' => $e->getTraceAsString()
            ]);
            
            return back()->withErrors([
                'current_password' => 'Failed to update password. Please try again.'
            ], 'updatePassword');
        }
    }

    /**
     * Update the user's profile photo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePhoto(Request $request): JsonResponse
    {
        // Check if email is verified
        if (!$request->user()->hasVerifiedEmail()) {
            return response()->json([
                'success' => false,
                'message' => 'You must verify your email address before uploading a profile photo.'
            ], 403);
        }

        \Log::info('Profile photo upload started', [
            'has_file' => $request->hasFile('photo'),
            'file_valid' => $request->hasFile('photo') ? $request->file('photo')->isValid() : false,
            'file_size' => $request->hasFile('photo') ? $request->file('photo')->getSize() : 0,
            'user_id' => $request->user() ? $request->user()->id : null
        ]);

        try {
            // Rate limiting
            $key = 'profile-photo-upload:' . $request->user()->id;
            
            if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
                $seconds = RateLimiter::availableIn($key);
                return response()->json([
                    'success' => false,
                    'message' => 'Too many upload attempts. Please try again in ' . $seconds . ' seconds.'
                ], 429);
            }

            // Check if file exists in the request
            if (!$request->hasFile('photo')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No photo was uploaded.',
                    'errors' => ['photo' => ['Please select a photo to upload.']]
                ], 422);
            }

            $photo = $request->file('photo');
            
            // Check if the file is valid
            if (!$photo->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid file upload.',
                    'errors' => ['photo' => ['The uploaded file is not valid.']]
                ], 422);
            }

            // Manual validation
            $validTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($photo->getMimeType(), $validTypes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid file type.',
                    'errors' => ['photo' => ['Only JPG, PNG, and GIF files are allowed.']]
                ], 422);
            }

            // Check file size (2MB max)
            if ($photo->getSize() > 2 * 1024 * 1024) {
                return response()->json([
                    'success' => false,
                    'message' => 'File too large.',
                    'errors' => ['photo' => ['The photo must not be larger than 2MB.']]
                ], 422);
            }

            // Check image dimensions
            list($width, $height) = getimagesize($photo->getPathname());
            
            if ($width < 100 || $height < 100) {
                return response()->json([
                    'success' => false,
                    'message' => 'Image too small.',
                    'errors' => ['photo' => ['The photo must be at least 100x100 pixels.']]
                ], 422);
            }
            
            // Check aspect ratio (1:1 with 10% tolerance)
            $aspectRatio = $width / $height;
            if (abs($aspectRatio - 1) > 0.1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid aspect ratio.',
                    'errors' => ['photo' => ['The photo must be square (1:1 aspect ratio).']]
                ], 422);
            }
            // Skip email verification check for admins
            if (!$request->user()->hasVerifiedEmail() && $request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Please verify your email address before updating your profile photo.'
                ], 403);
            }
            
            // Process the photo upload
            $result = $this->profilePhotoService->update(
                $request->user(),
                $request->file('photo')
            );

            // Increment the rate limiter
            RateLimiter::hit($key, $this->decayMinutes * 60);

            return response()->json([
                'success' => true,
                'photo_path' => $result['path'],
                'photo_url' => $result['url'],
                'message' => 'Profile photo updated successfully.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Profile photo update failed: ' . $e->getMessage(), [
                'user_id' => $request->user()->id,
                'exception' => $e
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile photo. Please try again.'
            ], 500);
        }
    }

    /**
     * Send email verification notification.
     */
    public function sendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return Redirect::route('profile.edit')
                ->with('status', 'Your email is already verified!')
                ->with('status-type', 'info');
        }

        $request->user()->sendEmailVerificationNotification();

        return Redirect::route('profile.edit')
            ->with('status', 'Verification email sent! Please check your inbox.')
            ->with('status-type', 'success');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        // Delete profile photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
