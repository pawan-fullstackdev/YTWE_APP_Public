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
        $query = User::query()->with(['subscriptions' => fn($q) => $q->latest()]);

        // Filters
        switch ($type) {
            case 'active':
                $query->whereHas('subscriptions', function ($q) {
                    $q->active();
                });
                break;
            case 'instructor':
                $query->where('role', 'instructor');
                break;
            case 'admin':
                $query->where('role', 'admin');
                break;
        }

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $counts = [
            'total'      => User::count(),
            'active'     => User::whereHas('subscriptions', fn($q) => $q->active())->count(),
            'instructor' => User::where('role', 'instructor')->count(),
            'admin'      => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact('users', 'counts', 'type', 'search'));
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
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

            // Send welcome email with verification link
            \Mail::to($user->email)->send(new \App\Mail\WelcomeUser($user, $plainPassword));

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

        $attendanceHistory = MeetingAttendance::where('user_id', $user->id)
            ->with('zoomMeeting')
            ->orderByDesc('join_time')
            ->get();

        $stats = [
            'total_sessions' => $activeSubscription->remaining_sessions + ($activeSubscription->sessions_used ?? 0) ?? ($activeSubscription->plan->sessions ?? 0),
            'remaining_sessions' => $activeSubscription->remaining_sessions ?? 0,
            'used_sessions' => $activeSubscription->sessions_used ?? 0,
            'valid_until' => $activeSubscription->valid_until ?? null,
            'days_left' => $activeSubscription && $activeSubscription->valid_until ? Carbon::parse($activeSubscription->valid_until)->diffInDays(now()) : null,
        ];

        return view('admin.users.show', compact(
            'user',
            'subscriptionHistory',
            'activeSubscription',
            'attendanceHistory',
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

            if (!empty($validated['plan_id'])) {
                $plan = Plan::find($validated['plan_id']);
                $subscription = $this->lifecycleService->purchase($user, $plan, [
                    'mode' => $request->input('activation_mode', 'queue'),
                    'meta' => ['source' => 'admin_user_update'],
                ]);

                if ($subscription->status === Subscription::STATUS_ACTIVE) {
                    $user->notify(new SubscriptionConfirmedNotification($subscription));
                    $subscription->update(['confirmed_sent' => true]);
                }
            }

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
