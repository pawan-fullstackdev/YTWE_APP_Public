<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionOrder;
use App\Models\TrialIntake;
use App\Models\ZoomMeeting;
use App\Models\RecordingAccess;
use App\Models\SubscriptionRedemption;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // Date range handling
        $range = $request->input('range', 'this_month');
        $from = $request->date('from');
        $to = $request->date('to');

        if (!$from || !$to) {
            [$from, $to] = $this->resolveDateRange($range);
        }

        [$defaultFrom, $defaultTo] = $this->resolveDateRange('this_month');

        $rangeStart = $from->copy()->startOfDay();
        $rangeEnd = $to->copy()->endOfDay();

        // Subscriptions within range
        $subscriptions = Subscription::with(['user', 'plan'])
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        // Include admin users in subscription report (they don't need subscriptions)
        $adminUsers = \App\Models\User::where('role', 'admin')->get();
        foreach ($adminUsers as $admin) {
            // Create virtual subscription for display
            $virtualSub = new \stdClass();
            $virtualSub->id = 'admin-' . $admin->id;
            $virtualSub->user = $admin;
            $virtualSub->user_id = $admin->id;
            
            // Create virtual plan object
            $virtualPlan = new \stdClass();
            $virtualPlan->name = 'Admin - No Plan Required';
            $virtualPlan->id = 'admin-plan';
            $virtualSub->plan = $virtualPlan;
            
            $virtualSub->status = 'active';
            $virtualSub->remaining_sessions = '∞';
            $virtualSub->total_sessions = '∞';
            $virtualSub->valid_until = null;
            $virtualSub->activated_at = null; // Add this to prevent undefined property error
            $virtualSub->created_at = $admin->created_at;
            $virtualSub->is_admin = true;
            
            $subscriptions->push($virtualSub);
        }


        // Trial intakes within range
        $trialIntakes = TrialIntake::with('user')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('created_at')
            ->get();

        // Fetch "Virtual Trials" (Subscriptions to Trial Plans without Intake)
        // Plan IDs 10 (Free) and 11 (Paid) are trials
        // Also strictly search for plan names containing 'trial' just in case IDs change
        $trialSubscriptions = Subscription::with(['user', 'plan'])
            ->whereHas('plan', function($q) {
                $q->whereIn('id', [10, 11])
                  ->orWhere('name', 'like', '%trial%');
            })
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->get();

        // Merge logic: Create a collection of ALL trials
        $trials = $trialIntakes;

        foreach ($trialSubscriptions as $sub) {
            // Check if this user is already in the trials list (via email)
            // If they are, skip (prefer the Intake record as it has more data)
            $existing = $trials->first(function ($t) use ($sub) {
                return ($t->email === $sub->user->email) || (isset($t->user) && $t->user->email === $sub->user->email);
            });

            if (!$existing) {
                // Create Virtual Trial Object
                $virtualTrial = new \stdClass();
                $virtualTrial->user = $sub->user;
                $virtualTrial->name = $sub->user->name ?? 'Unknown';
                $virtualTrial->email = $sub->user->email ?? 'N/A';
                $virtualTrial->phone = null; // Could fetch from user profile if exists
                $virtualTrial->city = null;
                
                // Determine Type
                $planName = strtolower($sub->plan->name ?? '');
                if (str_contains($planName, 'free')) {
                    $virtualTrial->type = 'free';
                } else {
                    $virtualTrial->type = 'paid';
                }

                $virtualTrial->medical_conditions = null;
                $virtualTrial->meta = [
                    'profession' => 'N/A (Direct Signup)',
                    'yoga_level' => 'N/A',
                    'reason' => 'N/A',
                    'nutrition_interest' => 'N/A',
                    'referral_source' => 'N/A', 
                    'fitness_association' => 'N/A',
                ];
                $virtualTrial->created_at = $sub->created_at;

                $trials->push($virtualTrial);
            }
        }

        // Fetch "New Joinees" (Users registered in range but no specific trial/intake yet)
        $newJoinees = \App\Models\User::whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->get();

        foreach ($newJoinees as $user) {
            // Check if already in list
            $existing = $trials->first(function ($t) use ($user) {
                return ($t->email === $user->email) || (isset($t->user) && $t->user->email === $user->email);
            });

            if (!$existing) {
                $virtualJoinee = new \stdClass();
                $virtualJoinee->user = $user;
                $virtualJoinee->name = $user->name;
                $virtualJoinee->email = $user->email;
                $virtualJoinee->phone = $user->phone;
                $virtualJoinee->city = $user->city ?? $user->details['city'] ?? null;
                $virtualJoinee->type = 'N/A'; // Just a registration
                
                $virtualJoinee->medical_conditions = null;
                $virtualJoinee->meta = [
                    'profession' => 'N/A (Registration Only)',
                    'yoga_level' => 'N/A',
                    'reason' => 'N/A',
                    'nutrition_interest' => 'N/A',
                    'referral_source' => 'N/A', 
                    'fitness_association' => 'N/A',
                ];
                $virtualJoinee->created_at = $user->created_at;

                $trials->push($virtualJoinee);
            }
        }

        // Re-sort the merged collection
        $trials = $trials->sortByDesc('created_at')->values();

        // Subscription orders / payments within range
        $orders = SubscriptionOrder::with(['user', 'plan'])
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        // Meetings within range with attendance counts and details
        $meetings = ZoomMeeting::with(['attendances.user'])
            ->withCount('attendances')
            ->whereBetween('start_time', [$rangeStart, $rangeEnd])
            ->orderByDesc('start_time')
            ->limit(200)
            ->get();

        // Recording accesses within range
        $recordingAccesses = RecordingAccess::with(['user.subscriptions.plan', 'recording.meeting', 'subscription.plan'])
            ->whereBetween('access_started_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('access_started_at')
            ->limit(200)
            ->get()
            ->map(function ($access) {
                // Determine user type
                $user = $access->user;
                $userType = 'Unknown';
                if ($user) {
                    $firstSub = $user->subscriptions()->orderBy('created_at')->first();
                    if ($firstSub) {
                        $plan = $firstSub->plan;
                        if ($plan && stripos($plan->name, 'trial') !== false) {
                            $userType = 'Trial';
                        } elseif ($plan && stripos($plan->name, 'free') !== false) {
                            $userType = 'Free Trial';
                        } else {
                            $userType = 'Regular';
                        }
                    } else {
                        $userType = 'No Subscription';
                    }
                }
                $access->user_type = $userType;

                // Backfill Plan Name if subscription is missing OR plan is missing
                if ((!$access->subscription || !$access->subscription->plan) && $user) {
                    $latestSub = $user->subscriptions()->with('plan')->orderByDesc('created_at')->first();
                    if ($latestSub && $latestSub->plan) {
                        $access->plan_name_fallback = $latestSub->plan->name . ' (Historical)';
                        $access->remaining_sessions_fallback = $latestSub->remaining_sessions;
                    }
                }
                
                // Look up historical balance from redemption log
                $access->historical_balance = null;
                if ($access->subscription_id && $access->recording_id) {
                    $redemption = SubscriptionRedemption::where('subscription_id', $access->subscription_id)
                        ->where('source', 'recording_access')
                        ->whereJsonContains('meta->recording_id', $access->recording_id)
                        ->orderByDesc('created_at')
                        ->first();
                    
                    if ($redemption) {
                        $access->historical_balance = $redemption->remaining_after;
                    }
                }
                
                return $access;
            });

        // Simple payment summary stats for header cards
        $totalPaymentAmount = $orders->sum('amount');
        $successfulPaymentsCount = $orders->where('status', 'paid')->count();
        $failedPaymentsCount = $orders->where('status', 'failed')->count();

        // Session deductions (Zoom Attendance) within range
        $rawDeductions = SubscriptionRedemption::with(['user', 'subscription.plan'])
            ->where('source', 'zoom_attendance')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->orderByDesc('created_at')
            ->get();

        // Group deductions by meeting ID from meta
        $meetingIds = $rawDeductions->map(fn($r) => $r->meta['zoom_meeting_id'] ?? null)->filter()->unique();
        $relevantMeetings = ZoomMeeting::whereIn('id', $meetingIds)->get()->keyBy('id');

        $groupedDeductions = [];
        foreach ($rawDeductions as $redemption) {
            $mId = $redemption->meta['zoom_meeting_id'] ?? 'unknown';
            $meeting = $relevantMeetings->get($mId);
            $meetingTitle = $meeting ? "{$meeting->topic} (ID: {$meeting->meeting_id})" : "Unknown Meeting ({$mId})";
            
            if (!isset($groupedDeductions[$mId])) {
                $groupedDeductions[$mId] = [
                    'meeting_id' => $mId,
                    'meeting_title' => $meetingTitle,
                    'meeting_date' => $meeting ? $meeting->start_time : null,
                    'deductions' => [],
                    'total_deducted' => 0
                ];
            }
            
            $sessions = abs($redemption->sessions_used);
            $groupedDeductions[$mId]['deductions'][] = $redemption;
            $groupedDeductions[$mId]['total_deducted'] += $sessions;
        }

        // Sort groups by meeting date desc
        usort($groupedDeductions, function($a, $b) {
            return ($b['meeting_date'] && $a['meeting_date']) 
                ? $b['meeting_date']->timestamp <=> $a['meeting_date']->timestamp
                : 0;
        });

        $viewData = [
            'from'                    => $from,
            'to'                      => $to,
            'range'                   => $range,
            'subscriptions'           => $subscriptions,
            'trials'                  => $trials,
            'orders'                  => $orders,
            'meetings'                => $meetings,
            'recordingAccesses'       => $recordingAccesses,
            'groupedDeductions'       => $groupedDeductions,
            'totalPaymentAmount'      => $totalPaymentAmount,
            'successfulPaymentsCount' => $successfulPaymentsCount,
            'failedPaymentsCount'     => $failedPaymentsCount,
            'defaultFilters'          => [
                'range' => 'this_month',
                'from'  => $defaultFrom,
                'to'    => $defaultTo,
            ],
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'html'    => view('admin.reports.partials.data', $viewData)->render(),
                'filters' => [
                    'range' => $range,
                    'from'  => $from->format('Y-m-d'),
                    'to'    => $to->format('Y-m-d'),
                ],
            ]);
        }

        return view('admin.reports.index', $viewData);
    }

    public function exportSubscriptions(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $rows = Subscription::with(['user', 'plan'])
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at')
            ->cursor();

        $filename = 'subscriptions_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($rows) {
            fputcsv($output, ['Student', 'Email', 'Plan', 'Amount', 'Status', 'Start Date', 'Valid Until']);
            foreach ($rows as $sub) {
                fputcsv($output, [
                    optional($sub->user)->name,
                    optional($sub->user)->email,
                    optional($sub->plan)->name,
                    optional($sub->plan)->price,
                    $sub->status,
                    optional($sub->activated_at)->format('Y-m-d'),
                    optional($sub->valid_until)->format('Y-m-d'),
                ]);
            }
        });
    }

    public function exportTrials(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $intakeQuery = TrialIntake::with('user')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at');

        // Fetch Subscriptions (Virtual Trials)
        $subscriptionQuery = Subscription::with(['user', 'plan'])
            ->whereHas('plan', function($q) {
                $q->whereIn('id', [10, 11])
                  ->orWhere('name', 'like', '%trial%');
            })
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at');

        // Fetch Pure New Joinees (No Intake, No Trial Subscription) for Export
        $joineeQuery = \App\Models\User::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->whereDoesntHave('trialIntakes')
            ->whereDoesntHave('subscriptions', function($q) {
                 $q->whereIn('plan_id', [10, 11])
                   ->orWhereHas('plan', fn($p) => $p->where('name', 'like', '%trial%'));
            })
            ->orderByDesc('created_at');

        $filename = 'trials_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($intakeQuery, $subscriptionQuery, $joineeQuery) {
            fputcsv($output, [
                'Student', 
                'Email', 
                'Phone',
                'City',
                'Type', 
                'Profession', 
                'Yoga Level', 
                'Medical Conditions',
                'Primary Goal',
                'Goal Details',
                'Nutrition Interest',
                'Referral Source',
                'Industry Association',
                'Association Details',
                'Created At',
                'Source' // Add Source column to distinguish
            ]);

            // Stream 1: Trial Intakes
            foreach ($intakeQuery->cursor() as $trial) {
                $meta = $trial->meta ?? [];
                fputcsv($output, [
                    $trial->name ?? optional($trial->user)->name,
                    $trial->email ?? optional($trial->user)->email,
                    $trial->phone ?: '',
                    $trial->city ?: '',
                    $trial->type,
                    $meta['profession'] ?? '',
                    $meta['yoga_level'] ?? '',
                    $trial->medical_conditions ?: '',
                    $meta['reason'] ?? '',
                    $meta['reason_other'] ?? '',
                    $meta['nutrition_interest'] ?? '',
                    $meta['referral_source'] ?? '',
                    $meta['fitness_association'] ?? '',
                    $meta['fitness_association_other'] ?? '',
                    optional($trial->created_at)->format('Y-m-d H:i'),
                    'Intake Form'
                ]);
            }

            // Stream 2: Virtual Trials (Subscriptions)
            // Note: This might result in duplicates if a user did both. 
            // In CSV export, duplicates are usually acceptable/preferred for raw data.
            foreach ($subscriptionQuery->cursor() as $sub) {
                $planName = strtolower($sub->plan->name ?? '');
                $type = str_contains($planName, 'free') ? 'free' : 'paid';

                fputcsv($output, [
                    optional($sub->user)->name,
                    optional($sub->user)->email,
                    'N/A', // Phone
                    'N/A', // City
                    $type,
                    'N/A (Direct Signup)', // Profession
                    'N/A', // Yoga Level
                    'N/A', // Medical
                    'N/A', // Goal
                    'N/A', // Goal Details
                    'N/A', // Nutrition
                    'N/A', // Referral
                    'N/A', // Industry
                    'N/A', // Assoc Details
                    optional($sub->created_at)->format('Y-m-d H:i'),
                    'Direct Subscription'
                ]);
            }

            // Stream 3: New Joinees (Registrations only)
            foreach ($joineeQuery->cursor() as $user) {
                fputcsv($output, [
                    $user->name,
                    $user->email,
                    $user->phone ?? 'N/A',
                    $user->city ?? 'N/A',
                    'N/A', // Type
                    'N/A (Registration Only)', // Profession
                    'N/A', // Yoga Level
                    'N/A', // Medical
                    'N/A', // Goal
                    'N/A', // Goal Details
                    'N/A', // Nutrition
                    'N/A', // Referral
                    'N/A', // Industry
                    'N/A', // Assoc Details
                    $user->created_at->format('Y-m-d H:i'),
                    'New Registration'
                ]);
            }
        });
    }

    public function exportPayments(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $rows = SubscriptionOrder::with(['user', 'plan'])
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at')
            ->cursor();

        $filename = 'payments_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($rows) {
            fputcsv($output, ['Student', 'Email', 'Plan', 'Amount (₹)', 'Status', 'Paid At']);
            foreach ($rows as $order) {
                fputcsv($output, [
                    optional($order->user)->name,
                    optional($order->user)->email,
                    optional($order->plan)->name,
                    $order->amount / 100,
                    $order->status,
                    optional($order->paid_at)->format('Y-m-d H:i'),
                ]);
            }
        });
    }

    public function exportMeetingAttendance(Request $request, ZoomMeeting $zoomMeeting): StreamedResponse
    {
        $zoomMeeting->load(['attendances.user']);

        $filename = 'attendance_meeting_' . $zoomMeeting->id . '_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($zoomMeeting) {
            fputcsv($output, ['Student', 'Email', 'Join Time', 'Leave Time', 'Duration (mins)', 'Status']);
            foreach ($zoomMeeting->attendances as $attendance) {
                fputcsv($output, [
                    optional($attendance->user)->name,
                    optional($attendance->user)->email,
                    optional($attendance->join_time)->format('Y-m-d H:i'),
                    optional($attendance->leave_time)->format('Y-m-d H:i'),
                    $attendance->duration,
                    $attendance->status,
                ]);
            }
        });
    }

    public function exportDeductions(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $redemptions = SubscriptionRedemption::with(['user', 'subscription.plan'])
            ->where('source', 'zoom_attendance')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('created_at')
            ->get();

        $meetingIds = $redemptions->map(fn($r) => $r->meta['zoom_meeting_id'] ?? null)->filter()->unique();
        $meetings = ZoomMeeting::whereIn('id', $meetingIds)->get()->keyBy('id');

        $filename = 'session_deductions_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($redemptions, $meetings) {
            fputcsv($output, [
                'Meeting Topic',
                'Meeting ID',
                'Meeting Date',
                'Student Name',
                'Email',
                'Plan Used',
                'Sessions Deducted',
                'Remaining Sessions',
                'Deducted At'
            ]);

            foreach ($redemptions as $redemption) {
                $mId = $redemption->meta['zoom_meeting_id'] ?? null;
                $meeting = $meetings->get($mId);
                fputcsv($output, [
                    $meeting->topic ?? 'Unknown',
                    $meeting->meeting_id ?? ($mId ?: 'N/A'),
                    $meeting ? optional($meeting->start_time)->format('Y-m-d H:i') : 'N/A',
                    optional($redemption->user)->name,
                    optional($redemption->user)->email,
                    optional($redemption->subscription->plan)->name,
                    abs($redemption->sessions_used),
                    $redemption->remaining_after ?? optional($redemption->subscription)->remaining_sessions,
                    $redemption->created_at->format('Y-m-d H:i:s'),
                ]);
            }
        });
    }

    public function exportRecordingAccess(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveDateRangeFromRequest($request);

        $rows = RecordingAccess::with(['user.subscriptions.plan', 'recording.meeting', 'subscription.plan'])
            ->whereBetween('access_started_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderByDesc('access_started_at')
            ->cursor();

        $filename = 'recording_access_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsv($filename, function ($output) use ($rows) {
            fputcsv($output, [
                'User ID',
                'User Name',
                'Email',
                'User Type',
                'Meeting Topic',
                'Recording Date',
                'Plan Used',
                'Sessions Remaining',
                'Access Started',
                'Access Expires',
                'Status'
            ]);

            foreach ($rows as $access) {
                $user = $access->user;
                $subscription = $access->subscription;
                $recording = $access->recording;
                $meeting = $recording ? $recording->meeting : null;

                // Determine user type
                $userType = 'Unknown';
                if ($user) {
                    $firstSub = $user->subscriptions()->orderBy('created_at')->first();
                    if ($firstSub) {
                        $plan = $firstSub->plan;
                        if ($plan && stripos($plan->name, 'trial') !== false) {
                            $userType = 'Trial';
                        } elseif ($plan && stripos($plan->name, 'free') !== false) {
                            $userType = 'Free Trial';
                        } else {
                            $userType = 'Regular';
                        }
                    } else {
                        $userType = 'No Subscription';
                    }
                }

                fputcsv($output, [
                    $user->id ?? 'N/A',
                    $user->name ?? 'Unknown',
                    $user->email ?? 'N/A',
                    $userType,
                    $meeting->topic ?? 'N/A',
                    optional($recording->recorded_at)->format('Y-m-d H:i'),
                    $subscription->plan->name ?? 'N/A',
                    $subscription->remaining_sessions ?? 'N/A',
                    optional($access->access_started_at)->format('Y-m-d H:i'),
                    optional($access->access_expires_at)->format('Y-m-d H:i'),
                    $access->status,
                ]);
            }
        });
    }

    private function resolveDateRange(string $range): array
    {
        $today = now();

        return match ($range) {
            'last_7_days' => [$today->copy()->subDays(7), $today],
            'last_30_days' => [$today->copy()->subDays(30), $today],
            'this_month' => [$today->copy()->startOfMonth(), $today],
            default => [$today->copy()->startOfMonth(), $today],
        };
    }

    private function resolveDateRangeFromRequest(Request $request): array
    {
        $range = $request->input('range', 'this_month');
        $from = $request->date('from');
        $to = $request->date('to');

        if (!$from || !$to) {
            return $this->resolveDateRange($range);
        }

        return [$from, $to];
    }

    private function streamCsv(string $filename, callable $callback): StreamedResponse
    {
        return response()->streamDownload(function () use ($callback) {
            $output = fopen('php://output', 'w');
            $callback($output);
            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
