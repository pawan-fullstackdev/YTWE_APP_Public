<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlanRequest;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Plan;
use App\Services\SubscriptionLifecycleService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionLifecycleService $lifecycleService)
    {
    }

    /**
     * Display a listing of subscriptions.
     */
    public function index(Request $request)
    {
        $query = Subscription::with(['user', 'plan']);

        // --- FILTERING ---

        // Search by user name or email (Global Search)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by Plan
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        // Filter by Status (Dropdown)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        // Filter by Type (Quick Filters: active/expired) - keeping for backward compatibility/quick links
        if ($request->has('type') && in_array($request->type, ['active', 'expired'])) {
            $query->where('status', $request->type);
        }

        // Filter by Start Date
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Filter by Valid Until (Start/End Range)
        if ($request->filled('valid_from')) {
            $query->whereDate('valid_until', '>=', $request->valid_from);
        }
        if ($request->filled('valid_until')) {
            $query->whereDate('valid_until', '<=', $request->valid_until);
        }

        // Filter by Remaining Sessions (Min/Max or exact)
        if ($request->filled('sessions_min')) {
            $query->where('remaining_sessions', '>=', $request->sessions_min);
        }
        if ($request->filled('sessions_max')) {
            $query->where('remaining_sessions', '<=', $request->sessions_max);
        }

        // Filter by expiring soon (Quick Filter logic)
        if ($request->has('expiring') && $request->expiring !== null && $request->expiring !== '') {
            $days = (int) $request->expiring;
            $query->where('status', Subscription::STATUS_ACTIVE)
                  ->whereDate('valid_until', '<=', now()->addDays($days))
                  ->whereDate('valid_until', '>=', now());
        }

        // Advanced Expiry Filter (dropdown options)
        if ($request->filled('expiry_filter')) {
            $expiryFilter = $request->expiry_filter;
            
            switch ($expiryFilter) {
                case 'today':
                    $query->where('status', Subscription::STATUS_ACTIVE)
                          ->whereDate('valid_until', now()->toDateString());
                    break;
                case '2days':
                    $query->where('status', Subscription::STATUS_ACTIVE)
                          ->whereDate('valid_until', '>=', now())
                          ->whereDate('valid_until', '<=', now()->addDays(2));
                    break;
                case 'week':
                    $query->where('status', Subscription::STATUS_ACTIVE)
                          ->whereDate('valid_until', '>=', now())
                          ->whereDate('valid_until', '<=', now()->addDays(7));
                    break;
                case 'month':
                    $query->where('status', Subscription::STATUS_ACTIVE)
                          ->whereDate('valid_until', '>=', now())
                          ->whereDate('valid_until', '<=', now()->addDays(30));
                    break;
                case 'expired':
                    $query->where(function($q) {
                        $q->where('status', 'expired')
                          ->orWhere(function($q2) {
                              $q2->where('status', Subscription::STATUS_ACTIVE)
                                 ->whereDate('valid_until', '<', now());
                          });
                    });
                    break;
                case 'expired_5days':
                    $query->whereDate('valid_until', '>=', now()->subDays(5))
                          ->whereDate('valid_until', '<', now());
                    break;
                case 'expired_week':
                    $query->whereDate('valid_until', '>=', now()->subDays(7))
                          ->whereDate('valid_until', '<', now());
                    break;
            }
        }

        // --- SORTING ---
        $sortColumn = $request->input('sort', 'user_name');
        $sortDirection = $request->input('direction', 'asc');

        // Allow sorting by relation columns
        if ($sortColumn === 'user_name') {
            $query->leftJoin('users', 'subscriptions.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortDirection)
                  ->select('subscriptions.*'); // Avoid column collisions
        } elseif ($sortColumn === 'plan_name') {
            $query->leftJoin('plans', 'subscriptions.plan_id', '=', 'plans.id')
                  ->orderBy('plans.name', $sortDirection)
                  ->select('subscriptions.*');
        } else {
            // Default sorting on Subscription model columns
            if (in_array($sortColumn, ['created_at', 'valid_until', 'remaining_sessions', 'status'])) {
                $query->orderBy($sortColumn, $sortDirection);
            } else {
                // Fallback: sort by user name A-Z
                $query->leftJoin('users', 'subscriptions.user_id', '=', 'users.id')
                      ->orderBy('users.name', 'asc')
                      ->select('subscriptions.*');
            }
        }

        // --- PAGINATION ---
        $perPage = $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $subscriptions = $query->paginate($perPage)->withQueryString();
        
        // Other data for view
        $customTopUpRequests = PlanRequest::with(['user:id,name,email', 'subscription.plan:id,name', 'processedBy:id,name'])
            ->whereNotNull('custom_sessions')
            ->orderByDesc('requested_at')
            ->paginate(10, ['*'], 'topups_page');
        $plans = Plan::select('id', 'name')->get();

        // Calculate counts
        $counts = [
            'total' => Subscription::count(),
            'active' => Subscription::where('status', Subscription::STATUS_ACTIVE)->count(),
            'upcoming' => Subscription::where('status', Subscription::STATUS_UPCOMING)->count(),
            'expired' => Subscription::where('status', Subscription::STATUS_EXPIRED)->count(),
            'expiring' => Subscription::where('status', Subscription::STATUS_ACTIVE)
                ->whereDate('valid_until', '<=', now()->addDays(30))
                ->whereDate('valid_until', '>=', now())
                ->count(),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'plans', 'counts', 'customTopUpRequests'))
            ->with('type', $request->type)
            ->with('sort', $sortColumn)
            ->with('direction', $sortDirection)
            ->with('perPage', $perPage);
    }

    /**
     * Show the form for creating a new subscription.
     */
    public function create()
    {
        $users = User::select('id', 'name', 'email')->get();
        $plans = Plan::select('id', 'name', 'sessions', 'validity_days')->get();

        return view('admin.subscriptions.create', compact('users', 'plans'));
    }

    /**
     * Store a newly created subscription.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'activation_mode' => 'nullable|in:auto,queue,upgrade,start_now',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $plan = Plan::findOrFail($validated['plan_id']);

        $mode = match ($validated['activation_mode'] ?? 'queue') {
            'upgrade', 'start_now' => 'upgrade',
            default => 'queue',
        };

        $subscription = $this->lifecycleService->purchase($user, $plan, [
            'mode' => $mode,
            'meta' => ['source' => 'admin']
        ]);

        return redirect()->route('admin.subscriptions.index')
            ->with('success', $subscription->status === Subscription::STATUS_ACTIVE
                ? 'Subscription activated successfully.'
                : 'Subscription queued. It will activate after the current plan ends.');
    }

    /**
     * Display the specified subscription.
     * Also pass user subscription history (past subscriptions).
     */
    public function show(Subscription $subscription)
    {
        // Fetch history for the same user (Exact copy of User View logic matches all)
        $history = Subscription::where('user_id', $subscription->user_id)
            ->with('plan')
            ->orderByDesc('created_at') // Match User View sorting
            ->get();

        // Fetch redemptions for this specific subscription
        $redemptions = \App\Models\SubscriptionRedemption::where('subscription_id', $subscription->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        // Detailed Stats specific to this subscription
        $attendanceCount = \App\Models\SubscriptionRedemption::where('subscription_id', $subscription->id)
            ->where('source', 'zoom_attendance')
            ->count();
            
        $recordingCount = \App\Models\SubscriptionRedemption::where('subscription_id', $subscription->id)
            ->where('source', 'recording_access')
            ->count();

        $stats = [
            'attendance_count' => $attendanceCount,
            'recording_count' => $recordingCount,
            'used_sessions' => $subscription->sessions_used ?? 0,
            'remaining_sessions' => $subscription->remaining_sessions ?? 0,
            'valid_until' => $subscription->valid_until,
        ];

        return view('admin.subscriptions.show', compact('subscription', 'history', 'redemptions', 'stats'));
    }

    /**
     * Show the form for editing the specified subscription.
     */
    public function edit(Subscription $subscription)
    {
        $users = User::select('id', 'name', 'email')->get();
        $plans = Plan::select('id', 'name', 'sessions', 'validity_days')->get();

        return view('admin.subscriptions.edit', compact('subscription', 'users', 'plans'));
    }

    /**
     * Update the specified subscription in storage.
     */
    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'remaining_sessions' => 'required|integer|min:0',
            'sessions_used' => 'nullable|integer|min:0',
            'valid_until' => 'nullable|date',
            'activates_at' => 'nullable|date',
            'status' => 'required|in:upcoming,active,expired,cancelled,upgraded',
        ]);

        // Auto-update status logic
        $status = $validated['status'];
        $validUntil = $validated['valid_until'] ? \Carbon\Carbon::parse($validated['valid_until']) : null;
        $remainingSessions = (int) $validated['remaining_sessions'];

        if ($validUntil && $validUntil->isPast()) {
            $status = Subscription::STATUS_EXPIRED;
        } elseif ($remainingSessions === 0) {
            $status = Subscription::STATUS_EXPIRED;
        } elseif ($validUntil && $validUntil->isFuture() && $remainingSessions > 0) {
            // Only set to active if it's not upcoming or cancelled, or if we want to force active
            // The requirement says "automatically set ... to active if valid_until is in the future"
            // We should probably respect 'upcoming' if it hasn't started yet, but for now let's follow the prompt's logic for active/expired toggle.
            // If the admin explicitly selected 'cancelled', we might want to keep it, but the prompt implies automation.
            // Let's assume if it's valid, it should be active.
            $status = Subscription::STATUS_ACTIVE;
        }

        $subscription->fill([
            'plan_id' => $validated['plan_id'],
            'remaining_sessions' => $validated['remaining_sessions'],
            'sessions_used' => $validated['sessions_used'] ?? $subscription->sessions_used,
            'valid_until' => $validated['valid_until'] ?? $subscription->valid_until,
            'activates_at' => $validated['activates_at'] ?? $subscription->activates_at,
            'status' => $status,
        ]);

        if ($subscription->status === Subscription::STATUS_ACTIVE && !$subscription->activated_at) {
            $subscription->activated_at = now();
        }

        if ($subscription->status !== Subscription::STATUS_ACTIVE && $subscription->activated_at && $subscription->status === Subscription::STATUS_UPCOMING) {
            $subscription->activated_at = null;
        }

        if (in_array($subscription->status, [Subscription::STATUS_EXPIRED, Subscription::STATUS_CANCELLED, Subscription::STATUS_UPGRADED]) && !$subscription->ended_at) {
            $subscription->ended_at = now();
        }

        $subscription->save();

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription updated successfully.');
    }

    /**
     * Remove the specified subscription from storage.
     */
    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }

    /**
     * Import subscriptions from CSV (keeps your import style).
     */
    public function import(Request $request)
    {
        if (!$request->hasFile('file')) {
            return redirect()->back()->with('error', 'No file uploaded.');
        }

        $file = $request->file('file');
        $path = $file->getRealPath();

        $data = array_map('str_getcsv', file($path));
        $header = array_shift($data);

        foreach ($data as $row) {
            $row = array_combine($header, $row);
            if (!isset($row['email']) || !isset($row['plan_id'])) {
                continue;
            }

            $user = User::where('email', $row['email'])->first();
            if ($user) {
                Subscription::updateOrCreate(
                    ['user_id' => $user->id, 'plan_id' => $row['plan_id']],
                    [
                        'remaining_sessions' => $row['remaining_sessions'] ?? 0,
                        'valid_until' => $row['valid_until'] ?? now()->addDays(30),
                        'status' => $row['status'] ?? 'active',
                    ]
                );
            }
        }

        return redirect()->route('admin.subscriptions.index')
                         ->with('success', 'Subscriptions imported successfully.');
    }

    /**
     * AJAX: Fetch the latest subscription details for a given user.
     */
    public function userSubscription($userId)
    {
        $user = User::findOrFail($userId);

        $active = $user->subscriptions()
            ->active()
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->with('plan')
            ->first();

        $upcoming = $user->subscriptions()
            ->upcoming()
            ->orderBy('activates_at')
            ->with('plan')
            ->get();

        return response()->json([
            'active' => $active ? [
                'id' => $active->id,
                'plan' => $active->plan?->name,
                'remaining_sessions' => $active->remaining_sessions,
                'valid_until' => optional($active->valid_until)->format('Y-m-d'),
                'activated_at' => optional($active->activated_at)->format('Y-m-d'),
            ] : null,
            'upcoming' => $upcoming->map(function (Subscription $subscription) {
                return [
                    'id' => $subscription->id,
                    'plan' => $subscription->plan?->name,
                    'activates_at' => optional($subscription->activates_at)->format('Y-m-d'),
                    'valid_until' => optional($subscription->valid_until)->format('Y-m-d'),
                ];
            }),
        ]);
    }

    /**
     * Export subscriptions to CSV.
     */
    public function export(): StreamedResponse
    {
        $fileName = 'subscriptions_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $subscriptions = Subscription::with(['user', 'plan'])->get();
        $columns = ['User', 'Email', 'Plan', 'Remaining Sessions', 'Valid Until', 'Status'];

        $callback = function () use ($subscriptions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($subscriptions as $s) {
                fputcsv($file, [
                    $s->user->name ?? '—',
                    $s->user->email ?? '—',
                    $s->plan->name ?? '—',
                    $s->remaining_sessions ?? 0,
                    optional($s->valid_until)->format('Y-m-d') ?? '—',
                    ucfirst($s->status ?? 'unknown'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
