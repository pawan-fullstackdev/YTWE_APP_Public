<?php

namespace App\Console\Commands;

use App\Models\ZoomMeeting;
use App\Services\ZoomService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncZoomMeetings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zoom:sync-meetings {--type=scheduled} {--page-size=300} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync scheduled meetings from Zoom to local database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(ZoomService $zoomService)
    {
        $this->info('Starting Zoom meeting sync...');

        try {
            // Fetch scheduled meetings
            $response = $zoomService->listMeetings('scheduled', null, 300);
            $meetings = $response['meetings'] ?? [];

            $this->info('Found ' . count($meetings) . ' scheduled meetings on Zoom.');

            $count = 0;
            foreach ($meetings as $zoomData) {
                // Map Zoom data to DB columns
                // Note: Adjust fields based on your actual ZoomMeeting model
                ZoomMeeting::updateOrCreate(
                    ['meeting_id' => (string) $zoomData['id']], // Use string ID as unique key
                    [
                        'topic' => $zoomData['topic'] ?? 'Untitled',
                        'start_time' => isset($zoomData['start_time']) ? Carbon::parse($zoomData['start_time']) : null,
                        'duration' => $zoomData['duration'] ?? 60,
                        'timezone' => $zoomData['timezone'] ?? config('app.timezone'),
                        'join_url' => $zoomData['join_url'] ?? null,
                        'uuid' => $zoomData['uuid'] ?? null,
                        // Add other fields if your model has them, e.g., password, agenda
                    ]
                );
                $count++;
            }

            $this->info("Successfully synced {$count} meetings.");
            Log::info('zoom:sync-meetings completed', ['count' => $count]);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('Failed to sync meetings: ' . $e->getMessage());
            Log::error('zoom:sync-meetings failed', ['error' => $e->getMessage()]);
            return Command::FAILURE;
        }
    }
}
