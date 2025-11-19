<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EnsureActiveSubscription
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return $next($request);
        }

        $hasActiveSubscription = $user->subscriptions()
            ->active()
            ->where('remaining_sessions', '>', 0)
            ->exists();

        if ($hasActiveSubscription) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'An active subscription is required to access this resource.',
            ], 402);
        }

        return redirect()
            ->route('user.subscription')
            ->with('error', 'You need an active subscription to access that section.');
    }
}
