<?php

namespace App\Http\Controllers;

use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ZoomWebhookController extends Controller
{
    /**
     * Handle incoming Zoom webhook events
     */
    public function handle(Request $request)
    {
        // Verify Zoom webhook signature (if configured)
        if (!$this->verifyWebhookSignature($request)) {
            Log::warning('Zoom Webhook: Invalid signature', [
                'ip' => $request->ip(),
            ]);
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $payload = $request->all();
        $event = $payload['event'] ?? null;

        Log::info('Zoom Webhook: Received event', ['event' => $event]);

        switch ($event) {
            case 'meeting.participant_joined':
                return $this->handleParticipantJoined($payload);

            case 'meeting.participant_left':
                return $this->handleParticipantLeft($payload);

            case 'meeting.started':
                return $this->handleMeetingStarted($payload);

            case 'meeting.ended':
                return $this->handleMeetingEnded($payload);

            case 'endpoint.url_validation':
                return $this->handleUrlValidation($payload);

            default:
                Log::debug('Zoom Webhook: Unhandled event', ['event' => $event]);
                return response()->json(['status' => 'ignored']);
        }
    }

    /**
     * Handle participant joined event
     */
    protected function handleParticipantJoined(array $payload)
    {
        $meetingId = $payload['payload']['object']['id'] ?? null;
        $participant = $payload['payload']['object']['participant'] ?? null;

        if (!$meetingId || !$participant) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        $email = $participant['email'] ?? null;
        $participantId = $participant['participant_uuid'] ?? $participant['id'] ?? null;
        $name = $participant['user_name'] ?? $participant['name'] ?? 'Unknown';

        Log::info('Zoom Webhook: Participant joined', [
            'meeting_id' => $meetingId,
            'email' => $email,
            'name' => $name,
        ]);

        // Validate participant is a registered user
        $registrant = ZoomMeetingRegistrant::where('meeting_id', $meetingId)
            ->where(function ($query) use ($email) {
                $query->where('email', $email)
                      ->orWhereHas('user', fn($q) => $q->where('email', $email));
            })
            ->first();

        if (!$registrant) {
            Log::warning('Zoom Webhook: Unregistered participant joined', [
                'meeting_id' => $meetingId,
                'email' => $email,
                'name' => $name,
            ]);
            
            // TODO: Implement auto-kick functionality via Zoom API if needed
            // $this->kickParticipant($meetingId, $participantId);
        }

        return response()->json(['status' => 'processed']);
    }

    /**
     * Handle participant left event
     */
    protected function handleParticipantLeft(array $payload)
    {
        $meetingId = $payload['payload']['object']['id'] ?? null;
        $participant = $payload['payload']['object']['participant'] ?? null;

        Log::info('Zoom Webhook: Participant left', [
            'meeting_id' => $meetingId,
            'email' => $participant['email'] ?? 'unknown',
        ]);

        return response()->json(['status' => 'processed']);
    }

    /**
     * Handle meeting started event
     */
    protected function handleMeetingStarted(array $payload)
    {
        $meetingId = $payload['payload']['object']['id'] ?? null;

        if ($meetingId) {
            ZoomMeeting::where('meeting_id', $meetingId)->update([
                'status' => 'live',
            ]);

            Log::info('Zoom Webhook: Meeting started', ['meeting_id' => $meetingId]);
        }

        return response()->json(['status' => 'processed']);
    }

    /**
     * Handle meeting ended event
     */
    protected function handleMeetingEnded(array $payload)
    {
        $meetingId = $payload['payload']['object']['id'] ?? null;

        if ($meetingId) {
            ZoomMeeting::where('meeting_id', $meetingId)->update([
                'status' => 'ended',
            ]);

            Log::info('Zoom Webhook: Meeting ended', ['meeting_id' => $meetingId]);
        }

        return response()->json(['status' => 'processed']);
    }

    /**
     * Handle Zoom URL validation challenge
     */
    protected function handleUrlValidation(array $payload)
    {
        $plainToken = $payload['payload']['plainToken'] ?? null;
        $secretToken = config('services.zoom.webhook_secret');

        if ($plainToken && $secretToken) {
            $encryptedToken = hash_hmac('sha256', $plainToken, $secretToken);
            
            return response()->json([
                'plainToken' => $plainToken,
                'encryptedToken' => $encryptedToken,
            ]);
        }

        return response()->json(['error' => 'Missing tokens'], 400);
    }

    /**
     * Verify Zoom webhook signature
     */
    protected function verifyWebhookSignature(Request $request): bool
    {
        $secretToken = config('services.zoom.webhook_secret');
        
        // Skip verification if no secret configured
        if (!$secretToken) {
            return true;
        }

        $signature = $request->header('x-zm-signature');
        $timestamp = $request->header('x-zm-request-timestamp');

        if (!$signature || !$timestamp) {
            return false;
        }

        $message = 'v0:' . $timestamp . ':' . $request->getContent();
        $expectedSignature = 'v0=' . hash_hmac('sha256', $message, $secretToken);

        return hash_equals($expectedSignature, $signature);
    }
}
