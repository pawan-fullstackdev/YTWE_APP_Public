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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class DashboardController extends Controller
{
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

            return view('user.dashboard_onboarding', [
                'latestRecording' => $latestRecording,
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

        $topUpEligibleSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        $latestCustomTopUpRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_sessions')
            ->orderByDesc('requested_at')
            ->first();

        $canRequestTopUp = $topUpEligibleSubscription
            && (($topUpEligibleSubscription->remaining_sessions ?? 0) <= 0)
            && (!$latestCustomTopUpRequest || $latestCustomTopUpRequest->status !== 'pending');
        
        // Get upcoming meetings (next 5)
        $upcomingMeetings = ZoomMeeting::where('start_time', '>', now())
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
        ];
        
        $latestSubscription = $user->subscriptions()->latest('created_at')->first();

        return view('user.dashboard', compact(
            'activeSubscription',
            'upcomingMeetings',
            'recentAttendance',
            'stats',
            'topUpEligibleSubscription',
            'latestCustomTopUpRequest',
            'canRequestTopUp',
            'latestSubscription'
        ));
    }

    /**
     * Handle trial request form submission for first-time users.
     */
    public function submitTrialRequest(Request $request, SubscriptionLifecycleService $lifecycleService)
    {
        $user = Auth::user();

        $data = $request->validate([
            'trial_type' => 'required|in:free,paid',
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
                'type'               => $data['trial_type'],
                'phone'              => $user->phone ?? '',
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
            // Don't block flow if intake logging fails
        }

        // Email basic trial request details to admin (no complex storage for now)
        try {
            $adminEmail = config('mail.admin_to') ?? config('mail.from.address');
            if ($adminEmail) {
                $body = "New trial request from {$user->name} ({$user->email})\n" .
                    "Phone: " . ($user->phone ?: 'N/A') . "\n" .
                    "Trial type: {$data['trial_type']}\n" .
                    "Profession: {$data['profession']}\n" .
                    "Yoga level: {$data['yoga_level']}\n" .
                    "Medical conditions: " . ($data['medical_conditions'] ?: 'N/A') . "\n" .
                    "Reason for enrollment: {$data['reason']}\n" .
                    "Other reason: " . ($data['reason_other'] ?: 'N/A') . "\n" .
                    "Nutrition interest: {$data['nutrition_interest']}\n" .
                    "Fitness association: {$data['fitness_association']}\n" .
                    "Other fitness association: " . ($data['fitness_association_other'] ?: 'N/A') . "\n" .
                    "Referral source: {$data['referral_source']}\n";

                Mail::raw($body, function ($message) use ($adminEmail) {
                    $message->to($adminEmail)->subject('New Trial Request');
                });
            }
        } catch (\Throwable $e) {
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
