<?php

namespace App\Console\Commands;

use App\Models\ZoomMeeting;
use App\Services\ZoomService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncZoomRecordings extends Command
{
    protected $signature = 'zoom:sync-recordings {--days=7 : How many days back to look for meetings to sync recordings for}';

    protected $description = 'Synchronise Zoom cloud recordings for recent meetings into the local recordings table';

    public function handle(ZoomService $zoomService): int
    {
        $days = (int) $this->option('days');
        $days = max(1, min($days, 30));

        $cutoff = Carbon::now()->subDays($days);

        $this->info("Syncing Zoom recordings for meetings since {$cutoff->toDateTimeString()}");
        Log::info('zoom:sync-recordings started', ['cutoff' => $cutoff->toDateTimeString()]);

        $meetings = ZoomMeeting::whereNotNull('start_time')
            ->where('start_time', '>=', $cutoff)
            ->where('start_time', '<=', Carbon::now())
            ->orderBy('start_time', 'desc')
            ->get();

        $count = 0;

        foreach ($meetings as $meeting) {
            try {
                $zoomService->syncCloudRecordingsForMeeting($meeting);
                $count++;
            } catch (\Throwable $e) {
                Log::error('Failed to sync recordings for meeting', [
                    'zoom_meeting_id' => $meeting->id,
                    'meeting_id' => $meeting->meeting_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->info("Recording sync finished. Meetings processed: {$count}");
        Log::info('zoom:sync-recordings completed', ['processed' => $count]);

        return Command::SUCCESS;
    }
}
