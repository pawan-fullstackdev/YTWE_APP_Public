<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class LimitConcurrentSessions
{
    /**
     * Maximum allowed concurrent sessions per user
     */
    protected int $maxSessions = 2;

    /**
     * Handle an incoming request.
     * Tracks active sessions and limits concurrent logins.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $currentSessionId = Session::getId();
        $cacheKey = "user_sessions:{$user->id}";

        // Get all active sessions for this user
        $activeSessions = Cache::get($cacheKey, []);

        // Clean up expired sessions (older than session lifetime)
        $sessionLifetime = config('session.lifetime', 120) * 60; // Convert to seconds
        $now = time();
        $activeSessions = array_filter($activeSessions, function ($session) use ($now, $sessionLifetime) {
            return ($now - $session['last_activity']) < $sessionLifetime;
        });

        // Check if current session is already tracked
        $sessionExists = isset($activeSessions[$currentSessionId]);

        // Update current session's last activity
        $activeSessions[$currentSessionId] = [
            'last_activity' => $now,
            'ip' => $request->ip(),
            'user_agent' => substr($request->userAgent(), 0, 100),
        ];

        // If too many sessions, remove the oldest (except current)
        if (count($activeSessions) > $this->maxSessions) {
            // Sort by last_activity, oldest first
            uasort($activeSessions, fn($a, $b) => $a['last_activity'] <=> $b['last_activity']);

            // Remove oldest sessions until we're at the limit
            while (count($activeSessions) > $this->maxSessions) {
                $oldestKey = array_key_first($activeSessions);
                
                // Don't remove current session
                if ($oldestKey === $currentSessionId) {
                    break;
                }
                
                unset($activeSessions[$oldestKey]);
                
                // Log the forced logout
                \Log::info('Concurrent session limit exceeded, oldest session removed', [
                    'user_id' => $user->id,
                    'removed_session' => $oldestKey,
                    'current_session' => $currentSessionId,
                ]);
            }
        }

        // Save updated sessions to cache
        Cache::put($cacheKey, $activeSessions, $sessionLifetime);

        return $next($request);
    }
}
