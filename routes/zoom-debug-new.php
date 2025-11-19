<?php

use Illuminate\Support\Facades\Route;
use App\Services\ZoomMeetingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

Route::get('/debug/zoom/connection', function () {
    try {
        $service = new ZoomMeetingService();
        
        // Test 1: Get access token
        $token = $service->getAccessToken();
        
        // Test 2: Make a direct API call to list users
        $client = new \GuzzleHttp\Client([
            'base_uri' => 'https://api.zoom.us/v2/',
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'verify' => false,
            'http_errors' => false
        ]);
        
        // First, try to get the current user
        $userResponse = $client->get('users/me');
        $userData = json_decode($userResponse->getBody()->getContents(), true);
        
        // Then try to get meetings
        $meetingsResponse = $client->get('users/me/meetings', [
            'query' => [
                'type' => 'scheduled',
                'page_size' => 30,
                'from' => now()->subMonths(6)->format('Y-m-d'),
                'to' => now()->addMonths(6)->format('Y-m-d')
            ]
        ]);
        
        $meetingsData = json_decode($meetingsResponse->getBody()->getContents(), true);
        
        // Get database info
        $dbMeetings = DB::table('zoom_meetings')
            ->select('id', 'meeting_id', 'topic', 'start_time', 'status')
            ->orderBy('start_time', 'desc')
            ->limit(10)
            ->get();
        
        return response()->json([
            'user' => [
                'status' => $userResponse->getStatusCode(),
                'data' => $userData,
            ],
            'meetings' => [
                'status' => $meetingsResponse->getStatusCode(),
                'data' => $meetingsData,
            ],
            'database' => [
                'total_meetings' => DB::table('zoom_meetings')->count(),
                'recent_meetings' => $dbMeetings,
            ],
            'config' => [
                'client_id' => config('zoom.client_id') ? '***' . substr(config('zoom.client_id'), -4) : 'Not set',
                'account_id' => config('zoom.account_id') ? '***' . substr(config('zoom.account_id'), -4) : 'Not set',
                'api_url' => config('zoom.api.base_url'),
                'env' => app()->environment(),
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'file' => $e->getFile() . ':' . $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ], 500);
    }
});
