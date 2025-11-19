<?php

use Illuminate\Support\Facades\Route;
use App\Services\ZoomService;
use Illuminate\Support\Facades\Log;

Route::get('/debug/zoom/meetings', function () {
    try {
        $zoomService = app(ZoomService::class);
        
        // Test different meeting types
        $types = ['scheduled', 'live', 'upcoming', 'all'];
        $results = [];
        
        foreach ($types as $type) {
            try {
                $response = $zoomService->listMeetings($type);
                $results[$type] = [
                    'count' => count($response['meetings'] ?? []),
                    'meetings' => array_map(function($m) {
                        return [
                            'id' => $m['id'] ?? null,
                            'topic' => $m['topic'] ?? null,
                            'start_time' => $m['start_time'] ?? null,
                            'duration' => $m['duration'] ?? null,
                            'join_url' => $m['join_url'] ?? null,
                        ];
                    }, $response['meetings'] ?? [])
                ];
            } catch (\Exception $e) {
                $results[$type] = ['error' => $e->getMessage()];
            }
        }
        
        // Also check the database
        $dbMeetings = \App\Models\ZoomMeeting::all(['meeting_id', 'topic', 'start_time', 'duration']);
        
        return [
            'api_results' => $results,
            'database_meetings' => $dbMeetings,
            'database_count' => $dbMeetings->count(),
            'env' => [
                'zoom_client_id' => config('zoom.client_id'),
                'zoom_account_id' => config('zoom.account_id'),
                'zoom_api_url' => config('zoom.api.base_url'),
            ],
            'log_file' => 'storage/logs/laravel.log',
        ];
        
    } catch (\Exception $e) {
        return [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ];
    }
});
