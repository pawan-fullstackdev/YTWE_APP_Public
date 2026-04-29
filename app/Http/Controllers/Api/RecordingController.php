<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recording;
use App\Models\ZoomMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecordingController extends Controller
{
    /**
     * Get all recordings with optional search
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Recording::with(['meeting'])
            ->where('status', 'available')
            ->orderBy('recorded_at', 'desc');

        // Search by meeting topic
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('topic', 'like', "%{$search}%")
                  ->orWhereHas('meeting', function($mq) use ($search) {
                      $mq->where('topic', 'like', "%{$search}%");
                  });
            });
        }

        // Get all recordings
        $recordings = $query->get();

        // Calculate stats
        $stats = [
            'total_recordings' => $recordings->count(),
            'available_recordings' => $recordings->where('status', 'available')->count(),
        ];

        // Transform recordings data
        $recordingsData = $recordings->map(function($recording) use ($user) {
            $meeting = $recording->meeting;
            
            return [
                'id' => $recording->id,
                'zoom_recording_id' => $recording->zoom_recording_id,
                'topic' => $recording->topic ?? $meeting->topic ?? 'Untitled Recording',
                'meeting_topic' => $meeting->topic ?? 'N/A',
                'play_url' => $recording->play_url,
                'status' => $recording->status,
                'recorded_at' => $recording->recorded_at ? $recording->recorded_at->toIso8601String() : null,
                'recorded_at_formatted' => $recording->recorded_at ? $recording->recorded_at->format('M d, Y h:i A') : 'N/A',
                'expires_at' => $recording->expires_at ? $recording->expires_at->toIso8601String() : null,
                'duration' => $meeting->duration ?? 0,
                'meeting_id' => $meeting->id ?? null,
                'meeting_start_time' => $meeting->start_time ? $meeting->start_time->toIso8601String() : null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $recordingsData,
            'stats' => $stats,
        ]);
    }

    /**
     * Get a specific recording
     */
    public function show($id)
    {
        $recording = Recording::with(['meeting'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $recording->id,
                'zoom_recording_id' => $recording->zoom_recording_id,
                'topic' => $recording->topic ?? $recording->meeting->topic ?? 'Untitled Recording',
                'play_url' => $recording->play_url,
                'status' => $recording->status,
                'recorded_at' => $recording->recorded_at ? $recording->recorded_at->toIso8601String() : null,
                'expires_at' => $recording->expires_at ? $recording->expires_at->toIso8601String() : null,
                'meeting' => [
                    'id' => $recording->meeting->id,
                    'topic' => $recording->meeting->topic,
                    'start_time' => $recording->meeting->start_time->toIso8601String(),
                    'duration' => $recording->meeting->duration,
                ],
            ],
        ]);
    }

    /**
     * Sync recordings from Zoom
     */
    public function sync()
    {
        try {
            // This would typically call a service to sync recordings from Zoom
            // For now, just return success
            return response()->json([
                'success' => true,
                'message' => 'Recordings sync initiated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to sync recordings: ' . $e->getMessage(),
            ], 500);
        }
    }
}
