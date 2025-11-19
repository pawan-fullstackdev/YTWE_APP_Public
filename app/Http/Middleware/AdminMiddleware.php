<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        // ✅ SECURITY ENABLED - Check if user is admin
        if (!Auth::check()) {
            \Log::warning('Unauthenticated admin access attempt', [
                'ip' => $request->ip(),
                'path' => $request->path(),
                'user_agent' => $request->userAgent(),
                'is_ajax' => $request->ajax()
            ]);
            
            // Return JSON for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => true, 'message' => 'Unauthenticated'], 401);
            }
            
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }

        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        
        \Log::info('Admin access check', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'is_admin' => $isAdmin,
            'path' => $request->path(),
            'is_ajax' => $request->ajax()
        ]);

        if (!$isAdmin) {
            \Log::warning('⚠️ UNAUTHORIZED admin access attempt blocked', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'path' => $request->path(),
                'ip' => $request->ip()
            ]);
            
            // Return JSON for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => true, 'message' => 'Access Denied: Admin privileges required'], 403);
            }
            
            return redirect()->route('user.dashboard')->with('error', '⛔ Access Denied: Admin privileges required.');
        }

        return $next($request);
    }
}
