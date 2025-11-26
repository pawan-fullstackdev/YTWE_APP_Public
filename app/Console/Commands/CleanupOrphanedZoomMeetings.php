<?php

namespace App\Console\Commands;

use App\Models\ZoomMeeting;
use Illuminate\Console\Command;

class CleanupOrphanedZoomMeetings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zoom:cleanup-orphaned
                            {--days=30 : Number of days after which to permanently delete soft-deleted meetings}
                            {--dry-run : Show what would be deleted without actually deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permanently delete Zoom meetings that were soft-deleted more than X days ago';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $days = $this->option('days');
        $dryRun = $this->option('dry-run');
        
        $this->info("🔍 Searching for orphaned Zoom meetings deleted more than {$days} days ago...");
        
        // Find meetings to delete
        $query = ZoomMeeting::onlyTrashed()
            ->where('sync_status', 'deleted_on_zoom')
            ->where('deleted_at', '<', now()->subDays($days));
        
        $count = $query->count();
        
        if ($count === 0) {
            $this->info('✅ No orphaned meetings found.');
            return Command::SUCCESS;
        }
        
        if ($dryRun) {
            $this->warn("🔍 DRY RUN: Would permanently delete {$count} meeting(s):");
            $meetings = $query->get();
            foreach ($meetings as $meeting) {
                $this->line("  - {$meeting->topic} (ID: {$meeting->meeting_id}, deleted: {$meeting->deleted_at->diffForHumans()})");
            }
            $this->info('Run without --dry-run to actually delete these meetings.');
            return Command::SUCCESS;
        }
        
        // Confirm deletion
        if (!$this->confirm("Are you sure you want to permanently delete {$count} meeting(s)?", true)) {
            $this->info('Operation cancelled.');
            return Command::SUCCESS;
        }
        
        // Permanently delete
        $deleted = $query->forceDelete();
        
        $this->info("✅ Successfully deleted {$deleted} orphaned meeting(s).");
        
        return Command::SUCCESS;
    }
}
