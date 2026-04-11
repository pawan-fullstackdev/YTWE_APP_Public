<?php

namespace App\Http\Controllers;

use App\Models\ZoomMeetingRegistrant;
use App\Services\SecureJoinTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class JoinGatewayController extends Controller
{
    protected SecureJoinTokenService $tokenService;

    public function __construct(SecureJoinTokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    /**
     * Handle secure meeting join request
     * 
     * Validation Stack:
     * 1. User authenticated
     * 2. Token valid & not expired
     * 3. Token user == logged-in user
     * 4. Active subscription with sessions
     * 5. Session time window
     * 6. Not already joined
     * 7. Device & IP match (optional)
     */
    public function handle(Request $request, string $token)
    {
        // 1. User authenticated (Redirect to login if not)
        $user = Auth::user();
        
        if (!$user) {
            // Redirect to login with return URL
            return redirect()->route('login', ['returnUrl' => url()->current()]);
        }

        // 2. Token valid & not expired + 6. Not already joined
        $registrant = $this->tokenService->validateToken($token, $request);
        
        if (!$registrant) {
            return $this->denyAccess('Invalid or expired join link. Please request a new invitation.', 403);
        }

        // 3. Token user == logged-in user
        if ($registrant->user_id && $registrant->user_id !== $user->id) {
            Log::warning('Join Gateway: User mismatch', [
                'token_user' => $registrant->user_id,
                'logged_in_user' => $user->id,
            ]);
            return $this->denyAccess('This join link belongs to a different account. Please log in with the correct account.', 403);
        }

        // Also verify email matches
        if ($registrant->email && strtolower($registrant->email) !== strtolower($user->email)) {
            Log::warning('Join Gateway: Email mismatch', [
                'registrant_email' => $registrant->email,
                'user_email' => $user->email,
            ]);
            return $this->denyAccess('This join link was sent to a different email address.', 403);
        }

        // 4. Active subscription with sessions
        $hasActiveSubscription = $user->subscriptions()
            ->active()
            ->where('remaining_sessions', '>', 0)
            ->exists();

        // Allow admins and instructors to bypass subscription check
        $isPrivileged = in_array($user->role, ['admin', 'instructor']);

        if (!$hasActiveSubscription && !$isPrivileged) {
            Log::info('Join Gateway: No active subscription', ['user_id' => $user->id]);
            return $this->denyAccess('You need an active subscription with available sessions to join this class.', 402);
        }

        // 5. Session time window
        if (!$this->tokenService->isWithinTimeWindow($registrant)) {
            Log::info('Join Gateway: Outside time window', [
                'registrant_id' => $registrant->id,
                'meeting_start' => $registrant->meeting?->start_time,
            ]);
            return $this->denyAccess('This class is not currently available to join. Please check the schedule.', 403);
        }

        // 7. Device hash validation (optional - log mismatch but don't block)
        if (!$this->tokenService->validateDeviceHash($registrant, $request)) {
            Log::warning('Join Gateway: Device mismatch detected', [
                'registrant_id' => $registrant->id,
                'user_id' => $user->id,
            ]);
            // Note: Not blocking, just logging for security audit
        }

        // All validations passed - Mark as joined
        $this->tokenService->markAsJoined($registrant, $request);

        // Determine the best join URL
        $joinUrl = $registrant->personalized_join_url 
            ?? $registrant->join_url 
            ?? $registrant->meeting?->join_url;

        if (!$joinUrl) {
            Log::error('Join Gateway: No join URL available', ['registrant_id' => $registrant->id]);
            return $this->denyAccess('Meeting link is not available. Please contact support.', 500);
        }

        Log::info('Join Gateway: Successful join redirect', [
            'user_id' => $user->id,
            'meeting_id' => $registrant->meeting_id,
        ]);

        return redirect()->away($joinUrl);
    }

    /**
     * Deny access with appropriate response
     */
    protected function denyAccess(string $message, int $status = 403)
    {
        if (request()->expectsJson()) {
            return response()->json([
                'error' => $message,
                'status' => $status,
            ], $status);
        }

        return response()->view('errors.meeting-access-denied', [
            'message' => $message,
            'status' => $status,
        ], $status);
    }
}
