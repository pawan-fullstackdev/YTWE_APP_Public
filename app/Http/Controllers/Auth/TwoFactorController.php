<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Helpers\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA verification form - redirects to login since we use modal now.
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        
        // If not admin, redirect to dashboard
        if (!$user || $user->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        // If already verified, redirect to admin dashboard
        if (session('two_factor_verified') === true) {
            return redirect()->route('admin.dashboard');
        }

        // Check for remember token
        $rememberToken = $request->cookie('two_factor_remember');
        if ($rememberToken && $user->two_factor_remember_token === $rememberToken) {
            if ($user->two_factor_remember_expires_at && $user->two_factor_remember_expires_at->isFuture()) {
                session(['two_factor_verified' => true]);
                return redirect()->route('admin.dashboard');
            }
        }

        // Logout and redirect to login with message - since we use modal now
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('status', 'Please login again. Session expired.');
    }

    /**
     * Verify the 2FA code (handles both AJAX and form submission).
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
            'remember_device' => 'nullable',
        ]);

        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return redirect()->route('dashboard');
        }

        // Check if code is expired
        if (!$user->two_factor_expires_at || $user->two_factor_expires_at->isPast()) {
            $message = 'Your verification code has expired. Please request a new one.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }
            return back()->withErrors(['code' => $message]);
        }

        // Verify the code
        if ($user->two_factor_code !== $request->code) {
            ActivityLogger::log(
                'auth.2fa.failed',
                'Failed 2FA attempt for admin: ' . $user->email,
                \App\Models\User::class,
                $user->id
            );
            
            $message = 'Invalid verification code. Please try again.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }
            return back()->withErrors(['code' => $message]);
        }

        // Code is valid - clear it and mark as verified
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        
        // Handle "Remember this device"
        $cookie = null;
        $rememberDevice = $request->boolean('remember_device') || $request->input('remember_device') === true;
        
        if ($rememberDevice) {
            $rememberToken = Str::random(60);
            $user->two_factor_remember_token = $rememberToken;
            $user->two_factor_remember_expires_at = now()->addDays(30);
            
            $cookie = Cookie::make(
                'two_factor_remember',
                $rememberToken,
                60 * 24 * 30,
                '/',
                null,
                config('app.env') === 'production',
                true
            );
        }
        
        $user->save();

        session(['two_factor_verified' => true]);

        ActivityLogger::log(
            'auth.2fa.success',
            'Admin 2FA verified: ' . $user->email,
            \App\Models\User::class,
            $user->id
        );

        if ($request->expectsJson()) {
            $response = response()->json([
                'success' => true,
                'message' => 'Verification successful!',
                'redirect' => route('admin.dashboard')
            ]);
            return $cookie ? $response->withCookie($cookie) : $response;
        }

        $response = redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Two-factor authentication verified successfully!');

        return $cookie ? $response->withCookie($cookie) : $response;
    }

    /**
     * Resend the 2FA code (handles both AJAX and form submission).
     */
    public function resend(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return redirect()->route('dashboard');
        }

        // Rate limit resends (max 3 per 10 minutes)
        $resendKey = 'two_factor_resend_' . $user->id;
        $resendCount = cache()->get($resendKey, 0);
        
        if ($resendCount >= 3) {
            $message = 'Too many resend attempts. Please wait a few minutes.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 429);
            }
            return back()->withErrors(['code' => $message]);
        }
        
        cache()->put($resendKey, $resendCount + 1, now()->addMinutes(10));

        // Generate and send new code
        $user->generateTwoFactorCode();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'A new verification code has been sent to your email.',
                'expires_at' => $user->two_factor_expires_at->toIso8601String()
            ]);
        }

        return back()->with('success', 'A new verification code has been sent to your email.');
    }
}
