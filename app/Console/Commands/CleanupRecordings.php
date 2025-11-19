<?php

namespace App\Console\Commands;

use App\Models\Recording;
use App\Services\ZoomService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanupRecordings extends Command
{
    protected $signature = 'recordings:cleanup';

    protected $description = 'Delete or mark as deleted Zoom recordings that have passed their expiry date';

    public function handle(ZoomService $zoomService): int
    {
        $now = Carbon::now();

        $this->info("Cleaning up expired recordings at {$now->toDateTimeString()}");

        $recordings = Recording::where('status', 'available')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->get();

        $deleted = 0;

        foreach ($recordings as $recording) {
            try {
                $meeting = $recording->meeting;

                if ($meeting) {
                    $zoomService->deleteCloudRecording($meeting, $recording);
                } else {
                    // If we cannot find the meeting, at least mark as deleted locally
                    $recording->update(['status' => 'deleted']);
                }

                $deleted++;
            } catch (\Throwable $e) {
                Log::error('Failed to delete cloud recording during cleanup', [
                    'recording_id' => $recording->id,
                    'zoom_meeting_id' => $recording->zoom_meeting_id,
                    'zoom_recording_id' => $recording->zoom_recording_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->info("Recordings cleaned up: {$deleted}");
        Log::info('recordings:cleanup completed', ['deleted' => $deleted]);

        return Command::SUCCESS;
    }
}
