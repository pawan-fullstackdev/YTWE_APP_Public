<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use App\Services\ZoomService;
use App\Notifications\MeetingInvitationNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AutoRegisterSubscribers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zoom:auto-register-subscribers {--days=7 : Number of days to look ahead}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto-register valid subscribers to upcoming Zoom meetings';

    protected $zoomService;

    public function __construct(ZoomService $zoomService)
    {
        parent::__construct();
        $this->zoomService = $zoomService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $days = $this->option('days');
        $this->info("🔄 Auto-registering subscribers for meetings in next {$days} days...");

        // Get upcoming meetings
        $upcomingMeetings = ZoomMeeting::where('start_time', '>=', now())
            ->where('start_time', '<=', now()->addDays($days))
            ->where('status', 'scheduled')
            ->get();

        if ($upcomingMeetings->isEmpty()) {
            $this->info('No upcoming meetings found.');
            return Command::SUCCESS;
        }

        $totalRegistered = 0;
        $totalUnregistered = 0;

        foreach ($upcomingMeetings as $meeting) {
            $this->info("Processing meeting: {$meeting->topic}");

            $validSubscribers = ZoomMeeting::getValidSubscribers();

            $registrants = ZoomMeetingRegistrant::where('zoom_meeting_id', $meeting->id)->get();
            $alreadyRegisteredEmails = $registrants->pluck('email')->toArray();

            $validEmails = $validSubscribers->pluck('email')->toArray();

            $toRegister = $validSubscribers->whereNotIn('email', $alreadyRegisteredEmails);
            $toUnregister = $registrants->filter(function ($registrant) use ($validEmails) {
                if ($registrant->is_manual) {
                    return false;
                }

                return !in_array($registrant->email, $validEmails, true);
            });

            foreach ($toRegister as $user) {
                try {
                    // Add to Zoom
                    $registrantResponse = $this->zoomService->addRegistrant($meeting->meeting_id, [
                        'email' => $user->email,
                        'first_name' => $user->name ?? 'User',
                    ]);

                    // Store in database
                    $registrant = ZoomMeetingRegistrant::create([
                        'zoom_meeting_id' => $meeting->id,
                        'user_id' => $user->id,
                        'meeting_id' => $meeting->meeting_id,
                        'email' => $user->email,
                        'first_name' => $user->name,
                        'registrant_id' => $registrantResponse['registrant_id'] ?? null,
                        'join_url' => $registrantResponse['join_url'] ?? $meeting->join_url,
                        'personalized_join_url' => $registrantResponse['join_url'] ?? null,
                        'status' => 'registered',
                        'is_auto' => true,
                        'is_manual' => false,
                    ]);

                    // Send invitation email
                    $user->notify(new MeetingInvitationNotification($meeting, $registrant->personalized_join_url));
                    $registrant->markInvitationSent();

                    $totalRegistered++;
                    $this->info("  ✅ Registered: {$user->email}");

                } catch (\Exception $e) {
                    $this->error("  ❌ Failed to register {$user->email}: {$e->getMessage()}");
                    Log::error('Auto-register failed', [
                        'user_id' => $user->id,
                        'meeting_id' => $meeting->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
            foreach ($toUnregister as $registrant) {
                try {
                    $this->zoomService->removeRegistrant($meeting->meeting_id, $registrant->registrant_id ?? $registrant->email);

                    $registrant->delete();
                    $totalUnregistered++;
                    $this->info("  ❎ Removed lapsed subscriber: {$registrant->email}");
                } catch (\Exception $e) {
                    $this->error("  ⚠️ Failed to remove {$registrant->email}: {$e->getMessage()}");
                    Log::error('Auto-unregister failed', [
                        'registrant_email' => $registrant->email,
                        'meeting_id' => $meeting->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        $this->info("✅ Total registered: {$totalRegistered}");
        $this->info("✅ Total unregistered: {$totalUnregistered}");
        Log::info("Auto-registration completed", [
            'registered' => $totalRegistered,
            'unregistered' => $totalUnregistered,
        ]);

        return Command::SUCCESS;
    }
}
