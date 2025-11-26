<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Meeting invitation & reminder pipeline
        // Send invitations 6 hours before the meeting (checked hourly)
        $schedule->command('meetings:send-invitations --hours=6')
            ->hourly()
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/meeting_invitations.log'));

        // Send reminders 1 hour before the meeting
        $schedule->command('meetings:send-reminders --hours=1')
            ->hourly()
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/meeting_reminders_1h.log'));

        // Subscription notifications / lifecycle
        $schedule->command('subscriptions:send-notifications')
            ->dailyAt('10:00')
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/subscription_notifications.log'));

        $schedule->command('subscriptions:activate-queued')
            ->hourly()
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/subscription_activation.log'));

        // Zoom meetings & recordings sync
        $schedule->command('zoom:sync-meetings --type=scheduled --page-size=100 --force')
            ->everyTenMinutes()
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/zoom_meetings_sync.log'));

        // Sync recent recordings for meetings in the last 7 days
        $schedule->command('zoom:sync-recordings --days=7')
            ->hourly()
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/zoom_recordings_sync.log'));

        // Recording access expiry & cleanup
        $schedule->command('recordings:expire-access')
            ->everyFiveMinutes()
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/recording_access_expiry.log'));

        $schedule->command('recordings:cleanup')
            ->dailyAt('03:00')
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/recordings_cleanup.log'));

        // Cleanup orphaned Zoom meetings (soft-deleted more than 30 days ago)
        $schedule->command('zoom:cleanup-orphaned --days=30')
            ->dailyAt('02:00')
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/zoom_cleanup.log'));

        // Automated database backup - daily at 1 AM with email notification
        $schedule->command('db:backup --notify')
            ->dailyAt('01:00')
            ->timezone('Asia/Kolkata')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/database_backup.log'))
            ->onSuccess(function () {
                \Log::info('Database backup completed successfully');
            })
            ->onFailure(function () {
                \Log::error('Database backup failed!');
            });
    }
    protected $commands = [
        \App\Console\Commands\ActivateQueuedSubscriptions::class,
        \App\Console\Commands\SyncZoomMeetings::class,
        \App\Console\Commands\SyncZoomRecordings::class,
        \App\Console\Commands\ExpireRecordingAccesses::class,
        \App\Console\Commands\CleanupRecordings::class,
        \App\Console\Commands\CleanupOrphanedZoomMeetings::class,
    ];

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
