<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'city' => $request->city,
                'role' => 'user',
                'active' => true,
            ]);

            // Try to send verification email (don't fail if email fails)
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Exception $e) {
                // Log error but don't fail registration
                \Log::warning('Failed to send verification email: ' . $e->getMessage());
            }

            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration successful.',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'The provided credentials are incorrect.',
                ], 401);
            }

            // Check if user is active
            if (isset($user->active) && !$user->active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account has been deactivated. Please contact support.',
                ], 403);
            }

            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->load('subscription.plan')
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        // Handle both mobile app field names and web app field names
        $currentPassword = $request->input('current_password');
        $newPassword = $request->input('new_password') ?? $request->input('password');
        $confirmPassword = $request->input('new_password_confirmation') ?? $request->input('password_confirmation');

        // Validate required fields
        if (!$currentPassword) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is required',
            ], 400);
        }

        if (!$newPassword) {
            return response()->json([
                'success' => false,
                'message' => 'New password is required',
            ], 400);
        }

        if (strlen($newPassword) < 8) {
            return response()->json([
                'success' => false,
                'message' => 'Password must be at least 8 characters long',
            ], 400);
        }

        if ($newPassword !== $confirmPassword) {
            return response()->json([
                'success' => false,
                'message' => 'Password confirmation does not match',
            ], 400);
        }

        $user = $request->user();

        if (!Hash::check($currentPassword, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ], 400);
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully',
        ]);
    }

        if (strlen($newPassword) < 8) {
            return response()->json([
                'success' => false,
                'message' => 'Password must be at least 8 characters long',
            ], 400);
        }

        if ($newPassword !== $confirmPassword) {
            return response()->json([
                'success' => false,
                'message' => 'Password confirmation does not match',
            ], 400);
        }

        $user = $request->user();

        if (!Hash::check($currentPassword, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ], 400);
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully',
        ]);
    }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully',
        ]);
    }
}
