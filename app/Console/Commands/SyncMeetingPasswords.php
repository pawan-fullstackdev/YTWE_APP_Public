<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ZoomMeeting;
use App\Services\ZoomService;

class SyncMeetingPasswords extends Command
{
    protected $signature = 'zoom:sync-passwords {meeting_id?}';
    protected $description = 'Sync meeting passwords from Zoom API';

    public function handle(ZoomService $zoomService)
    {
        $meetingId = $this->argument('meeting_id');
        
        if ($meetingId) {
            $meetings = ZoomMeeting::where('meeting_id', $meetingId)->get();
        } else {
            $meetings = ZoomMeeting::all();
        }

        $this->info("Syncing passwords for {$meetings->count()} meeting(s)...");

        foreach ($meetings as $meeting) {
            try {
                $details = $zoomService->getMeetingDetails($meeting->meeting_id);
                
                if (isset($details['password'])) {
                    $meeting->password = $details['password'];
                    $meeting->save();
                    $this->info("✓ Updated password for: {$meeting->topic} (Password: {$details['password']})");
                } else {
                    $this->warn("✗ No password found for: {$meeting->topic}");
                }
            } catch (\Exception $e) {
                $this->error("✗ Failed for {$meeting->topic}: " . $e->getMessage());
            }
        }

        $this->info("\nDone!");
    }
}
