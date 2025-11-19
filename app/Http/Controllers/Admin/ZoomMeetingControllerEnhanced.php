<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use App\Models\MeetingInvitation;
use App\Models\User;
use App\Models\MeetingAttendance;
use App\Models\Subscription;
use App\Services\ZoomService;
use App\Notifications\MeetingInvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ZoomMeetingControllerEnhanced extends Controller
{
    protected $zoomService;

    public function __construct(ZoomService $zoomService)
    {
        $this->zoomService = $zoomService;
        $this->middleware('admin');
    }

    /** 
     * Display a listing of the meetings.
     */
    public function index()
    {
        $meetings = ZoomMeeting::with(['creator', 'registrants'])
            ->withCount(['registrants', 'attendances'])
            ->latest('start_time')
            ->paginate(15);

        return view('admin.zoom-meetings.index', compact('meetings'));
    }

    /** 
     * Show the form for creating a new meeting.
     */
    public function create()
    {
        // Get all valid subscribers
        $validSubscribers = ZoomMeeting::getValidSubscribers();

        $schedules = ClassSchedule::with(['class', 'instructor'])
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->get();

        return view('admin.zoom-meetings.create', compact('validSubscribers', 'schedules'));
    }

    /**
     * Store a new Zoom meeting with auto-invite logic
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_schedule_id' => 'nullable|exists:class_schedules,id',
            'topic' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date|after:now',
            'duration' => 'required|integer|min:15|max:240',
            'meeting_type' => 'required|in:one-time,recurring',
            'recurrence_type' => 'required_if:meeting_type,recurring|in:daily,weekly',
            'recurrence_end_type' => 'required_if:meeting_type,recurring|in:date,occurrences',
            'end_date' => 'required_if:recurrence_end_type,date|nullable|date|after:start_time',
            'occurrences' => 'required_if:recurrence_end_type,occurrences|nullable|integer|min:1|max:50',
            'weekly_days' => 'nullable|string',
            'excluded_users' => 'nullable|array',
            'excluded_users.*' => 'exists:users,id',
            'manual_emails' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Prepare meeting data
            $meetingData = [
                'topic' => $validated['topic'],
                'description' => $validated['description'] ?? '',
                'start_time' => $validated['start_time'],
                'duration' => $validated['duration'],
            ];

            // Create meeting based on type
            if ($validated['meeting_type'] === 'recurring') {
                $meetingData['recurrence_type'] = $validated['recurrence_type'];
                
                if ($validated['recurrence_end_type'] === 'date') {
                    $meetingData['end_date'] = $validated['end_date'];
                } else {
                    $meetingData['occurrences'] = $validated['occurrences'];
                }

                if ($validated['recurrence_type'] === 'weekly' && !empty($validated['weekly_days'])) {
                    $meetingData['weekly_days'] = $validated['weekly_days'];
                }

                $zoomMeeting = $this->zoomService->createRecurringMeeting($meetingData);
            } else {
                $zoomMeeting = $this->zoomService->createMeeting($meetingData);
            }

            $storedStartTime = isset($zoomMeeting['start_time'])
                ? Carbon::parse($zoomMeeting['start_time'], $zoomMeeting['timezone'] ?? config('app.timezone', 'UTC'))
                    ->setTimezone(config('app.timezone', 'UTC'))
                : Carbon::parse($validated['start_time'], config('app.timezone', 'UTC'));

            // Store meeting in database
            $meeting = ZoomMeeting::create([
                'class_schedule_id' => $validated['class_schedule_id'],
                'meeting_id' => $zoomMeeting['id'],
                'meeting_uuid' => $zoomMeeting['uuid'] ?? null,
                'topic' => $zoomMeeting['topic'],
                'description' => $zoomMeeting['agenda'] ?? null,
                'start_time' => $storedStartTime,
                'duration' => $zoomMeeting['duration'],
                'join_url' => $zoomMeeting['join_url'] ?? null,
                'start_url' => $zoomMeeting['start_url'] ?? null,
                'password' => $zoomMeeting['password'] ?? null,
                'settings' => $zoomMeeting['settings'] ?? null,
                'status' => 'scheduled',
                'created_by' => Auth::id(),
                'meeting_type' => $validated['meeting_type'],
                'recurrence_pattern' => $validated['meeting_type'] === 'recurring' ? [
                    'type' => $validated['recurrence_type'],
                    'end_type' => $validated['recurrence_end_type'],
                    'end_date' => $validated['end_date'] ?? null,
                    'occurrences' => $validated['occurrences'] ?? null,
                    'weekly_days' => $validated['weekly_days'] ?? null,
                ] : null,
            ]);

            // Auto-invite valid subscribers
            $this->autoInviteSubscribers($meeting, $validated['excluded_users'] ?? [], $validated['manual_emails'] ?? '');

            DB::commit();

            return redirect()->route('admin.zoom-meetings.index')
                ->with('success', 'Zoom meeting created successfully with auto-invitations sent!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Zoom create failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withInput()->with('error', 'Failed: ' . $e->getMessage());
        }
    }

    /**
     * Auto-invite valid subscribers to a meeting
     */
    protected function autoInviteSubscribers(ZoomMeeting $meeting, array $excludedUserIds = [], string $manualEmails = '')
    {
        $invitedCount = 0;
        
        // Get valid subscribers
        $validSubscribers = ZoomMeeting::getValidSubscribers()
            ->whereNotIn('id', $excludedUserIds);

        foreach ($validSubscribers as $user) {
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

                // Track invitation
                MeetingInvitation::create([
                    'zoom_meeting_id' => $meeting->id,
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);

                $invitedCount++;
            } catch (\Exception $e) {
                Log::error('Failed to invite user', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Handle manual emails
        if (!empty($manualEmails)) {
            $emails = array_filter(array_map('trim', explode(',', $manualEmails)));
            
            foreach ($emails as $email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                try {
                    $registrantResponse = $this->zoomService->addRegistrant($meeting->meeting_id, [
                        'email' => $email,
                        'first_name' => 'Guest',
                    ]);

                    ZoomMeetingRegistrant::create([
                        'zoom_meeting_id' => $meeting->id,
                        'meeting_id' => $meeting->meeting_id,
                        'email' => $email,
                        'first_name' => 'Guest',
                        'registrant_id' => $registrantResponse['registrant_id'] ?? null,
                        'join_url' => $registrantResponse['join_url'] ?? $meeting->join_url,
                        'personalized_join_url' => $registrantResponse['join_url'] ?? null,
                        'status' => 'registered',
                        'is_auto' => false,
                        'is_manual' => true,
                        'is_recurring_exempt' => $meeting->isRecurring(), // One-time access for recurring
                    ]);

                    $invitedCount++;
                } catch (\Exception $e) {
                    Log::error('Failed to invite manual email', [
                        'email' => $email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        Log::info("Auto-invited {$invitedCount} users to meeting {$meeting->id}");
    }

    /** 
     * Show the details of a meeting.
     */
    public function show(ZoomMeeting $zoomMeeting)
    {
        $zoomMeeting->load(['creator', 'registrants.user', 'attendances.user']);
        return view('admin.zoom-meetings.show', compact('zoomMeeting'));
    }

    /**
     * Show invited users for a meeting
     */
    public function invitedUsers(ZoomMeeting $zoomMeeting)
    {
        $registrants = $zoomMeeting->registrants()
            ->with('user.subscription.plan')
            ->get();

        return view('admin.zoom-meetings.invited-users', compact('zoomMeeting', 'registrants'));
    }

    /**
     * Show attendance report for a meeting
     */
    public function attendanceReport(ZoomMeeting $zoomMeeting)
    {
        $attendances = $zoomMeeting->attendances()
            ->with('user')
            ->get();

        $registrantsCount = $zoomMeeting->registrants()->count();
        $attendanceCount = $attendances->count();
        $attendanceRate = $registrantsCount > 0 ? round(($attendanceCount / $registrantsCount) * 100, 2) : 0;
        $noShowRate = 100 - $attendanceRate;
        $avgDuration = $attendances->avg('duration') ?? 0;

        $analytics = [
            'total_invited' => $registrantsCount,
            'total_attended' => $attendanceCount,
            'attendance_rate' => $attendanceRate,
            'no_show_rate' => $noShowRate,
            'avg_duration' => round($avgDuration / 60, 2), // Convert to minutes
        ];

        return view('admin.zoom-meetings.attendance-report', compact('zoomMeeting', 'attendances', 'analytics'));
    }

    /**
     * Export attendance report
     */
    public function exportAttendance(ZoomMeeting $zoomMeeting, $format = 'csv')
    {
        $attendances = $zoomMeeting->attendances()->with('user')->get();

        if ($format === 'csv') {
            $filename = "attendance_{$zoomMeeting->meeting_id}_" . now()->format('Y-m-d') . ".csv";
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function() use ($attendances, $zoomMeeting) {
                $file = fopen('php://output', 'w');
                
                // Header
                fputcsv($file, ['Meeting', $zoomMeeting->topic]);
                fputcsv($file, ['Date', $zoomMeeting->start_time->format('Y-m-d H:i:s')]);
                fputcsv($file, []);
                fputcsv($file, ['Name', 'Email', 'Join Time', 'Leave Time', 'Duration (minutes)']);
                
                // Data
                foreach ($attendances as $attendance) {
                    fputcsv($file, [
                        $attendance->user->name ?? 'N/A',
                        $attendance->user->email ?? 'N/A',
                        $attendance->join_time ? $attendance->join_time->format('Y-m-d H:i:s') : 'N/A',
                        $attendance->leave_time ? $attendance->leave_time->format('Y-m-d H:i:s') : 'N/A',
                        round($attendance->duration / 60, 2),
                    ]);
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // PDF export
        $pdf = Pdf::loadView('admin.zoom-meetings.attendance-pdf', [
            'meeting' => $zoomMeeting,
            'attendances' => $attendances,
        ]);

        return $pdf->download("attendance_{$zoomMeeting->meeting_id}_" . now()->format('Y-m-d') . ".pdf");
    }

    /**
     * Sync registrants from Zoom
     */
    public function syncRegistrants(ZoomMeeting $zoomMeeting)
    {
        try {
            $zoomRegistrants = $this->zoomService->getRegistrants($zoomMeeting->meeting_id);
            $syncedCount = 0;

            foreach ($zoomRegistrants as $zoomReg) {
                ZoomMeetingRegistrant::updateOrCreate(
                    [
                        'zoom_meeting_id' => $zoomMeeting->id,
                        'email' => $zoomReg['email'],
                    ],
                    [
                        'meeting_id' => $zoomMeeting->meeting_id,
                        'first_name' => $zoomReg['first_name'] ?? 'User',
                        'registrant_id' => $zoomReg['id'] ?? null,
                        'join_url' => $zoomReg['join_url'] ?? null,
                        'status' => $zoomReg['status'] ?? 'registered',
                    ]
                );
                $syncedCount++;
            }

            return back()->with('success', "Synced {$syncedCount} registrants from Zoom.");
        } catch (\Exception $e) {
            Log::error('Failed to sync registrants', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to sync: ' . $e->getMessage());
        }
    }

    /**
     * Resend invitation to a specific registrant
     */
    public function resendInvitation(ZoomMeeting $zoomMeeting, ZoomMeetingRegistrant $registrant)
    {
        try {
            if ($registrant->user) {
                $registrant->user->notify(new MeetingInvitationNotification($zoomMeeting, $registrant->personalized_join_url));
                $registrant->markInvitationSent();
                
                return back()->with('success', 'Invitation resent successfully!');
            }
            
            return back()->with('error', 'Cannot resend invitation to manual email.');
        } catch (\Exception $e) {
            Log::error('Failed to resend invitation', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to resend: ' . $e->getMessage());
        }
    }

    /** 
     * Show the form for editing a meeting.
     */
    public function edit(ZoomMeeting $zoomMeeting)
    {
        if ($zoomMeeting->is_past) {
            return redirect()
                ->route('admin.zoom-meetings.show', $zoomMeeting)
                ->with('error', 'Cannot edit past meetings.');
        }

        $validSubscribers = ZoomMeeting::getValidSubscribers();
        $selectedUsers = $zoomMeeting->registrants()->where('is_auto', true)->pluck('user_id')->toArray();

        return view('admin.zoom-meetings.edit', compact('zoomMeeting', 'validSubscribers', 'selectedUsers'));
    }

    /**
     * Update the meeting in Zoom + database.
     */
    public function update(Request $request, ZoomMeeting $zoomMeeting)
    {
        $validated = $request->validate([
            'topic' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date|after:now',
            'duration' => 'required|integer|min:15|max:240',
        ]);

        try {
            $this->zoomService->updateMeeting($zoomMeeting->meeting_id, [
                'topic' => $validated['topic'],
                'description' => $validated['description'] ?? '',
                'start_time' => $validated['start_time'],
                'duration' => $validated['duration'],
            ]);

            $zoomMeeting->update([
                'topic' => $validated['topic'],
                'description' => $validated['description'],
                'start_time' => $validated['start_time'],
                'duration' => $validated['duration'],
            ]);

            return redirect()->route('admin.zoom-meetings.show', $zoomMeeting)
                ->with('success', 'Meeting updated successfully on Zoom and locally.');
        } catch (\Exception $e) {
            Log::error('Zoom update failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Delete a meeting from Zoom + database.
     */
    public function destroy(ZoomMeeting $zoomMeeting)
    {
        try {
            $this->zoomService->deleteMeeting($zoomMeeting->meeting_id);
            $zoomMeeting->delete();

            return redirect()->route('admin.zoom-meetings.index')
                ->with('success', 'Meeting deleted from Zoom and database.');
        } catch (\Exception $e) {
            Log::error('Zoom delete failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to delete meeting: ' . $e->getMessage());
        }
    }

    /**
     * Manual full sync
     */
    public function sync()
    {
        try {
            Log::info('Manual Zoom sync triggered.');
            \Artisan::call('zoom:sync-meetings', ['--force' => true]);

            $output = trim(\Artisan::output());
            
            return redirect()->route('admin.zoom-meetings.index')
                ->with('success', 'Sync completed successfully!');
        } catch (\Exception $e) {
            Log::error('Zoom sync failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }

    /**
     * Sync attendance from Zoom
     */
    public function syncAttendance($id)
    {
        try {
            $meeting = ZoomMeeting::findOrFail($id);
            $meetingUUID = $meeting->uuid ?? $meeting->meeting_uuid ?? null;

            if (!$meetingUUID) {
                return back()->with('error', 'Meeting UUID not found.');
            }

            $participants = $this->zoomService->getMeetingParticipants($meetingUUID);

            if (empty($participants)) {
                return back()->with('error', 'No participants found for this meeting.');
            }

            $count = 0;

            foreach ($participants as $p) {
                if (empty($p['user_email'])) continue;

                $user = User::where('email', $p['user_email'])->first();
                if (!$user) continue;

                $attendance = MeetingAttendance::updateOrCreate(
                    [
                        'zoom_meeting_id' => $meeting->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'join_time' => Carbon::parse($p['join_time'])->setTimezone('Asia/Kolkata'),
                        'leave_time' => Carbon::parse($p['leave_time'])->setTimezone('Asia/Kolkata'),
                        'duration' => $p['duration'] ?? 0,
                        'status' => 'joined',
                    ]
                );

                if ($attendance->wasRecentlyCreated) {
                    $this->deductUserSession($user);
                }

                $count++;
            }

            $meeting->refresh()->updateParticipantCount();

            return back()->with('success', "✅ Attendance synced for {$count} participants.");
        } catch (\Exception $e) {
            Log::error('Zoom attendance sync failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Attendance sync failed: ' . $e->getMessage());
        }
    }

    /**
     * Deduct one session from active subscription
     */
    private function deductUserSession(User $user)
    {
        $subscription = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 0)
            ->where('valid_until', '>=', now())
            ->orderByDesc('created_at')
            ->first();

        if (!$subscription) return;

        $subscription->decrement('remaining_sessions');

        if ($subscription->remaining_sessions <= 0) {
            $subscription->update([
                'status' => 'expired',
                'valid_until' => now(),
            ]);
        }

        Log::info("✅ Deducted 1 session from user {$user->email}");
    }
}
