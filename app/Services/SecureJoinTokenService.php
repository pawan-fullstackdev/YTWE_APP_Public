<?php

namespace App\Services;

use App\Models\User;
use App\Models\ZoomMeetingRegistrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SecureJoinTokenService
{
    /**
     * Token validity duration in minutes
     */
    protected int $tokenValidityMinutes = 30;

    /**
     * Generate a secure signed URL token for meeting join
     */
    public function generateToken(User $user, array|ZoomMeetingRegistrant $registrant, ?string $deviceHash = null): string
    {
        $token = Str::random(64);
        $expiresAt = now()->addMinutes($this->tokenValidityMinutes);

        // Store token in registrant record
        $registrant->update([
            'join_token' => $token,
            'token_expires_at' => $expiresAt,
            'device_hash' => $deviceHash,
        ]);

        return $token;
    }

    /**
     * Generate a signed URL for secure meeting join
     */
    public function generateSecureJoinUrl(User $user, array|ZoomMeetingRegistrant $registrant, Request $request = null): string
    {
        $deviceHash = $request ? $this->generateDeviceHash($request) : null;
        $token = $this->generateToken($user, $registrant, $deviceHash);

        return route('meeting.secure-join', ['token' => $token]);
    }

    /**
     * Validate token and return registrant if valid
     */
    public function validateToken(string $token, Request $request): ?ZoomMeetingRegistrant
    {
        $registrant = ZoomMeetingRegistrant::where('join_token', $token)->first();

        if (!$registrant) {
            Log::warning('Secure Join: Invalid token attempted', ['token' => substr($token, 0, 10) . '...']);
            return null;
        }

        // Check if token expired
        if ($registrant->token_expires_at && $registrant->token_expires_at->isPast()) {
            Log::warning('Secure Join: Expired token', ['registrant_id' => $registrant->id]);
            return null;
        }

        // Check if already joined (prevent replay)
        if ($registrant->joined_at) {
            Log::warning('Secure Join: Replay attack detected - already joined', [
                'registrant_id' => $registrant->id,
                'original_join' => $registrant->joined_at,
            ]);
            return null;
        }

        return $registrant;
    }

    /**
     * Mark registrant as joined with security metadata
     */
    public function markAsJoined(ZoomMeetingRegistrant $registrant, Request $request): void
    {
        $registrant->update([
            'joined_at' => now(),
            'ip_address' => $request->ip(),
            'device_hash' => $this->generateDeviceHash($request),
        ]);

        Log::info('Secure Join: User joined meeting', [
            'registrant_id' => $registrant->id,
            'user_id' => $registrant->user_id,
            'meeting_id' => $registrant->meeting_id,
            'ip' => $request->ip(),
        ]);
    }

    /**
     * Generate device hash from request headers
     */
    public function generateDeviceHash(Request $request): string
    {
        $fingerprint = implode('|', [
            $request->userAgent(),
            $request->header('Accept-Language', ''),
            $request->header('Accept-Encoding', ''),
        ]);

        return hash('sha256', $fingerprint);
    }

    /**
     * Validate device hash matches (optional strict mode)
     */
    public function validateDeviceHash(ZoomMeetingRegistrant $registrant, Request $request): bool
    {
        if (!$registrant->device_hash) {
            return true; // No device hash stored, skip check
        }

        $currentHash = $this->generateDeviceHash($request);
        return hash_equals($registrant->device_hash, $currentHash);
    }

    /**
     * Check if meeting is within joinable time window
     */
    public function isWithinTimeWindow(ZoomMeetingRegistrant $registrant, int $minutesBefore = 15, int $minutesAfter = 60): bool
    {
        $meeting = $registrant->meeting;
        
        if (!$meeting || !$meeting->start_time) {
            return true; // If no start time, allow join
        }

        $now = now();
        $windowStart = $meeting->start_time->copy()->subMinutes($minutesBefore);
        $windowEnd = $meeting->start_time->copy()->addMinutes($meeting->duration ?? 60)->addMinutes($minutesAfter);

        return $now->between($windowStart, $windowEnd);
    }
}
