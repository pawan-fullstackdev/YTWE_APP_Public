<?php

namespace App\Services;

use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ZoomMeetingService
{
    protected $client;
    protected $clientId;
    protected $clientSecret;
    protected $accountId;
    protected $baseUrl;
    protected $authUrl;

    public function __construct()
    {
        $this->clientId = config('zoom.client_id');
        $this->clientSecret = config('zoom.client_secret');
        $this->accountId = config('zoom.account_id');
        $this->baseUrl = rtrim(config('zoom.api.base_url', 'https://api.zoom.us/v2'), '/');
        $this->authUrl = 'https://zoom.us/oauth/token';
        
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'verify' => app()->environment('production') ? true : false,
            'http_errors' => false,
            'timeout' => 30
        ]);
    }

    /**
     * Get access token from Zoom OAuth
     */
    public function getAccessToken()
    {
        $cacheKey = 'zoom_access_token';
        
        // Try to get token from cache first
        if (Cache::has($cacheKey)) {
            $token = Cache::get($cacheKey);
            if (is_array($token) && !empty($token['access_token'])) {
                return $token['access_token'];
            }
        }
        
        // If not in cache or invalid, fetch a new one
        $client = new Client([
            'verify' => app()->environment('production') ? true : false,
            'http_errors' => false
        ]);
        
        try {
            $response = $client->post($this->authUrl, [
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'grant_type' => 'account_credentials',
                    'account_id' => $this->accountId,
                ],
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);
            
            if ($statusCode !== 200 || !isset($data['access_token'])) {
                $errorMsg = $data['reason'] ?? $data['error'] ?? 'Unknown error';
                throw new \Exception("Failed to get Zoom access token. Status: {$statusCode}, Error: {$errorMsg}");
            }
            
            // Cache the token with some buffer time (5 minutes before expiry)
            $expiresIn = $data['expires_in'] ?? 3600;
            $cacheTime = max(60, $expiresIn - 300);
            
            Cache::put($cacheKey, $data, now()->addSeconds($cacheTime));
            
            return $data['access_token'];
            
        } catch (\Exception $e) {
            Log::error('Failed to get Zoom access token: ' . $e->getMessage());
            throw new \Exception('Failed to authenticate with Zoom API: ' . $e->getMessage());
        }
    }

    /**
     * List all meetings for the authenticated user
     */
    public function listMeetings($type = 'scheduled', $pageSize = 300, $nextPageToken = null)
    {
        try {
            $accessToken = $this->getAccessToken();
            
            $query = [
                'type' => $type,
                'page_size' => min($pageSize, 300),
                'from' => now()->subMonths(6)->format('Y-m-d'),
                'to' => now()->addMonths(6)->format('Y-m-d')
            ];
            
            if ($nextPageToken) {
                $query['next_page_token'] = $nextPageToken;
            }
            
            $response = $this->client->get('/users/me/meetings', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'query' => $query,
                'timeout' => 30
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);
            
            if ($statusCode !== 200) {
                $errorMsg = $data['message'] ?? 'Unknown error';
                throw new \Exception("API request failed with status {$statusCode}: {$errorMsg}");
            }
            
            // If there are more pages, fetch them recursively
            if (!empty($data['next_page_token'])) {
                $nextPage = $this->listMeetings($type, $pageSize, $data['next_page_token']);
                $data['meetings'] = array_merge($data['meetings'] ?? [], $nextPage['meetings'] ?? []);
            }
            
            return $data;
            
        } catch (\Exception $e) {
            Log::error('Failed to list Zoom meetings: ' . $e->getMessage());
            
            if (str_contains($e->getMessage(), '404') || str_contains($e->getMessage(), 'not found')) {
                return ['meetings' => []];
            }
            
            throw new \Exception('Failed to list meetings: ' . $e->getMessage());
        }
    }
}
