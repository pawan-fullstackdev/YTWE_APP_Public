<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminTwoFactor
{
    /**
     * Handle an incoming request.
     * Checks if admin user needs to complete 2FA verification.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Only apply to admin users
        if (!$user || $user->role !== 'admin') {
            return $next($request);
        }

        // Check for "remember this device" token
        $rememberToken = $request->cookie('two_factor_remember');
        if ($rememberToken && $user->two_factor_remember_token === $rememberToken) {
            // Check if remember token is still valid (30 days)
            if ($user->two_factor_remember_expires_at && $user->two_factor_remember_expires_at->isFuture()) {
                return $next($request);
            }
        }

        // Check if 2FA is pending
        if (session('two_factor_verified') !== true) {
            // If there's a pending code and it hasn't expired, redirect to verify
            if ($user->two_factor_code && $user->two_factor_expires_at && $user->two_factor_expires_at->isFuture()) {
                return redirect()->route('two-factor.show');
            }
            
            // Generate new code and redirect
            $user->generateTwoFactorCode();
            return redirect()->route('two-factor.show');
        }

        return $next($request);
    }
}
