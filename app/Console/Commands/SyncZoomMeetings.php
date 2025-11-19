<?php

namespace App\Console\Commands;

use App\Models\ZoomMeeting;
use App\Services\ZoomService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class SyncZoomMeetings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zoom:sync-meetings
                            {--type=scheduled : Meeting type to sync (scheduled, upcoming, live, ended, all)}
                            {--page-size=100 : Number of records per API call (max 300)}
                            {--force : Force a refresh even if data appears current}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronise Zoom meetings from the Zoom API into the local database';

    /** @var ZoomService */
    protected $zoomService;

    /**
     * Execute the console command.
     */
    public function handle(ZoomService $zoomService): int
    {
        $this->zoomService = $zoomService;

        $type = $this->option('type') ?? 'scheduled';
        $pageSize = (int) $this->option('page-size');
        $force = (bool) $this->option('force');
        $pageSize = max(1, min($pageSize, 300));

        $this->info("Starting Zoom meeting sync ({$type}) with page size {$pageSize}" . ($force ? ' [force]' : ''));
        Log::info('zoom:sync-meetings started', ['type' => $type, 'page_size' => $pageSize, 'force' => $force]);

        $nextPageToken = null;
        $synced = 0;

        do {
            $response = $this->zoomService->listMeetings($type, $nextPageToken, $pageSize);
            $meetings = Arr::get($response, 'meetings', []);
            $nextPageToken = Arr::get($response, 'next_page_token');

            foreach ($meetings as $meeting) {
                $this->syncMeetingRecord($meeting, $force);
                $synced++;
            }

        } while (!empty($nextPageToken));

        $this->info("Zoom meeting sync complete. Total records processed: {$synced}");
        Log::info('zoom:sync-meetings completed', ['type' => $type, 'synced' => $synced]);

        return Command::SUCCESS;
    }

    /**
     * Create or update a local meeting record from Zoom data.
     */
    protected function syncMeetingRecord(array $data): void
    {
        $meetingId = $data['id'] ?? null;

        if (!$meetingId) {
            Log::warning('Encountered Zoom meeting without an id, skipping', ['data' => $data]);
            return;
        }

        $startTime = null;
        if (!empty($data['start_time'])) {
            try {
                $startTime = Carbon::parse($data['start_time']);
            } catch (\Exception $e) {
                Log::warning('Failed to parse Zoom meeting start_time', [
                    'meeting_id' => $meetingId,
                    'start_time' => $data['start_time'],
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $existing = ZoomMeeting::where('meeting_id', (string) $meetingId)->first();
        $existingSettings = $existing ? ($existing->settings ?? []) : [];

        $incomingSettings = $data['settings'] ?? null;
        if (!is_array($incomingSettings) || empty($incomingSettings)) {
            // Try to fetch full meeting details (including settings) from Zoom
            try {
                $details = $this->zoomService->getMeetingDetails((string) $meetingId);
                if (is_array($details['settings'] ?? null) && !empty($details['settings'])) {
                    $incomingSettings = $details['settings'];
                }
            } catch (\Throwable $e) {
                Log::warning('Failed to fetch meeting details for settings merge', [
                    'meeting_id' => $meetingId,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (is_array($incomingSettings) && !empty($incomingSettings)) {
            $settings = array_merge($existingSettings, $incomingSettings);
        } else {
            // Preserve existing settings (including auto_recording) if Zoom payload has none
            $settings = $existingSettings;
        }

        $payload = [
            'uuid' => $data['uuid'] ?? null,
            'topic' => $data['topic'] ?? 'Untitled Meeting',
            'description' => $data['agenda'] ?? null,
            'start_time' => $startTime,
            'duration' => $data['duration'] ?? null,
            'join_url' => $data['join_url'] ?? null,
            'start_url' => $data['start_url'] ?? null,
            'status' => $data['status'] ?? 'scheduled',
            'settings' => $settings,
            'meeting_type' => $this->mapMeetingType($data['type'] ?? null),
            'recurrence_pattern' => $data['recurrence'] ?? null,
        ];

        ZoomMeeting::updateOrCreate(
            ['meeting_id' => (string) $meetingId],
            $payload
        );
    }

    protected function mapMeetingType(?int $zoomType): string
    {
        // Zoom types: 1=instant, 2=scheduled, 3=recurring no fixed time, 8=recurring fixed time
        return match ($zoomType) {
            3, 8 => 'recurring',
            default => 'one-time',
        };
    }
}
