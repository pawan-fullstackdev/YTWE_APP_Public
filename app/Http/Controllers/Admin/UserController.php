<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\MeetingAttendance;
use App\Services\SubscriptionLifecycleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Notifications\SubscriptionConfirmedNotification; // ✅ Added for subscription email

class UserController extends Controller
{
    public function __construct(private SubscriptionLifecycleService $lifecycleService)
    {
    }

    /**
     * Display a listing of the users with filters and search
     */
    public function index(Request $request, $type = null)
    {
        $latestSubscriptionIds = Subscription::selectRaw('MAX(id) as latest_id, user_id')
            ->groupBy('user_id');

        $query = User::query()
            ->leftJoinSub($latestSubscriptionIds, 'latest_subscription_ids', function ($join) {
                $join->on('latest_subscription_ids.user_id', '=', 'users.id');
            })
            ->leftJoin('subscriptions as latest_subscription', 'latest_subscription.id', '=', 'latest_subscription_ids.latest_id')
            ->leftJoin('plans as latest_plan', 'latest_plan.id', '=', 'latest_subscription.plan_id')
            ->select('users.*',
                'latest_subscription.status as latest_status',
                'latest_subscription.plan_id as latest_plan_id',
                'latest_plan.name as latest_plan_name');

        // Filters
        switch ($type) {
            case 'active':
                $query->where('latest_subscription.status', 'active')
                      ->where('latest_subscription.remaining_sessions', '>', 0)
                      ->where(function ($q) {
                          $q->whereNull('latest_subscription.valid_until')
                            ->orWhere('latest_subscription.valid_until', '>', now());
                      });
                break;
            case 'instructor':
                $query->where('users.role', 'instructor');
                break;
            case 'admin':
                $query->where('users.role', 'admin');
                break;
        }

        $search = $request->get('search');

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%$search%")
                  ->orWhere('users.email', 'like', "%$search%");
            });
        }

        $filterRole = $request->get('filter_role');
        if ($filterRole) {
            $query->where('users.role', $filterRole);
        }

        $filterStatus = $request->get('filter_status');
        if ($filterStatus) {
            if ($filterStatus === 'none') {
                $query->whereNull('latest_subscription.status');
            } elseif ($filterStatus === 'active') {
                $query->where('latest_subscription.status', 'active')
                      ->where('latest_subscription.remaining_sessions', '>', 0)
                      ->where(function ($q) {
                          $q->whereNull('latest_subscription.valid_until')
                            ->orWhere('latest_subscription.valid_until', '>', now());
                      });
            } else {
                $query->where('latest_subscription.status', $filterStatus);
            }
        }

        $filterPlan = $request->get('filter_plan');
        if ($filterPlan) {
            if ($filterPlan === 'none') {
                $query->whereNull('latest_plan.id');
            } else {
                $query->where('latest_plan.id', $filterPlan);
            }
        }

        $sortableColumns = [
            'name'   => 'users.name',
            'email'  => 'users.email',
            'role'   => 'users.role',
            'plan'   => 'latest_plan.name',
            'status' => 'latest_subscription.status',
        ];

        $sortBy = $request->get('sort_by');
        $sortDir = $request->get('sort_dir', 'asc');
        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'asc';
        }

        if ($sortBy && isset($sortableColumns[$sortBy])) {
            $query->orderBy($sortableColumns[$sortBy], $sortDir);
        } else {
            // Default: sort by name A-Z
            $sortBy = 'name';
            $sortDir = 'asc';
            $query->orderBy('users.name', 'asc');
        }

        $perPage = $request->input('per_page', 10);
        $users = $query->with(['subscriptions.plan'])
            ->paginate($perPage)
            ->withQueryString();

        $counts = [
            'total'      => User::count(),
            'active'     => User::whereHas('subscriptions', fn($q) => $q->active())->count(),
            'instructor' => User::where('role', 'instructor')->count(),
            'admin'      => User::where('role', 'admin')->count(),
        ];

        $roles = User::query()
            ->select('role')
            ->whereNotNull('role')
            ->distinct()
            ->orderBy('role')
            ->pluck('role');

        $statuses = Subscription::query()
            ->select('status')
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        $plans = Plan::orderBy('name')->pluck('name', 'id');

        return view('admin.users.index', compact(
            'users',
            'counts',
            'type',
            'search',
            'roles',
            'statuses',
            'plans',
            'sortBy',
            'sortDir',
            'filterRole',
            'filterStatus',
            'filterPlan',
            'perPage'
        ));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $plans = Plan::all();
        return view('admin.users.create', compact('plans'));
    }

    /**
     * Store new user manually
     */
    public function store(Request $request)
    {
        Log::info('Admin User Store Hit', $request->all());

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20', // Changed to nullable based on model default being null, though UI says required? UI has * but controller has required. Let's keep required if UI demands it.
            'role' => 'required|string|in:user,instructor,admin',
            'password' => 'nullable|string|min:6',
            'plan_id' => 'nullable|exists:plans,id',
        ]);

        try {
            // Generate password
            $plainPassword = $validated['password'] ?? 'password123';
            
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'password' => Hash::make($plainPassword),
                'email_verified_at' => null, // Not verified initially
            ]);

            // Generate verification URL
            $verificationUrl = \URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(60),
                ['id' => $user->id, 'hash' => sha1($user->email)]
            );

            // Send welcome email with verification link
            \Mail::to($user->email)->send(new \App\Mail\WelcomeUser($user, $verificationUrl));

            // Assign plan (optional)
            if (!empty($validated['plan_id'])) {
                $plan = Plan::find($validated['plan_id']);
                $subscription = $this->lifecycleService->purchase($user, $plan, [
                    'mode' => 'start_now',
                    'meta' => ['source' => 'admin_user_store'],
                ]);

                if ($subscription->status === Subscription::STATUS_ACTIVE) {
                    $user->notify(new SubscriptionConfirmedNotification($subscription));
                    $subscription->update(['confirmed_sent' => true]);
                }
            }

            return redirect()->route('admin.users.index')->with('success', '✅ User created successfully. Welcome email sent with verification link.');
        } catch (\Exception $e) {
            Log::error('User creation failed', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Error creating user: ' . $e->getMessage());
        }
    }

    /**
     * Download CSV Template for bulk import
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="user_import_template.csv"',
        ];

        $columns = ['name', 'email', 'phone', 'role', 'plan_id', 'password'];

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fputcsv($file, ['John Doe', 'john@example.com', '9876543210', 'user', '1', 'password123']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk import users from a CSV file
     */
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $file = $request->file('file');
        $created = 0;
        $skipped = 0;
        $failed = 0;
        $errors = [];

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle, 1000, ',');

            if (!$header || !in_array('email', $header)) {
                return back()->with('error', 'Invalid file format. "email" column is required.');
            }

            $header = array_map('strtolower', $header);

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                $data = @array_combine($header, $row);
                if (!$data || empty($data['email'])) {
                    $failed++;
                    $errors[] = 'Missing email or malformed row.';
                    continue;
                }

                // Skip duplicate emails
                if (User::where('email', $data['email'])->exists()) {
                    $skipped++;
                    continue;
                }

                // Validation
                $validator = Validator::make($data, [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email',
                    'phone' => 'required|string|max:20',
                    'role' => 'nullable|in:user,instructor,admin',
                    'plan_id' => 'nullable|exists:plans,id',
                ]);

                if ($validator->fails()) {
                    $failed++;
                    $errors[] = "Validation failed for {$data['email']}";
                    continue;
                }

                try {
                    $user = User::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'] ?? null,
                        'role' => $data['role'] ?? 'user',
                        'password' => Hash::make($data['password'] ?? 'password123'),
                    ]);

                    // Optional plan
                    if (!empty($data['plan_id'])) {
                        $plan = Plan::find($data['plan_id']);
                        $subscription = $this->lifecycleService->purchase($user, $plan, [
                            'mode' => 'start_now',
                            'meta' => ['source' => 'admin_user_import'],
                        ]);

                        if ($subscription->status === Subscription::STATUS_ACTIVE) {
                            $user->notify(new SubscriptionConfirmedNotification($subscription));
                            $subscription->update(['confirmed_sent' => true]);
                        }
                    }

                    $created++;
                } catch (\Exception $e) {
                    Log::error('Bulk import failed', ['error' => $e->getMessage()]);
                    $failed++;
                    $errors[] = "Failed to import {$data['email']}: " . $e->getMessage();
                }
            }

            fclose($handle);
        }

        $summary = "✅ Bulk upload complete! {$created} created, {$skipped} skipped, {$failed} failed.";

        return redirect()
            ->route('admin.users.index')
            ->with('success', $summary)
            ->with('details', $errors);
    }

    /**
     * Show user details
     */
    public function show(User $user)
    {
        $subscriptionHistory = Subscription::where('user_id', $user->id)
            ->with('plan')
            ->orderByDesc('created_at')
            ->get();

        $activeSubscription = Subscription::where('user_id', $user->id)
            ->active()
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        // CHANGED: Fetch detailed usage history (Redemptions) instead of just attendance
        // This includes both Live Classes and Recording Access
        $redemptions = \App\Models\SubscriptionRedemption::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(15); 

        // Calculate specific stats
        $totalSessions = 0;
        $usedSessions = 0;
        $remainingSessions = 0;
        $validUntil = null;
        $daysLeft = null;

        if ($activeSubscription) {
            $usedSessions = $activeSubscription->sessions_used ?? 0;
            $remainingSessions = $activeSubscription->remaining_sessions ?? 0;
            $totalSessions = $usedSessions + $remainingSessions;
            $validUntil = $activeSubscription->valid_until ?? null;
            $daysLeft = $validUntil ? Carbon::parse($validUntil)->diffInDays(now()) : null;
        }

        // Detailed Stats
        $attendanceCount = \App\Models\SubscriptionRedemption::where('user_id', $user->id)->where('source', 'zoom_attendance')->count();
        $recordingCount = \App\Models\SubscriptionRedemption::where('user_id', $user->id)->where('source', 'recording_access')->count();

        $stats = [
            'total_sessions' => $totalSessions,
            'remaining_sessions' => $remainingSessions,
            'used_sessions' => $usedSessions,
            'valid_until' => $validUntil,
            'days_left' => $daysLeft,
            'attendance_count' => $attendanceCount,
            'recording_count' => $recordingCount,
        ];

        return view('admin.users.show', compact(
            'user',
            'subscriptionHistory',
            'activeSubscription',
            'redemptions', // Passed instead of attendanceHistory
            'stats'
        ));
    }

    /**
     * Edit user
     */
    public function edit(User $user)
    {
        $plans = Plan::all();
        $user->load('subscriptions');
        return view('admin.users.edit', compact('user', 'plans'));
    }

    /**
     * Update user info
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'role' => 'required|string|in:user,instructor,admin',
            'password' => 'nullable|string|min:6',
            'plan_id' => 'nullable|exists:plans,id',
        ]);

        try {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
            ]);

            if ($request->has('mark_email_verified') && $request->input('mark_email_verified')) {
                $user->forceFill([
                    'email_verified_at' => now(),
                ])->save();
            }

            // Plan assignment is now handled via dedicated Assign Plan flow
            // to prevent accidental subscriptions during profile updates.

            return redirect()->route('admin.users.index')->with('success', '✅ User updated successfully.');
        } catch (\Exception $e) {
            Log::error('User update failed', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Error updating user: ' . $e->getMessage());
        }
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', '🗑️ User deleted successfully.');
        } catch (\Exception $e) {
            Log::error('User deletion failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error deleting user: ' . $e->getMessage());
        }
    }
}
