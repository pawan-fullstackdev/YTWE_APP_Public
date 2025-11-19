<?php

use Illuminate\Support\Facades\Route;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

Route::get('/test-zoom', function () {
    try {
        // Get Zoom service instance
        $zoomService = app('App\\Services\\ZoomService');
        
        // Get access token
        $accessToken = $zoomService->getAccessToken();
        
        // Create a new client for testing
        $client = new Client([
            'base_uri' => 'https://api.zoom.us/v2/',
            'verify' => false,
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
        
        // Test user endpoint
        $userResponse = $client->get('users/me');
        $userData = json_decode($userResponse->getBody(), true);
        
        // Test meetings endpoint
        $meetingsResponse = $client->get('users/me/meetings');
        $meetingsData = json_decode($meetingsResponse->getBody(), true);
        
        return [
            'user' => $userData,
            'meetings' => $meetingsData
        ];
        
    } catch (\Exception $e) {
        Log::error('Zoom API Test Error', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ];
    }
});
