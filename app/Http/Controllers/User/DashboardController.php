<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ZoomMeeting;
use App\Models\MeetingAttendance;
use App\Models\Subscription;
use App\Models\Recording;
use App\Models\Plan;
use App\Models\TrialIntake;
use App\Models\PlanRequest;
use App\Services\SubscriptionLifecycleService;
use App\Services\RecordingAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected RecordingAccessService $recordingAccessService;

    public function __construct(RecordingAccessService $recordingAccessService)
    {
        $this->recordingAccessService = $recordingAccessService;
    }

    /**
     * Display user dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // If user has never purchased any subscription, show onboarding dashboard
        $hasAnySubscription = $user->subscriptions()->exists();
        if (!$hasAnySubscription) {
            $latestRecording = Recording::where('status', 'available')
                ->orderByDesc('recorded_at')
                ->first();

            // Get available recordings for first-time users too
            $availableRecordings = $this->recordingAccessService->getAvailableRecordingsForUser($user);

            return view('user.dashboard_onboarding', [
                'latestRecording' => $latestRecording,
                'availableRecordings' => $availableRecordings,
                'yogaConfig' => config('yoga'),
            ]);
        }

        // Get active subscription
        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->where('remaining_sessions', '>', 0)
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        // Check for validity extension eligibility
        $extensionEligibleSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 4) // Must have more than 4 sessions
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        // If no active subscription found, check for expired ones with sessions
        if (!$extensionEligibleSubscription) {
            $extensionEligibleSubscription = $user->subscriptions()
                ->where('status', 'expired')
                ->where('remaining_sessions', '>', 4) // Must have more than 4 sessions
                ->with('plan')
                ->orderByDesc('valid_until')
                ->orderByDesc('created_at')
                ->first();
        }

        // Calculate days remaining for extension eligibility
        $daysRemaining = null;
        if ($extensionEligibleSubscription && $extensionEligibleSubscription->valid_until) {
            $daysRemaining = now()->diffInDays($extensionEligibleSubscription->valid_until, false);
        }

        $latestExtensionRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_days')
            ->orderByDesc('requested_at')
            ->first();

        // Can request extension if:
        // 1. Has subscription (active or expired) with remaining sessions > 4
        // 2. Validity is expiring within 3 days or already expired
        // 3. No pending extension request
        $canRequestExtension = $extensionEligibleSubscription
            && $extensionEligibleSubscription->remaining_sessions > 4
            && ($daysRemaining !== null && $daysRemaining <= 3)
            && (!$latestExtensionRequest || $latestExtensionRequest->status !== 'pending');
        
        // Get upcoming AND in-progress meetings (end time > now)
        $upcomingMeetings = ZoomMeeting::whereRaw("DATE_ADD(start_time, INTERVAL duration MINUTE) > ?", [now()->timezone('UTC')])
            ->whereHas('registrants', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->orderBy('start_time', 'asc')
            ->take(5)
            ->get();
        
        // Get recent attendance (last 5)
        $recentAttendance = MeetingAttendance::where('user_id', $user->id)
            ->with('meeting')
            ->orderBy('join_time', 'desc')
            ->take(5)
            ->get();
        
        // Calculate statistics
        $stats = [
            'total_attended' => MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->count(),
            'total_hours' => round(MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->sum('duration') / 60, 1),
            'this_month_attended' => MeetingAttendance::where('user_id', $user->id)
                ->where('status', 'joined')
                ->whereMonth('join_time', now()->month)
                ->count(),
            'attendance_rate' => $this->calculateAttendanceRate($user->id),
            'current_streak' => $this->calculateCurrentStreak($user->id),
        ];
        
        $latestSubscription = $user->subscriptions()->latest('created_at')->first();

        // Smart Alerts
        $smartAlerts = $this->getSmartAlerts($user, $activeSubscription, $upcomingMeetings);

        // Win-Back Offer (for expired users)
        $winBackOffer = null;
        if (!$activeSubscription && $hasAnySubscription) {
            $winBackOffer = [
                'code' => 'WELCOMEBACK20',
                'discount' => '20%',
                'expires_in' => now()->addDays(7),
            ];
        }

        // Get available recordings for regular users
        $availableRecordings = $this->recordingAccessService->getAvailableRecordingsForUser($user);

        return view('user.dashboard', compact(
            'activeSubscription',
            'upcomingMeetings',
            'recentAttendance',
            'stats',
            'extensionEligibleSubscription',
            'latestExtensionRequest',
            'canRequestExtension',
            'daysRemaining',
            'latestSubscription',
            'availableRecordings',
            'smartAlerts',
            'winBackOffer'
        ));
    }

    /**
     * Calculate current attendance streak (consecutive days)
     */
    private function calculateCurrentStreak($userId)
    {
        $attendances = MeetingAttendance::where('user_id', $userId)
            ->where('status', 'joined')
            ->where('join_time', '>=', now()->subDays(30)) // Optimization: check last 30 days
            ->orderBy('join_time', 'desc')
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->join_time)->format('Y-m-d');
            });

        if ($attendances->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');
        
        // Check if attended today or yesterday to keep streak alive
        if (!$attendances->has($today) && !$attendances->has($yesterday)) {
            return 0;
        }

        $currentDate = $attendances->has($today) ? now() : now()->subDay();

        while ($attendances->has($currentDate->format('Y-m-d'))) {
            $streak++;
            $currentDate->subDay();
        }

        return $streak;
    }

    /**
     * Generate smart alerts for the user
     */
    private function getSmartAlerts($user, $activeSubscription, $upcomingMeetings)
    {
        $alerts = [];

        // 1. Upcoming Session Alert (< 2 hours)
        $nextMeeting = $upcomingMeetings->first();
        if ($nextMeeting && $nextMeeting->start_time->diffInHours(now()) < 2) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'fas fa-clock',
                'title' => 'Upcoming Session',
                'message' => "Your next session '{$nextMeeting->topic}' starts in " . $nextMeeting->start_time->diffForHumans(null, true) . ".",
                'action_url' => $nextMeeting->join_url,
                'action_text' => 'Join Now'
            ];
        }

        // 2. Low Sessions Alert
        if ($activeSubscription && $activeSubscription->remaining_sessions <= 2 && $activeSubscription->remaining_sessions > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'fas fa-exclamation-circle',
                'title' => 'Low Sessions',
                'message' => "You only have {$activeSubscription->remaining_sessions} sessions remaining.",
                'action_url' => route('user.subscription'),
                'action_text' => 'Renew Plan'
            ];
        }

        // 3. Expiring Soon Alert (< 5 days)
        if ($activeSubscription && $activeSubscription->valid_until && $activeSubscription->valid_until->diffInDays(now()) < 5) {
            $days = $activeSubscription->valid_until->diffInDays(now());
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'fas fa-calendar-times',
                'title' => 'Plan Expiring',
                'message' => "Your plan expires in {$days} days.",
                'action_url' => route('user.subscription'),
                'action_text' => 'Extend Validity'
            ];
        }

        return $alerts;
    }

    /**
     * Handle trial request form submission for first-time users.
     */
    public function submitTrialRequest(Request $request, SubscriptionLifecycleService $lifecycleService)
    {
        $user = Auth::user();

        $data = $request->validate([
            'trial_type' => 'required|in:free,paid',
            'city' => 'required|string|max:100',
            'profession' => 'required|string|max:100',
            'yoga_level' => 'required|string|max:150',
            'medical_conditions' => 'required|string|max:1000',
            'reason' => 'required|string|max:100',
            'reason_other' => 'nullable|string|max:255',
            'nutrition_interest' => 'required|string|max:150',
            'fitness_association' => 'required|string|max:150',
            'fitness_association_other' => 'nullable|string|max:255',
            'referral_source' => 'required|string|max:100',
        ]);

        // Persist intake in DB for audit and instructor reference
        try {
            TrialIntake::create([
                'user_id'            => $user->id,
                'name'               => $user->name,
                'email'              => $user->email,
                'type'               => $data['trial_type'],
                'phone'              => $user->phone ?? '',
                'city'               => $data['city'],
                // These columns are required in the migration; store empty/nullable defaults
                'health_goals'       => '',
                'injuries'           => null,
                'medical_conditions' => $data['medical_conditions'] ?? null,
                'doctor_approval'    => 'not_asked',
                'meta'               => [
                    'profession'                  => $data['profession'],
                    'yoga_level'                  => $data['yoga_level'],
                    'reason'                      => $data['reason'],
                    'reason_other'                => $data['reason_other'] ?? null,
                    'nutrition_interest'          => $data['nutrition_interest'],
                    'fitness_association'         => $data['fitness_association'],
                    'fitness_association_other'   => $data['fitness_association_other'] ?? null,
                    'referral_source'             => $data['referral_source'],
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error('Trial intake creation failed', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);
            // Don't block flow if intake logging fails
        }

        // Email formatted trial request details to admin and csenerds@gmail.com
        try {
            $trialIntake = TrialIntake::where('user_id', $user->id)
                ->latest()
                ->first();

            if ($trialIntake) {
                $adminEmail = config('mail.admin_to') ?? config('mail.from.address');
                
                Mail::to($adminEmail)
                    ->bcc('csenerds@gmail.com')
                    ->send(new \App\Mail\TrialRequestNotification($trialIntake));
            }
        } catch (\Throwable $e) {
            \Log::error('Trial email notification failed', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);
            // Fail silently for email, still show success to user
        }

        $hasAnySubscription = $user->subscriptions()->exists();

        if ($data['trial_type'] === 'free') {
            // Auto-grant free trial subscription for true first-time users, if configured
            try {
                $freeTrialPlanId = (int) config('plans.free_trial_plan_id');

                if (!$hasAnySubscription && $freeTrialPlanId) {
                    $plan = Plan::find($freeTrialPlanId);

                    if ($plan) {
                        $lifecycleService->purchase($user, $plan, [
                            'mode' => 'queue',
                            'meta' => [
                                'source' => 'free_trial',
                                'via' => 'trial_form',
                            ],
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                \Log::error('Free trial activation failed', [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                    'trace' => $e->getTraceAsString()
                ]);
                // Don't block user flow if trial activation fails
            }

            return back()->with('success', 'Thank you! Your trial request has been submitted and your free trial access has been activated.');
        }

        // For paid trial, redirect first-time users to subscription page where Razorpay checkout will auto-start
        return redirect()
            ->route('user.subscription', ['trial' => 'paid'])
            ->with('success', 'Thank you! Your details have been submitted. Please complete the payment for your 3-session trial plan.');
    }
    
    /**
     * Calculate attendance rate
     */
    private function calculateAttendanceRate($userId)
    {
        $totalInvited = ZoomMeeting::whereHas('registrants', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('start_time', '<', now())->count();
        
        if ($totalInvited == 0) {
            return 0;
        }
        
        $totalAttended = MeetingAttendance::where('user_id', $userId)
            ->where('status', 'joined')
            ->count();
        
        return round(($totalAttended / $totalInvited) * 100);
    }
}
