<?php

namespace App\Services;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\ZoomMeeting;
use App\Models\Recording;

class ZoomService
{
    protected $client;
    protected $clientId;
    protected $clientSecret;
    protected $accountId;
    protected $baseUrl;
    protected $authUrl;
    protected $timeout      = 30;
    protected $defaultHeaders = [
        'Content-Type' => 'application/json',
        'Accept'       => 'application/json',
    ];

    public function __construct()
    {
        $this->clientId     = config('zoom.client_id');
        $this->clientSecret = config('zoom.client_secret');
        $this->accountId    = config('zoom.account_id');
        $this->baseUrl      = rtrim(config('zoom.api.base_url', 'https://api.zoom.us/v2'), '/');
        $this->authUrl      = 'https://zoom.us/oauth/token';

        if (empty($this->clientId) || empty($this->clientSecret) || empty($this->accountId)) {
            Log::error('Zoom API credentials are not properly configured');
            // Prevent crash in CLI/Scheduler. Methods requiring client will verify again.
            return;
        }
    }

    /**
     * Initialize HTTP client with Bearer token
     */
    protected function initializeClient(?string $accessToken = null): void
    {
        $token = $accessToken ?? $this->getAccessToken();

        if (empty($token)) {
            throw new \RuntimeException('Failed to obtain Zoom access token');
        }

        $this->client = new Client([
            'base_uri'    => $this->baseUrl . '/',
            'headers'     => array_merge($this->defaultHeaders, [
                                'Authorization' => 'Bearer ' . $token,
                            ]),
            'verify'        => false, // disable SSL verify in local dev
            'http_errors'   => false,
            'timeout'       => $this->timeout,
            'connect_timeout' => $this->timeout,
        ]);
    }

    /**
     * Get or refresh Zoom OAuth access token
     */
    public function getAccessToken(): string
    {
        $cacheKey = 'zoom_access_token';
        if (Cache::has($cacheKey)) {
            $token = Cache::get($cacheKey);
            if (is_array($token) && !empty($token['access_token'])) {
                return $token['access_token'];
            }
        }

        Log::info('Requesting new Zoom access token...');

        $client = new Client([
            'base_uri' => 'https://zoom.us/',
            'headers'  => [
                'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
                'Content-Type'  => 'application/x-www-form-urlencoded',
            ],
            'http_errors' => false,
            'timeout'     => $this->timeout,
        ]);

        $response = $client->post('oauth/token', [
            'form_params' => [
                'grant_type' => 'account_credentials',
                'account_id' => $this->accountId,
            ],
        ]);

        $data = json_decode($response->getBody()->getContents(), true);
        if ($response->getStatusCode() !== 200 || empty($data['access_token'])) {
            throw new \RuntimeException('Failed to get Zoom access token: ' . json_encode($data));
        }

        $expiresIn = min(($data['expires_in'] ?? 3600) - 600, 3500);
        Cache::put($cacheKey, $data, now()->addSeconds($expiresIn));

        Log::info('??? Zoom access token fetched successfully', [
            'expires_in' => $expiresIn,
        ]);

        return $data['access_token'];
    }

    /**
     * Get Zoom User ID (cached)
     */
    public function getZoomUserId(): string
    {
        $cacheKey = 'zoom_primary_user_id';
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $this->initializeClient();
        $response = $this->client->get('users/me');
        $data = json_decode($response->getBody()->getContents(), true);

        if (!empty($data['id'])) {
            Cache::put($cacheKey, $data['id'], now()->addHours(6));
            return $data['id'];
        }

        throw new \RuntimeException('Unable to determine Zoom user ID.');
    }

    /**
     * Fetch a Zoom user by ID (default: "me").
     */
    public function getUser(string $userId = 'me'): array
    {
        $this->initializeClient();

        $response = $this->client->get('users/' . $userId);
        $data = json_decode($response->getBody()->getContents(), true);

        if ($response->getStatusCode() !== 200) {
            throw new \RuntimeException('Failed to fetch Zoom user: ' . json_encode($data));
        }

        return $data;
    }

    /**
     * List Zoom meetings
     */
    public function listMeetings(string $type = 'scheduled', ?string $nextPageToken = null, int $pageSize = 30): array
    {
        try {
            $this->initializeClient();
            $userId = $this->getZoomUserId();

            $query = [
                'type'      => $type,
                'page_size' => $pageSize,
            ];

            if ($nextPageToken) {
                $query['next_page_token'] = $nextPageToken;
            }

            $response = $this->client->get("users/{$userId}/meetings", ['query' => $query]);
            $data     = json_decode($response->getBody()->getContents(), true);

            if ($response->getStatusCode() !== 200) {
                throw new \RuntimeException('Failed to list meetings: ' . json_encode($data));
            }

            return $data;
        } catch (\Exception $e) {
            Log::error('ZoomService@listMeetings failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Create a secure Zoom meeting
     */
    public function createMeeting(array $data)
    {
        try {
            $userId = $this->getZoomUserId();
            $this->initializeClient();

            $timezone = 'Asia/Kolkata';
            $requiresRegistration = (bool) ($data['require_registration'] ?? false);

            $settings = [
                'host_video'             => true,
                'participant_video'      => true,
                'join_before_host'       => false,
                'waiting_room'           => false,
                'enforce_login'          => true,
                'meeting_authentication' => true,
                'allow_multiple_devices' => false,
                'mute_upon_entry'        => true,
                'auto_recording'         => $data['auto_recording'] ?? 'none',
            ];

            if ($requiresRegistration) {
                $settings['approval_type'] = 1; // manual approval keeps registration enabled
                $settings['registration_type'] = 1;
                $settings['registrants_email_notification'] = true;
            } else {
                $settings['approval_type'] = 2; // no registration required
                $settings['registrants_email_notification'] = false;
            }

            $payload = [
                'topic'   => $data['topic'] ?? 'Untitled Meeting',
                'type'    => 2,
                'start_time' => Carbon::parse($data['start_time'])
                                  ->setTimezone($timezone)
                                  ->format('Y-m-d\TH:i:s'),
                'duration' => (int)($data['duration'] ?? 60),
                'timezone' => $timezone,
                'agenda'   => $data['description'] ?? null,
                'settings' => $settings,
            ];

            $response = $this->client->post("users/{$userId}/meetings", ['json' => $payload]);
            $body     = json_decode($response->getBody()->getContents(), true);

            if ($response->getStatusCode() !== 201 || empty($body['id'])) {
                throw new \RuntimeException('Failed to create meeting: ' . json_encode($body));
            }

            Log::info('??? Zoom meeting created successfully', ['meeting_id' => $body['id']]);

            if (!empty($data['participants']) && is_array($data['participants'])) {
                foreach ($data['participants'] as $p) {
                    if (!empty($p['email'])) {
                        try {
                            $this->addRegistrant($body['id'], [
                                'email'      => $p['email'],
                                'first_name' => $p['name'] ?? 'User',
                            ]);
                        } catch (\Exception $e) {
                            Log::warning('Failed to register participant', [
                                'email' => $p['email'],
                                'error' => $e->getMessage(),
                            ]);
                        }
                    }
                }
            }

            return $body;
        } catch (\Exception $e) {
            Log::error('ZoomService@createMeeting failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Create a recurring Zoom meeting
     */
    public function createRecurringMeeting(array $data)
    {
        try {
            $userId = $this->getZoomUserId();
            $this->initializeClient();

            $timezone = 'Asia/Kolkata';
            $recurrenceType = $data['recurrence_type'] ?? 'daily';
            $requiresRegistration = (bool) ($data['require_registration'] ?? false);

            $startTimeInput = $data['start_time']
                ?? $data['start_time_iso']
                ?? $data['start_time_formatted']
                ?? null;

            if (!$startTimeInput) {
                Log::error('Recurring meeting payload missing start_time', ['payload' => $data]);
                throw new \InvalidArgumentException('Recurring meeting payload missing start_time.');
            }

            $inputTimezone = $data['timezone'] ?? config('app.timezone', 'UTC');
            $startTimeForZoom = Carbon::parse($startTimeInput, $inputTimezone)
                ->setTimezone($timezone)
                ->format('Y-m-d\TH:i:s');

            $recurrence = [
                'type' => $recurrenceType === 'daily' ? 1 : 2,
            ];

            if (!empty($data['end_date'])) {
                $recurrence['end_date_time'] = Carbon::parse($data['end_date'])
                    ->setTimezone($timezone)
                    ->format('Y-m-d\TH:i:s');
            } elseif (!empty($data['occurrences'])) {
                $recurrence['end_times'] = (int) $data['occurrences'];
            }

            if ($recurrenceType === 'weekly' && !empty($data['weekly_days'])) {
                $recurrence['weekly_days'] = $data['weekly_days'];
            }

            $settings = [
                'host_video'             => true,
                'participant_video'      => true,
                'join_before_host'       => false,
                'waiting_room'           => false,
                'enforce_login'          => true,
                'meeting_authentication' => true,
                'allow_multiple_devices' => false,
                'mute_upon_entry'        => true,
                'auto_recording'         => $data['auto_recording'] ?? 'none',
            ];

            if ($requiresRegistration) {
                $settings['approval_type'] = 1;
                $settings['registration_type'] = 1;
                $settings['registrants_email_notification'] = true;
            } else {
                $settings['approval_type'] = 2;
                $settings['registrants_email_notification'] = false;
            }

            $payload = [
                'topic'      => $data['topic'] ?? 'Untitled Recurring Meeting',
                'type'       => 8,
                'start_time' => $startTimeForZoom,
                'duration'   => (int) ($data['duration'] ?? 60),
                'timezone'   => $timezone,
                'agenda'     => $data['description'] ?? null,
                'recurrence' => $recurrence,
                'settings'   => $settings,
            ];

            $response = $this->client->post("users/{$userId}/meetings", ['json' => $payload]);
            $body     = json_decode($response->getBody()->getContents(), true);

            if ($response->getStatusCode() !== 201 || empty($body['id'])) {
                throw new \RuntimeException('Failed to create recurring meeting: ' . json_encode($body));
            }

            // Zoom sometimes omits start_time/timezone for recurring meetings; preserve what we sent.
            if (empty($body['start_time'])) {
                $body['start_time'] = $startTimeForZoom;
            }

            if (empty($body['timezone'])) {
                $body['timezone'] = $timezone;
            }

            if (!isset($body['duration'])) {
                $body['duration'] = (int) ($data['duration'] ?? 60);
            }

            Log::info('??? Recurring Zoom meeting created successfully', ['meeting_id' => $body['id']]);
            return $body;
        } catch (\Exception $e) {
            Log::error('ZoomService@createRecurringMeeting failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Add a registrant (participant) to a meeting
     */
    public function addRegistrant(string $meetingId, array $registrant)
    {
        $this->initializeClient();

        $response = $this->client->post("meetings/{$meetingId}/registrants", [
            'json' => [
                'email'      => $registrant['email'],
                'first_name' => $registrant['first_name'] ?? 'User',
                'last_name'  => $registrant['last_name'] ?? 'User',
            ],
        ]);

        $body = json_decode($response->getBody()->getContents(), true);

        if ($response->getStatusCode() !== 201) {
            throw new \RuntimeException('Failed to add registrant: ' . json_encode($body));
        }

        Log::info("??? Added registrant to meeting {$meetingId}", ['email' => $registrant['email']]);
        return $body;
    }

    public function approveRegistrant(string $meetingId, string $identifier): bool
    {
        $this->initializeClient();

        try {
            $payload = [];
            if (str_contains($identifier, '@')) {
                $payload['registrants'] = [['email' => $identifier]];
            } else {
                $payload['registrants'] = [['id' => $identifier]];
            }

            $response = $this->client->put("meetings/{$meetingId}/registrants/status", [
                'query' => ['action' => 'approve'],
                'json' => $payload,
            ]);

            if ($response->getStatusCode() !== 204) {
                Log::warning("Failed to approve registrant {$identifier} for meeting {$meetingId}", [
                    'status' => $response->getStatusCode(),
                    'body' => $response->getBody()->getContents()
                ]);
                return false;
            }

            Log::info("??? Approved registrant {$identifier} for meeting {$meetingId}");
            return true;
        } catch (\Exception $e) {
            Log::error('ZoomService@approveRegistrant failed', [
                'meeting_id' => $meetingId,
                'identifier' => $identifier,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function batchAddRegistrants(string $meetingId, array $registrants)
    {
        $this->initializeClient();
        
        // Chunk size 30 is generally safe for Zoom batch API
        $chunks = array_chunk($registrants, 30);
        $results = [];

        foreach ($chunks as $chunk) {
            try {
                // Determine payload format
                // batch_registrants endpoint expects array of objects
                $response = $this->client->post("meetings/{$meetingId}/batch_registrants", [
                    'json' => [
                        'registrants' => $chunk,
                        'auto_approve' => true, // Helper to attempt auto-approve if possible
                    ],
                ]);

                $body = json_decode($response->getBody()->getContents(), true);
                if (!empty($body['registrants'])) {
                    $results = array_merge($results, $body['registrants']);
                }
                
                // Slight delay to be nice to rate limits
                usleep(200000); // 200ms
                
            } catch (\Exception $e) {
                Log::error('ZoomService@batchAddRegistrants chunk failed', [
                    'meeting_id' => $meetingId,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $results;
    }

    public function removeRegistrant(string $meetingId, string $identifier): void
    {
        $this->initializeClient();

        try {
            if (str_contains($identifier, '@')) {
                $response = $this->client->put("meetings/{$meetingId}/registrants/status", [
                    'query' => ['action' => 'cancel'],
                    'json' => [
                        'registrants' => [[
                            'email' => $identifier,
                        ]],
                    ],
                ]);
            } else {
                $response = $this->client->delete("meetings/{$meetingId}/registrants/" . urlencode($identifier));
            }

            if (!in_array($response->getStatusCode(), [200, 204])) {
                throw new \RuntimeException('Zoom API responded with status ' . $response->getStatusCode());
            }

            Log::info("??? Removed registrant from meeting {$meetingId}", ['identifier' => $identifier]);
        } catch (\Exception $e) {
            Log::error('ZoomService@removeRegistrant failed', [
                'meeting_id' => $meetingId,
                'identifier' => $identifier,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Retrieve participants for a completed meeting, automatically handling UUID encoding and instances.
     */
    public function getMeetingParticipants(string $meetingUuidOrId, ?string $scheduledMeetingId = null, ?Carbon $meetingStart = null): array
    {
        $this->initializeClient();

        $candidates = array_filter(array_unique([
            trim($meetingUuidOrId),
            $scheduledMeetingId,
        ]));

        if ($scheduledMeetingId) {
            if ($resolved = $this->resolveMeetingUuidFromDetails($scheduledMeetingId)) {
                $candidates[] = $resolved;
            }

            if ($resolvedFromReports = $this->lookupMeetingUuidFromReports($scheduledMeetingId, $meetingStart)) {
                $candidates[] = $resolvedFromReports;
            }
        }

        $candidates = array_values(array_unique(array_filter($candidates)));

        $lastException = null;

        foreach ($candidates as $candidate) {
            try {
                return $this->fetchParticipantsByUuid($candidate);
            } catch (\RuntimeException $exception) {
                $lastException = $exception;
                Log::warning('Participant fetch failed, will attempt instances', [
                    'candidate' => $candidate,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        foreach ($candidates as $candidate) {
            foreach ($this->listMeetingInstances($candidate) as $instance) {
                $instanceUuid = $instance['uuid'] ?? null;

                if (!$instanceUuid) {
                    continue;
                }

                try {
                    return $this->fetchParticipantsByUuid($instanceUuid);
                } catch (\RuntimeException $exception) {
                    $lastException = $exception;
                    Log::warning('Instance participant fetch failed', [
                        'candidate' => $candidate,
                        'instance_uuid' => $instanceUuid,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        if ($lastException) {
            Log::error('??? ZoomService@getMeetingParticipants ultimately failed', [
                'meeting_identifier' => $meetingUuidOrId,
                'scheduled_meeting_id' => $scheduledMeetingId,
                'error' => $lastException->getMessage(),
            ]);

            throw $lastException;
        }

        return [];
    }

    protected function fetchParticipantsByUuid(string $uuid): array
    {
        $uuid = trim($uuid);

        if ($uuid === '') {
            throw new \RuntimeException('Meeting UUID is empty.');
        }

        $encodedOnce = rawurlencode($uuid);
        $encodedTwice = rawurlencode($encodedOnce);

        try {
            $response = $this->client->get('report/meetings/' . $encodedOnce . '/participants', [
                'query' => ['page_size' => 100],
            ]);

            if ($response->getStatusCode() === 200) {
                $body = json_decode($response->getBody()->getContents(), true);

                if (!empty($body['participants'])) {
                    Log::info('??? Retrieved participants from Reports API', [
                        'uuid' => $uuid,
                        'count' => count($body['participants'] ?? []),
                    ]);

                    return $body['participants'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('Reports API lookup failed, trying Past Meetings API', [
                'uuid' => $uuid,
                'error' => $e->getMessage(),
            ]);
        }

        $response = $this->client->get('past_meetings/' . $encodedTwice . '/participants', [
            'query' => ['page_size' => 100],
        ]);

        if ($response->getStatusCode() !== 200) {
            $body = json_decode($response->getBody()->getContents(), true);
            throw new \RuntimeException('Failed to fetch participants: ' . json_encode($body));
        }

        $body = json_decode($response->getBody()->getContents(), true);
        Log::info('??? Retrieved participants from Past Meetings API', [
            'uuid' => $uuid,
            'count' => count($body['participants'] ?? []),
        ]);

        return $body['participants'] ?? [];
    }

    protected function listMeetingInstances(string $uuid): array
    {
        try {
            $encodedTwice = rawurlencode(rawurlencode($uuid));
            $response = $this->client->get('past_meetings/' . $encodedTwice . '/instances');

            if ($response->getStatusCode() !== 200) {
                Log::warning('Unable to list meeting instances', [
                    'uuid' => $uuid,
                    'status' => $response->getStatusCode(),
                ]);
                return [];
            }

            $data = json_decode($response->getBody()->getContents(), true);
            $instances = $data['meetings'] ?? [];

            Log::info('Retrieved meeting instances', [
                'uuid' => $uuid,
                'instance_count' => count($instances),
            ]);

            return $instances;
        } catch (\Exception $e) {
            Log::warning('Listing meeting instances failed', [
                'uuid' => $uuid,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Delete a specific cloud recording file for a meeting in Zoom.
     */
    public function deleteRecording(string $meetingId, string $recordingId): bool
    {
        try {
            $this->initializeClient();

            $response = $this->client->delete('meetings/' . $meetingId . '/recordings/' . $recordingId, [
                'query' => ['action' => 'trash'],
            ]);

            if (!in_array($response->getStatusCode(), [200, 204], true)) {
                $body = json_decode($response->getBody()->getContents(), true);
                throw new \RuntimeException('Failed to delete recording: ' . json_encode($body));
            }

            Log::info('??????? Zoom recording deleted (moved to trash)', [
                'meeting_id' => $meetingId,
                'recording_id' => $recordingId,
                'status' => $response->getStatusCode(),
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('ZoomService@deleteRecording failed', [
                'meeting_id' => $meetingId,
                'recording_id' => $recordingId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Get list of registrants for a meeting
     */
    public function getRegistrants(string $meetingId): array
    {
        try {
            $this->initializeClient();
            $response = $this->client->get("meetings/{$meetingId}/registrants", [
                'query' => ['page_size' => 300],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if ($response->getStatusCode() !== 200) {
                throw new \RuntimeException('Failed to get registrants: ' . json_encode($data));
            }

            return $data['registrants'] ?? [];
        } catch (\Exception $e) {
            Log::error('ZoomService@getRegistrants failed', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Update existing meeting
     */
    public function updateMeeting(string $meetingId, array $data)
    {
        try {
            $this->initializeClient();

            $requiresRegistration = (bool) ($data['require_registration'] ?? false);
            $settings = [
                'auto_recording' => $data['auto_recording'] ?? 'none',
            ];

            if ($requiresRegistration) {
                $settings['approval_type'] = 1;
                $settings['registration_type'] = 1;
                $settings['registrants_email_notification'] = true;
            } else {
                $settings['approval_type'] = 2;
                $settings['registration_type'] = 2;
                $settings['registrants_email_notification'] = false;
            }

            $payload = [
                'topic'      => $data['topic'] ?? 'Updated Meeting',
                'start_time' => Carbon::parse($data['start_time'])
                                     ->setTimezone('Asia/Kolkata')
                                     ->format('Y-m-d\TH:i:s'),
                'duration'   => (int) ($data['duration'] ?? 60),
                'agenda'     => $data['description'] ?? null,
                'settings'   => $settings,
            ];

            if (($data['meeting_type'] ?? 'one-time') === 'recurring') {
                $payload['type'] = 8;
                $recurrence = [
                    'type' => ($data['recurrence_type'] ?? 'daily') === 'daily' ? 1 : 2,
                ];

                if (!empty($data['end_date'])) {
                    $recurrence['end_date_time'] = Carbon::parse($data['end_date'])
                        ->setTimezone('Asia/Kolkata')
                        ->format('Y-m-d\TH:i:s');
                } elseif (!empty($data['occurrences'])) {
                    $recurrence['end_times'] = (int) $data['occurrences'];
                }

                if (($data['recurrence_type'] ?? 'daily') === 'weekly' && !empty($data['weekly_days'])) {
                    $recurrence['weekly_days'] = $data['weekly_days'];
                }

                $payload['recurrence'] = $recurrence;
            }

            $response = $this->client->patch("meetings/{$meetingId}", ['json' => $payload]);

            if (!in_array($response->getStatusCode(), [204, 200])) {
                throw new \RuntimeException('Failed to update meeting: ' . $response->getBody()->getContents());
            }

            Log::info("??? Zoom meeting {$meetingId} updated successfully");
            return true;
        } catch (\Exception $e) {
            Log::error('ZoomService@updateMeeting failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
 * Delete a meeting
 */
public function deleteMeeting(string $meetingId)
{
    try {
        $this->initializeClient();
        $response = $this->client->delete("meetings/{$meetingId}");

        $statusCode = $response->getStatusCode();

        // Success - meeting deleted
        if ($statusCode === 204) {
            Log::info("??????? Zoom meeting {$meetingId} deleted successfully");
            return true;
        }

        // Meeting doesn't exist on Zoom (already deleted)
        if ($statusCode === 404) {
            $body = json_decode($response->getBody()->getContents(), true);
            
            // Error code 3001 means "Meeting does not exist"
            if (isset($body['code']) && $body['code'] === 3001) {
                Log::warning("Meeting {$meetingId} already deleted on Zoom (code 3001)");
                return true; // Treat as success - meeting is gone either way
            }
        }

        // Other errors
        throw new \RuntimeException('Failed to delete meeting: ' . $response->getBody()->getContents());
        
    } catch (\Exception $e) {
        Log::error('ZoomService@deleteMeeting failed', [
            'meeting_id' => $meetingId,
            'error' => $e->getMessage()
        ]);
        throw $e;
    }
}

    /**
     * Fetch meeting details by meeting ID
     */
    public function getMeetingDetails(string $meetingId): array
    {
        try {
            $this->initializeClient();
            $response = $this->client->get("meetings/{$meetingId}");
            $data = json_decode($response->getBody()->getContents(), true);

            if ($response->getStatusCode() !== 200) {
                throw new \RuntimeException('Failed to fetch meeting details: ' . json_encode($data));
            }

            return $data;
        } catch (\Exception $e) {
            Log::error('ZoomService@getMeetingDetails failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Get Zoom cloud recordings for a completed meeting without downloading files.
     *
     * Attempts to resolve the best identifier (UUID vs numeric meeting ID)
     * and then calls the appropriate Zoom recordings endpoint.
     */
    public function getCloudRecordingsForMeeting(string $primaryIdentifier, ?string $scheduledMeetingId = null, ?Carbon $meetingStart = null): array
    {
        try {
            $this->initializeClient();

            // Resolve a reliable UUID when possible
            $resolvedUuid = $this->resolveMeetingUuid($primaryIdentifier, $scheduledMeetingId, $meetingStart);

            // Prefer Past Meetings recordings endpoint using UUID
            if ($resolvedUuid) {
                $encodedOnce = rawurlencode($resolvedUuid);
                $encodedTwice = rawurlencode($encodedOnce);

                $response = $this->client->get('past_meetings/' . $encodedTwice . '/recordings');
                $body = json_decode($response->getBody()->getContents(), true);

                if ($response->getStatusCode() === 200 && !empty($body['recording_files'])) {
                    Log::info('??? Retrieved cloud recordings via past_meetings endpoint', [
                        'uuid' => $resolvedUuid,
                        'file_count' => count($body['recording_files'] ?? []),
                    ]);

                    return $body['recording_files'];
                }
            }

            // Fallback to meetings/{id}/recordings using numeric ID when available
            if ($scheduledMeetingId) {
                $response = $this->client->get('meetings/' . $scheduledMeetingId . '/recordings');
                $body = json_decode($response->getBody()->getContents(), true);

                if ($response->getStatusCode() === 200 && !empty($body['recording_files'])) {
                    Log::info('??? Retrieved cloud recordings via meetings endpoint', [
                        'meeting_id' => $scheduledMeetingId,
                        'file_count' => count($body['recording_files'] ?? []),
                    ]);

                    return $body['recording_files'];
                }
            }

            Log::info('No cloud recordings found for meeting', [
                'primary_identifier' => $primaryIdentifier,
                'scheduled_meeting_id' => $scheduledMeetingId,
            ]);

            return [];
        } catch (\Exception $e) {
            Log::error('ZoomService@getCloudRecordingsForMeeting failed', [
                'primary_identifier' => $primaryIdentifier,
                'scheduled_meeting_id' => $scheduledMeetingId,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    protected function resolveMeetingUuid(?string $primaryIdentifier, ?string $scheduledMeetingId, ?Carbon $meetingStart = null): ?string
    {
        if ($primaryIdentifier && !$this->isNumericMeetingId($primaryIdentifier)) {
            return $primaryIdentifier;
        }

        if (!$scheduledMeetingId) {
            return $primaryIdentifier;
        }

        try {
            $details = $this->getMeetingDetails($scheduledMeetingId);
            return $details['uuid'] ?? $primaryIdentifier;
        } catch (\Exception $e) {
            Log::warning('Unable to resolve meeting UUID from meeting ID', [
                'meeting_id' => $scheduledMeetingId,
                'error' => $e->getMessage(),
            ]);
        }

        $uuidFromReports = $this->lookupMeetingUuidFromReports($scheduledMeetingId, $meetingStart);
        if ($uuidFromReports) {
            return $uuidFromReports;
        }

        return $primaryIdentifier;
    }

    protected function isNumericMeetingId(string $identifier): bool
    {
        return (bool) preg_match('/^[0-9\-]+$/', $identifier);
    }

    protected function lookupMeetingUuidFromReports(string $meetingId, ?Carbon $meetingStart = null): ?string
    {
        try {
            $this->initializeClient();

            $from = $meetingStart ? $meetingStart->copy()->subDays(30) : now()->subDays(30);
            $to = $meetingStart ? $meetingStart->copy()->addDays(1) : now();

            $page = 1;
            do {
                $response = $this->client->get('report/users/me/meetings', [
                    'query' => [
                        'type' => 'past',
                        'from' => $from->format('Y-m-d'),
                        'to' => $to->format('Y-m-d'),
                        'page_size' => 300,
                        'page_number' => $page,
                    ],
                ]);

                if ($response->getStatusCode() !== 200) {
                    Log::warning('Failed to list meetings from reports API', [
                        'meeting_id' => $meetingId,
                        'status' => $response->getStatusCode(),
                    ]);
                    return null;
                }

                $data = json_decode($response->getBody()->getContents(), true);
                foreach ($data['meetings'] ?? [] as $meeting) {
                    if (($meeting['id'] ?? null) === $meetingId || ($meeting['uuid'] ?? null) === $meetingId) {
                        return $meeting['uuid'] ?? null;
                    }

                    if ($meetingStart && !empty($meeting['start_time'])) {
                        try {
                            $meetingStartApi = Carbon::parse($meeting['start_time']);
                            if (abs($meetingStartApi->diffInMinutes($meetingStart)) <= 5) {
                                return $meeting['uuid'] ?? null;
                            }
                        } catch (\Exception $parseException) {
                            // ignore parsing issues
                        }
                    }
                }

                $page++;
            } while (!empty($data['page_count']) && $page <= (int) $data['page_count']);
        } catch (\Exception $e) {
            Log::warning('Unable to determine meeting UUID from reports API', [
                'meeting_id' => $meetingId,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    protected function resolveMeetingUuidFromDetails(string $meetingId): ?string
    {
        try {
            $details = $this->getMeetingDetails($meetingId);
            return $details['uuid'] ?? null;
        } catch (\Exception $e) {
            Log::warning('Unable to resolve meeting UUID from details endpoint', [
                'meeting_id' => $meetingId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    protected function normalizeUuid(string $value): string
    {
        $normalized = strtr($value, '-_', '+/');
        $padding = strlen($normalized) % 4;
        if ($padding) {
            $normalized .= str_repeat('=', 4 - $padding);
        }

        $decoded = base64_decode($normalized, true);

        if ($decoded !== false && strlen($decoded) >= 8) {
            return $decoded;
        }

        return $value;
    }

    /**
     * Sync Zoom cloud recordings for a specific meeting into the local recordings table.
     */
    public function syncCloudRecordingsForMeeting(ZoomMeeting $meeting): void
    {
        $this->initializeClient();

        $primaryIdentifier = $meeting->meeting_uuid
            ?? $meeting->uuid
            ?? (string) $meeting->meeting_id;

        if (!$primaryIdentifier) {
            Log::warning('syncCloudRecordingsForMeeting: meeting has no identifier', [
                'zoom_meeting_id' => $meeting->id,
            ]);
            return;
        }

        $recordingFiles = $this->getCloudRecordingsForMeeting(
            $primaryIdentifier,
            (string) $meeting->meeting_id,
            $meeting->start_time instanceof Carbon ? $meeting->start_time : null
        );

        if (empty($recordingFiles)) {
            Log::info('No cloud recordings found for meeting', [
                'zoom_meeting_id' => $meeting->id,
                'meeting_id' => $meeting->meeting_id,
            ]);
            return;
        }

        foreach ($recordingFiles as $file) {
            $recordingId = $file['id'] ?? null;
            $playUrl     = $file['play_url'] ?? null;
            $recordedAt  = isset($file['recording_start'])
                ? Carbon::parse($file['recording_start'])
                : ($meeting->start_time instanceof Carbon ? $meeting->start_time : now());

            if (!$recordingId || !$playUrl) {
                continue;
            }

            $expiresAt = $recordedAt->copy()->addDays(7);

            Recording::updateOrCreate(
                [
                    'zoom_meeting_id'   => $meeting->id,
                    'zoom_recording_id' => $recordingId,
                ],
                [
                    'zoom_meeting_uuid' => $meeting->meeting_uuid ?? $meeting->uuid,
                    'topic'             => $meeting->topic,
                    'play_url'          => $playUrl,
                    'status'            => 'available',
                    'recorded_at'       => $recordedAt,
                    'expires_at'        => $expiresAt,
                ]
            );
        }

        Log::info('Synced Zoom cloud recordings for meeting', [
            'zoom_meeting_id' => $meeting->id,
            'meeting_id'      => $meeting->meeting_id,
            'recordings_count' => count($recordingFiles),
        ]);
    }

    /**
     * Delete a specific cloud recording for a meeting from Zoom and mark it deleted locally.
     */
    public function deleteCloudRecording(ZoomMeeting $meeting, Recording $recording): void
    {
        if ($recording->status === 'deleted') {
            return;
        }

        $this->deleteRecording((string) $meeting->meeting_id, (string) $recording->zoom_recording_id);

        $recording->status = 'deleted';
        $recording->save();

        Log::info('Deleted Zoom cloud recording', [
            'zoom_meeting_id'   => $meeting->id,
            'meeting_id'        => $meeting->meeting_id,
            'zoom_recording_id' => $recording->zoom_recording_id,
        ]);
    }
}

