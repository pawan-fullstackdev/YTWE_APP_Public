<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminZoomMeetingCreatedMail;
use App\Models\ClassSchedule;
use App\Models\ZoomMeeting;
use App\Models\ZoomMeetingRegistrant;
use App\Models\MeetingInvitation;
use App\Models\User;
use App\Models\MeetingAttendance;
use App\Models\Subscription;
use App\Services\ZoomService;
use App\Services\SubscriptionUsageService;
use App\Notifications\MeetingInvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ZoomMeetingController extends Controller
{
    protected $zoomService;
    protected SubscriptionUsageService $subscriptionUsageService;
    protected string $meetingTimezone = 'Asia/Kolkata';

    public function __construct(ZoomService $zoomService, SubscriptionUsageService $subscriptionUsageService)
    {
        $this->zoomService = $zoomService;
        $this->subscriptionUsageService = $subscriptionUsageService;
        $this->middleware('admin');
    }

    private function validateMeetingRequest(Request $request, ?int $meetingId = null): array
    {
        $rules = [
            'topic' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date|after:now',
            'duration' => 'required|integer|min:15|max:240',
            'meeting_type' => 'required|in:one-time,recurring',
            'recurrence_type' => 'required_if:meeting_type,recurring|in:daily,weekly',
            'recurrence_end_type' => 'required_if:meeting_type,recurring|in:date,occurrences',
            'end_date' => 'nullable|date|after:start_time',
            'occurrences' => 'nullable|integer|min:1|max:50',
            'weekly_days' => 'nullable|array',
            'weekly_days.*' => 'string',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
            'manual_emails' => 'nullable|string',
            'recording_enabled' => 'nullable|boolean',
            'require_registration' => 'nullable|boolean',
        ];

        if ($meetingId) {
            $rules['meeting_id'] = 'sometimes';
        }

        return $request->validate($rules);
    }

    private function normalizeWeeklyDays($days): array
    {
        if (empty($days)) {
            return [];
        }

        $map = [
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
            'sunday' => 7,
        ];

        return collect($days)
            ->map(fn ($day) => strtolower(trim($day)))
            ->filter(fn ($day) => array_key_exists($day, $map))
            ->map(fn ($day) => $map[$day])
            ->unique()
            ->values()
            ->toArray();
    }

    private function expandWeeklyDays(?array $days): array
    {
        if (empty($days)) {
            return [];
        }

        $reverseMap = [
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday',
        ];

        return collect($days)
            ->map(fn ($day) => (int) $day)
            ->filter(fn ($day) => isset($reverseMap[$day]))
            ->map(fn ($day) => $reverseMap[$day])
            ->values()
            ->toArray();
    }

    private function parseMeetingStart(string $value): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse($value, $this->meetingTimezone);
    }

    private function convertZoomStartTime(array $zoomMeeting): \Carbon\Carbon
    {
        $zoomTimezone = $zoomMeeting['timezone'] ?? $this->meetingTimezone;

        return \Carbon\Carbon::parse($zoomMeeting['start_time'], $zoomTimezone)
            ->setTimezone(config('app.timezone', 'UTC'));
    }

    /** 
     * Display a listing of the meetings.
     */
    public function index(Request $request)
    {
        $query = ZoomMeeting::with(['creator', 'registrants'])
            ->withCount(['registrants', 'attendances']);

        // Apply filters
        $filter = $request->get('filter', 'all');
        
        if ($filter === 'upcoming') {
            $query->where('start_time', '>', now());
        } elseif ($filter === 'completed') {
            $query->where('start_time', '<', now());
        }

        $meetings = $query->latest('start_time')->paginate(15);

        // Calculate stats
        $totalMeetings = ZoomMeeting::count();
        $upcomingCount = ZoomMeeting::where('start_time', '>', now())->count();
        $completedCount = ZoomMeeting::where('start_time', '<', now())->count();
        $totalParticipants = ZoomMeeting::sum('participants_count');

        return view('admin.zoom-meetings.index', compact('meetings', 'totalMeetings', 'upcomingCount', 'completedCount', 'totalParticipants'));
    }

    /**
     * Sync Zoom cloud recordings for a meeting into the local recordings table.
     */
    public function syncRecordings(ZoomMeeting $zoomMeeting)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Syncing recordings is disabled in demo mode.');
        }

        try {
            $this->zoomService->syncCloudRecordingsForMeeting($zoomMeeting);

            return back()->with('success', 'Cloud recordings synced from Zoom for this meeting.');
        } catch (\Exception $e) {
            Log::error('Failed to sync cloud recordings', [
                'zoom_meeting_id' => $zoomMeeting->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to sync recordings: ' . $e->getMessage());
        }
    }

    /**
     * Delete a specific cloud recording for a meeting.
     */
    public function deleteCloudRecording(ZoomMeeting $zoomMeeting, \App\Models\Recording $recording)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Deleting recordings is disabled in demo mode.');
        }
        try {
            $this->zoomService->deleteCloudRecording($zoomMeeting, $recording);

            return back()->with('success', 'Recording deleted from Zoom and removed from the system.');
        } catch (\Exception $e) {
            Log::error('Failed to delete cloud recording', [
                'zoom_meeting_id' => $zoomMeeting->id,
                'recording_id'    => $recording->id,
                'error'           => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to delete recording: ' . $e->getMessage());
        }
    }

    /** 
     * Show the form for creating a new meeting.
     */
    public function create()
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Meeting creation is disabled in demo mode.');
        }
        // Get all valid subscribers
        $validSubscribers = ZoomMeeting::getValidSubscribers();
        
        // Pass as $users for the view
        $users = $validSubscribers;
        $manualEmails = '';
        $recordingEnabled = false;
        $requiresRegistration = false;
        $selectedUsers = $users->pluck('id')->toArray();

        return view('admin.zoom-meetings.create', compact(
            'users',
            'manualEmails',
            'recordingEnabled',
            'requiresRegistration',
            'selectedUsers'
        ));
    }

    /**
     * Store a new Zoom meeting with auto-invite logic
     */
    public function store(Request $request)
    {
        if (config('app.demo_mode')) {
            return back()->withInput()->with('error', 'Meeting creation is disabled in demo mode.');
        }

        Log::info('=== CREATE MEETING STARTED ===');
        Log::info('Request Data:', $request->all());
        
        $validated = $this->validateMeetingRequest($request);

        $startTime = $this->parseMeetingStart($validated['start_time']);
        $duration = (int) $validated['duration'];
        // $requiresRegistration = $request->boolean('require_registration');
        // ENFORCE REGISTRATION for all new meetings to ensure unique join links
        $requiresRegistration = true;
        $normalizedWeeklyDays = $this->normalizeWeeklyDays($validated['weekly_days'] ?? []);
        $weeklyDaysCsv = !empty($normalizedWeeklyDays) ? implode(',', $normalizedWeeklyDays) : null;

        if (
            $validated['meeting_type'] === 'recurring'
            && ($validated['recurrence_type'] ?? null) === 'weekly'
            && empty($normalizedWeeklyDays)
        ) {
            return back()
                ->withInput()
                ->withErrors(['weekly_days' => 'Please select at least one day for a weekly recurring meeting.']);
        }

        Log::info('Parsed meeting scheduling details:', [
            'start_time_input' => $validated['start_time'],
            'start_time_parsed' => $startTime->toDateTimeString(),
            'duration_minutes' => $duration,
            'require_registration' => $requiresRegistration,
        ]);

        if ($duration < 15) {
            return back()->withInput()->with('error', 'Meeting must be at least 15 minutes long.');
        }

        if ($duration > 240) {
            return back()->withInput()->with('error', 'Meeting cannot be longer than 4 hours.');
        }
        
        // Validate recurring meeting fields
        if ($validated['meeting_type'] === 'recurring') {
            if ($validated['recurrence_end_type'] === 'date' && empty($validated['end_date'])) {
                return back()->withInput()->withErrors(['end_date' => 'The end date field is required when recurrence end type is date.']);
            }
            if ($validated['recurrence_end_type'] === 'occurrences' && empty($validated['occurrences'])) {
                return back()->withInput()->withErrors(['occurrences' => 'The occurrences field is required when recurrence end type is occurrences.']);
            }
        }

        Log::info('Validation passed:', $validated);

        DB::beginTransaction();
        try {
            // Prepare meeting data
            $meetingData = [
                'topic' => $validated['topic'],
                'description' => $validated['description'] ?? '',
                'start_time' => $startTime->copy()->format('Y-m-d\TH:i:s'),
                'duration' => $duration,
                'auto_recording' => $request->boolean('recording_enabled') ? 'cloud' : 'none',
                'require_registration' => $requiresRegistration,
                'timezone' => $this->meetingTimezone,
            ];

            // Create meeting based on type
            Log::info('Meeting Data prepared:', $meetingData);
            
            if ($validated['meeting_type'] === 'recurring') {
                $meetingData['recurrence_type'] = $validated['recurrence_type'];
                
                if ($validated['recurrence_end_type'] === 'date') {
                    $meetingData['end_date'] = $validated['end_date'];
                } else {
                    $meetingData['occurrences'] = $validated['occurrences'];
                }

                if ($validated['recurrence_type'] === 'weekly' && $weeklyDaysCsv) {
                    $meetingData['weekly_days'] = $weeklyDaysCsv;
                }

                $meetingData['require_registration'] = $requiresRegistration;

                Log::info('Creating RECURRING meeting via Zoom API');
                $zoomMeeting = $this->zoomService->createRecurringMeeting($meetingData);
            } else {
                Log::info('Creating ONE-TIME meeting via Zoom API');
                $zoomMeeting = $this->zoomService->createMeeting($meetingData);
            }

            Log::info('Zoom API Response:', $zoomMeeting);

            // Determine the start time to store (Zoom may omit it for recurring meetings)
            $storedStartTime = isset($zoomMeeting['start_time'])
                ? $this->convertZoomStartTime($zoomMeeting)
                : $startTime->copy()->setTimezone(config('app.timezone', 'UTC'));

            // Store meeting in database
            $meeting = ZoomMeeting::create([
                'meeting_id' => $zoomMeeting['id'],
                'uuid' => $zoomMeeting['uuid'] ?? null,
                'topic' => $zoomMeeting['topic'],
                'description' => $zoomMeeting['agenda'] ?? null,
                'start_time' => $storedStartTime,
                'duration' => $zoomMeeting['duration'],
                'join_url' => $zoomMeeting['join_url'] ?? null,
                'start_url' => $zoomMeeting['start_url'] ?? null,
                'password' => $zoomMeeting['password'] ?? null,
                'settings' => $zoomMeeting['settings'] ?? [],
                'status' => 'scheduled',
                'created_by' => Auth::id(),
                'meeting_type' => $validated['meeting_type'],
                'participants_count' => 0,
                'recurrence_pattern' => $validated['meeting_type'] === 'recurring' ? [
                    'type' => $validated['recurrence_type'] ?? null,
                    'end_type' => $validated['recurrence_end_type'] ?? null,
                    'end_date' => $validated['end_date'] ?? null,
                    'occurrences' => $validated['occurrences'] ?? null,
                    'weekly_days' => $this->expandWeeklyDays($normalizedWeeklyDays),
                    'weekly_days_raw' => $normalizedWeeklyDays,
                ] : null,
            ]);

            Log::info('Meeting saved to database with ID: ' . $meeting->id);

            // Auto-invite valid subscribers
            Log::info('Starting auto-invite process');
            $invitedCount = $this->autoInviteSubscribers($meeting, $validated['user_ids'] ?? [], $validated['manual_emails'] ?? '');
            Log::info('Auto-invite completed. Invited: ' . $invitedCount . ' users');

            $meeting->participants_count = $invitedCount;
            $meeting->save();

            DB::commit();

            // Admin email notification about new meeting (if configured)
            if (config('mail.admin_to')) {
                Mail::to(config('mail.admin_to'))->send(new AdminZoomMeetingCreatedMail($meeting));
            }

            Log::info('=== CREATE MEETING SUCCESS ===');
            return redirect()->route('admin.zoom-meetings.index')
                ->with('success', 'Zoom meeting created successfully! Invited ' . $invitedCount . ' users.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('=== CREATE MEETING FAILED ===');
            Log::error('Error: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());
            return back()->withInput()->with('error', 'Failed: ' . $e->getMessage());
        }
    }

    /**
     * Auto-invite valid subscribers to a meeting
     */
    protected function autoInviteSubscribers(ZoomMeeting $meeting, array $selectedUserIds = [], string $manualEmails = '')
    {
        $invitedCount = 0;
        
        // Get valid subscribers
        $validSubscribers = ZoomMeeting::getValidSubscribers();

        if (!empty($selectedUserIds)) {
            $validSubscribers = $validSubscribers->whereIn('id', $selectedUserIds);
        }

        Log::info('Found ' . $validSubscribers->count() . ' valid subscribers to invite');

        // Prepare batch array
        $batchRegistrants = [];
        $userMap = []; // map email -> user object

        foreach ($validSubscribers as $user) {
            $nameParts = explode(' ', $user->name ?? 'User', 2);
            $batchRegistrants[] = [
                'email' => $user->email,
                'first_name' => $nameParts[0],
                'last_name' => $nameParts[1] ?? $nameParts[0],
            ];
            $userMap[$user->email] = $user;
        }

        Log::info('Batch registering ' . count($batchRegistrants) . ' users');

        // Execute batch registration
        $zoomRegistrants = $this->zoomService->batchAddRegistrants($meeting->meeting_id, $batchRegistrants);

        // Process results
        foreach ($zoomRegistrants as $zReg) {
            $email = $zReg['email'] ?? null;
            $joinUrl = $zReg['join_url'] ?? $meeting->join_url;
            $registrantId = $zReg['registrant_id'] ?? null;
            
            if ($email && isset($userMap[$email])) {
                $user = $userMap[$email];
                
                try {
                     $registrant = ZoomMeetingRegistrant::create([
                        'zoom_meeting_id' => $meeting->id,
                        'user_id' => $user->id,
                        'meeting_id' => $meeting->meeting_id,
                        'email' => $email,
                        'first_name' => $user->name,
                        'registrant_id' => $registrantId,
                        'join_url' => $joinUrl,
                        'personalized_join_url' => $registrantId ? $joinUrl : null,
                        'status' => 'registered', // Batch is typically auto-approved if specified
                        'is_auto' => true,
                        'is_manual' => false,
                    ]);

                    $user->notifyNow(new MeetingInvitationNotification($meeting, $joinUrl ?: $meeting->join_url));
                    $registrant->markInvitationSent();

                    MeetingInvitation::create([
                        'zoom_meeting_id' => $meeting->id,
                        'user_id' => $user->id,
                        'email' => $email,
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);

                    $invitedCount++;
                } catch (\Exception $e) {
                    Log::error('Failed to persist user after batch: ' . $email, ['error' => $e->getMessage()]);
                }
            }
        }

        // Handle manual emails
        if (!empty($manualEmails)) {
            $emails = array_filter(array_map('trim', explode(',', $manualEmails)));
            Log::info('Processing ' . count($emails) . ' manual emails');
            
            $guestBatch = [];
            foreach ($emails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $guestBatch[] = [
                        'email' => $email,
                        'first_name' => 'Guest',
                        'last_name' => 'User',
                    ];
                }
            }

            if (!empty($guestBatch)) {
                // Execute batch registration (Auto-Approve enabled)
                // This ensures "Invited" status guests are immediately Approved
                $guestResults = $this->zoomService->batchAddRegistrants($meeting->meeting_id, $guestBatch);

                foreach ($guestResults as $zReg) {
                    $email = $zReg['email'] ?? null;
                    $joinUrl = $zReg['join_url'] ?? $meeting->join_url;
                    $registrantId = $zReg['registrant_id'] ?? null;

                    if ($email) {
                        try {
                            $registrant = ZoomMeetingRegistrant::create([
                                'zoom_meeting_id' => $meeting->id,
                                'meeting_id' => $meeting->meeting_id,
                                'email' => $email,
                                'first_name' => 'Guest',
                                'registrant_id' => $registrantId,
                                'join_url' => $joinUrl,
                                'personalized_join_url' => $registrantId ? $joinUrl : null,
                                'status' => 'registered', // Batch is typically auto-approved if specified
                                'is_auto' => false,
                                'is_manual' => true,
                                'is_recurring_exempt' => $meeting->isRecurring(),
                            ]);

                            // User Requirement: "MUST GOT THE EMAIL"
                            // We explicitly send our custom notification with the unique link
                            Notification::route('mail', $email)->notifyNow(
                                new MeetingInvitationNotification($meeting, $joinUrl ?: $meeting->join_url, 'Guest')
                            );
                            $registrant->markInvitationSent();

                            MeetingInvitation::create([
                                'zoom_meeting_id' => $meeting->id,
                                'user_id' => null,
                                'email' => $email,
                                'status' => 'sent',
                                'sent_at' => now(),
                            ]);

                            $invitedCount++;
                        } catch (\Exception $e) {
                            Log::error('Failed to persist manual guest: ' . $email, ['error' => $e->getMessage()]);
                        }
                    }
                }
            }
        }

        Log::info("Auto-invited {$invitedCount} users to meeting {$meeting->id}");
        return $invitedCount;
    }

    /** 
     * Show the details of a meeting.
     */
    public function show(ZoomMeeting $zoomMeeting)
    {
        $zoomMeeting->load(['creator', 'registrants.user', 'attendances.user']);
        $zoomMeeting->setRelation(
            'attendances',
            $zoomMeeting->attendances
                ->sortByDesc(fn (MeetingAttendance $attendance) => $attendance->join_time ?? now())
                ->values()
        );

        // Fetch Zoom cloud recordings for completed meetings (if any)
        $recordings = [];
        if ($zoomMeeting->is_past) {
            $primaryIdentifier = $zoomMeeting->uuid
                ?? $zoomMeeting->meeting_uuid
                ?? $zoomMeeting->meeting_id;

            if ($primaryIdentifier) {
                $recordings = $this->zoomService->getCloudRecordingsForMeeting(
                    $primaryIdentifier,
                    $zoomMeeting->meeting_id,
                    $zoomMeeting->start_time
                );
            }
        }

        $registrants = $zoomMeeting->registrants()->with('user')->orderByDesc('created_at')->get();
        $attendanceCount = $zoomMeeting->attendances()->count();

        return view('admin.zoom-meetings.show', [
            'zoomMeeting' => $zoomMeeting,
            'recordings' => $recordings,
            'registrants' => $registrants,
            'registrantCount' => $registrants->count(),
            'attendanceCount' => $attendanceCount,
            'displayParticipantCount' => $zoomMeeting->start_time->isFuture() ? $registrants->count() : $attendanceCount,
        ]);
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
        $attendanceCount = $attendances->where('status', 'joined')->count();
        $totalParticipants = $attendances->count();
        $attendanceRate = $registrantsCount > 0
            ? round(($attendanceCount / $registrantsCount) * 100, 2)
            : ($totalParticipants > 0 ? 100 : 0);
        $noShowRate = max(0, 100 - $attendanceRate);
        $avgDuration = $attendances->avg('duration') ?? 0;

        $analytics = [
            'total_invited' => $registrantsCount,
            'total_attended' => $totalParticipants,
            'attendance_rate' => $attendanceRate,
            'no_show_rate' => $noShowRate,
            'avg_duration' => round($avgDuration / 60, 2), // Convert to minutes
        ];

        // Fetch Zoom cloud recordings for completed meetings (if any)
        $recordings = [];
        if ($zoomMeeting->is_past) {
            $primaryIdentifier = $zoomMeeting->uuid
                ?? $zoomMeeting->meeting_uuid
                ?? $zoomMeeting->meeting_id;

            if ($primaryIdentifier) {
                $recordings = $this->zoomService->getCloudRecordingsForMeeting(
                    $primaryIdentifier,
                    $zoomMeeting->meeting_id,
                    $zoomMeeting->start_time
                );
            }
        }

        return view('admin.zoom-meetings.attendance-report', [
            'zoomMeeting' => $zoomMeeting,
            'attendances' => $attendances,
            'analytics' => $analytics,
            'recordings' => $recordings,
        ]);
    }

    /**
     * Export attendance report
     */
    public function exportAttendance(ZoomMeeting $zoomMeeting, $format = 'csv')
    {
        $attendances = $zoomMeeting->attendances()->with('user')->get();

        if (in_array($format, ['csv', 'xlsx'], true)) {
            $extension = $format === 'xlsx' ? 'csv' : $format;
            $filename = "attendance_{$zoomMeeting->meeting_id}_" . now()->format('Y-m-d') . ".{$extension}";

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($attendances, $zoomMeeting) {
                $file = fopen('php://output', 'w');

                fputcsv($file, ['Meeting', $zoomMeeting->topic]);
                fputcsv($file, ['Date', $zoomMeeting->start_time->format('Y-m-d H:i:s')]);
                fputcsv($file, []);
                fputcsv($file, ['Name', 'Email', 'Join Time', 'Leave Time', 'Duration (minutes)', 'Type']);

                foreach ($attendances as $attendance) {
                    fputcsv($file, [
                        $attendance->display_name,
                        $attendance->display_email ?? 'N/A',
                        optional($attendance->join_time)?->format('Y-m-d H:i:s') ?? 'N/A',
                        optional($attendance->leave_time)?->format('Y-m-d H:i:s') ?? 'N/A',
                        round(($attendance->duration ?? 0) / 60, 2),
                        $attendance->user ? 'Portal User' : 'Guest',
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        if ($format === 'pdf') {
            if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                return redirect()->back()->with(
                    'error',
                    'PDF export requires barryvdh/laravel-dompdf. Please install the package or export as CSV.'
                );
            }

            $pdf = Pdf::loadView('admin.zoom-meetings.attendance-pdf', [
                'meeting' => $zoomMeeting,
                'attendances' => $attendances,
            ]);

            return $pdf->download("attendance_{$zoomMeeting->meeting_id}_" . now()->format('Y-m-d') . ".pdf");
        }

        return redirect()->back()->with('error', 'Unsupported export format. Please export as CSV.');
    }

    /**
     * Sync registrants from Zoom
     */
    public function syncRegistrants(ZoomMeeting $zoomMeeting)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Syncing registrants is disabled in demo mode.');
        }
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
        if (config('app.demo_mode')) {
            return back()->with('error', 'Resending invitations is disabled in demo mode.');
        }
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
        if (config('app.demo_mode')) {
            return back()->with('error', 'Editing meetings is disabled in demo mode.');
        }
        if ($zoomMeeting->is_past) {
            return redirect()
                ->route('admin.zoom-meetings.show', $zoomMeeting)
                ->with('error', 'Cannot edit past meetings.');
        }

        $users = ZoomMeeting::getValidSubscribers();
        $selectedUsers = $zoomMeeting->registrants()
            ->where('is_auto', true)
            ->pluck('user_id')
            ->filter()
            ->toArray();

        $excludedUserIds = [];
        $manualEmails = $zoomMeeting->registrants()
            ->where('is_manual', true)
            ->pluck('email')
            ->implode(', ');

        $settings = $zoomMeeting->settings ?? [];
        $requiresRegistration = (bool) (data_get($settings, 'approval_type') == 1 || data_get($settings, 'registration_type') == 1);
        $recordingEnabled = data_get($settings, 'auto_recording') === 'cloud';

        $recurrencePattern = $zoomMeeting->recurrence_pattern ?? [];
        $weeklyDaysRaw = data_get($recurrencePattern, 'weekly_days_raw');
        $weeklyDays = data_get($recurrencePattern, 'weekly_days', $this->expandWeeklyDays($weeklyDaysRaw));

        return view('admin.zoom-meetings.edit', compact(
            'zoomMeeting',
            'users',
            'selectedUsers',
            'excludedUserIds',
            'manualEmails',
            'requiresRegistration',
            'recordingEnabled',
            'recurrencePattern',
            'weeklyDaysRaw',
            'weeklyDays'
        ));
    }

    /**
     * Update the meeting in Zoom + database.
     */
    public function update(Request $request, ZoomMeeting $zoomMeeting)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Updating meetings is disabled in demo mode.');
        }
        $validated = $this->validateMeetingRequest($request, $zoomMeeting->id);

        try {
            $normalizedWeeklyDays = $this->normalizeWeeklyDays($validated['weekly_days'] ?? []);
            $weeklyDaysCsv = !empty($normalizedWeeklyDays) ? implode(',', $normalizedWeeklyDays) : null;
            $requiresRegistration = $request->boolean('require_registration');
            $startTime = $this->parseMeetingStart($validated['start_time']);

            if (
                $validated['meeting_type'] === 'recurring'
                && ($validated['recurrence_type'] ?? null) === 'weekly'
                && empty($normalizedWeeklyDays)
            ) {
                return back()
                    ->withInput()
                    ->withErrors(['weekly_days' => 'Please select at least one day for a weekly recurring meeting.']);
            }

            // ENFORCE REGISTRATION on update as well
            $requiresRegistration = true;
            
            $payload = array_merge($validated, [
                'weekly_days' => $weeklyDaysCsv,
                'auto_recording' => $request->boolean('recording_enabled') ? 'cloud' : 'none',
                'start_time' => $startTime->copy()->format('Y-m-d\TH:i:s'),
                'timezone' => $this->meetingTimezone,
                'require_registration' => $requiresRegistration,
            ]);

            $this->zoomService->updateMeeting($zoomMeeting->meeting_id, $payload);

            $zoomMeeting->update([
                'topic' => $validated['topic'],
                'description' => $validated['description'] ?? null,
                'start_time' => $startTime->copy()->setTimezone(config('app.timezone', 'UTC')),
                'duration' => $validated['duration'],
                'meeting_type' => $validated['meeting_type'],
                'recurrence_pattern' => $validated['meeting_type'] === 'recurring' ? [
                    'type' => $validated['recurrence_type'] ?? null,
                    'end_type' => $validated['recurrence_end_type'] ?? null,
                    'end_date' => $validated['end_date'] ?? null,
                    'occurrences' => $validated['occurrences'] ?? null,
                    'weekly_days' => $this->expandWeeklyDays($normalizedWeeklyDays),
                    'weekly_days_raw' => $normalizedWeeklyDays,
                ] : null,
                'settings' => array_merge($zoomMeeting->settings ?? [], [
                    'auto_recording' => $payload['auto_recording'],
                    'approval_type' => $validated['meeting_type'] === 'recurring' || $requiresRegistration ? 1 : 2,
                    'registration_type' => $validated['meeting_type'] === 'recurring' || $requiresRegistration ? 1 : 2,
                ]),
            ]);

            // Re-run invitations (auto + manual) to keep counts/emails updated
            $zoomMeeting->registrants()->delete();
            $invitedCount = $this->autoInviteSubscribers($zoomMeeting, $validated['user_ids'] ?? [], $validated['manual_emails'] ?? '');
            $zoomMeeting->participants_count = $invitedCount;
            $zoomMeeting->save();

            return redirect()->route('admin.zoom-meetings.show', $zoomMeeting)
                ->with('success', 'Meeting updated successfully on Zoom and locally. Invitations resent.');
        } catch (\Exception $e) {
            Log::error('Zoom update failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    /**
     * Get participants for a meeting (AJAX endpoint).
     */
    public function getParticipants($meeting)
    {
        try {
            Log::info('=== GET PARTICIPANTS CALLED ===', ['meeting_param' => $meeting]);
            
            // Find the meeting by ID
            $zoomMeeting = ZoomMeeting::find($meeting);
            
            if (!$zoomMeeting) {
                Log::error('Meeting not found', ['meeting_id' => $meeting]);
                return response()->json([
                    'error' => true,
                    'message' => 'Meeting not found'
                ], 404);
            }
            
            Log::info('Meeting found', [
                'id' => $zoomMeeting->id,
                'topic' => $zoomMeeting->topic,
                'start_time' => $zoomMeeting->start_time,
                'is_upcoming' => $zoomMeeting->start_time > now()
            ]);
            
            $participants = [];
            
            // Check if meeting is upcoming or past
            if ($zoomMeeting->start_time > now()) {
                // Upcoming: Get invited participants (registrants)
                $registrants = $zoomMeeting->registrants;
                
                Log::info('Processing registrants', ['count' => $registrants->count()]);
                
                foreach ($registrants as $registrant) {
                    $name = 'Guest';
                    $email = 'N/A';
                    $type = 'Guest Registrant';

                    if ($registrant->user_id) {
                        $user = User::find($registrant->user_id);
                        if ($user) {
                            $name = $user->name;
                            $email = $user->email;
                            $type = 'Portal User';
                        }
                    }

                    if ($email === 'N/A' && $registrant->email) {
                        $email = $registrant->email;
                        $name = $registrant->first_name ?? $email;
                    }

                    $participants[] = [
                        'name' => $name,
                        'email' => $email,
                        'status' => 'invited',
                        'join_time' => null,
                        'duration' => null,
                        'type' => $type,
                    ];
                }
            } else {
                // Past: Get attendance records
                $attendances = $zoomMeeting->attendances;
                
                Log::info('Processing attendances', ['count' => $attendances->count()]);
                
                foreach ($attendances as $attendance) {
                    $name = $attendance->display_name;
                    $email = $attendance->display_email ?? 'N/A';
                    $type = $attendance->user ? 'Portal User' : 'Guest';

                    $participants[] = [
                        'name' => $name,
                        'email' => $email,
                        'status' => $attendance->status ?? 'unknown',
                        'join_time' => $attendance->join_time ? $attendance->join_time->format('M d, h:i A') : null,
                        'duration' => $attendance->duration ?? null,
                        'type' => $type,
                    ];
                }
            }
            
            Log::info('Returning participants', ['count' => count($participants)]);
            
            return response()->json([
                'success' => true,
                'participants' => $participants,
                'meeting_id' => $zoomMeeting->id,
                'meeting_topic' => $zoomMeeting->topic
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to get participants - EXCEPTION', [
                'meeting_param' => $meeting,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'details' => 'Check Laravel logs for more information'
            ], 500);
        }
    }

    /**
     * Show meeting-wise participants page.
     */
    public function participantsPage()
    {
        $meetings = ZoomMeeting::with(['registrants', 'attendances.user'])
            ->withCount([
                'registrants',
                'attendances as attended_count' => function($q) {
                    $q->where('status', 'joined');
                }
            ])
            ->latest('start_time')
            ->paginate(15);

        return view('admin.zoom-meetings.participants', compact('meetings'));
    }

    /**
     * List Zoom session recordings grouped by meeting.
     */
    public function recordingsIndex(Request $request)
    {
        $meetings = ZoomMeeting::where('start_time', '<', now())
            ->orderBy('start_time', 'desc')
            ->paginate(15);

        $recordingsByMeeting = [];

        foreach ($meetings as $meeting) {
            $primaryIdentifier = $meeting->uuid
                ?? $meeting->meeting_uuid
                ?? $meeting->meeting_id;

            if (!$primaryIdentifier) {
                $recordingsByMeeting[$meeting->id] = [];
                continue;
            }

            $recordings = $this->zoomService->getCloudRecordingsForMeeting(
                $primaryIdentifier,
                $meeting->meeting_id,
                $meeting->start_time
            );

            // Add meeting password to each recording file
            foreach ($recordings as &$recording) {
                $recording['meeting_password'] = $meeting->password;
            }

            $recordingsByMeeting[$meeting->id] = $recordings;
        }

        return view('admin.zoom-meetings.recordings', [
            'meetings' => $meetings,
            'recordingsByMeeting' => $recordingsByMeeting,
        ]);
    }

    /**
     * Delete a specific Zoom recording file for a meeting.
     */
    public function deleteRecording(ZoomMeeting $zoomMeeting, string $recordingId)
    {
        try {
            $this->zoomService->deleteRecording($zoomMeeting->meeting_id, $recordingId);

            return back()->with('success', 'Recording deleted from Zoom successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete Zoom recording', [
                'meeting_id' => $zoomMeeting->meeting_id,
                'recording_id' => $recordingId,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to delete recording: ' . $e->getMessage());
        }
    }


    /**
     * Delete a meeting from Zoom + database.
     */
    public function destroy(ZoomMeeting $zoomMeeting)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Deleting meetings is disabled in demo mode.');
        }
        try {
            // Try to delete from Zoom (will succeed even if already deleted due to 3001 handling)
            $this->zoomService->deleteMeeting($zoomMeeting->meeting_id);
            
            // Soft delete from database
            $zoomMeeting->update(['sync_status' => 'deleted_on_zoom']);
            $zoomMeeting->delete();

            return redirect()->route('admin.zoom-meetings.index')
                ->with('success', 'Meeting deleted from Zoom and database.');
                
        } catch (\Exception $e) {
            Log::error('Zoom delete failed', [
                'meeting_id' => $zoomMeeting->meeting_id,
                'error' => $e->getMessage()
            ]);
            
            // If Zoom API fails, still soft-delete locally
            $zoomMeeting->update(['sync_status' => 'error']);
            $zoomMeeting->delete();
            
            return redirect()->route('admin.zoom-meetings.index')
                ->with('warning', 'Meeting removed from dashboard (Zoom sync may have failed)');
        }
    }

    /**
     * Manual full sync - Comprehensive sync of meetings, attendance, and recordings
     */
    public function sync()
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Syncing meetings is disabled in demo mode.');
        }
        try {
            Log::info('Manual comprehensive Zoom sync triggered.');
            
            // Run comprehensive sync with all operations chained
            \Artisan::call('zoom:sync-meetings', [
                '--comprehensive' => true,
                '--force' => true,
                '--days' => 3,
            ]);

            $output = trim(\Artisan::output());
            Log::info('Zoom comprehensive sync artisan output', ['output' => $output]);

            // Parse results from output
            $message = 'Zoom sync completed successfully.';
            if (preg_match('/Meetings: (\d+) synced/', $output, $matches)) {
                $message = "Comprehensive sync complete: {$matches[1]} meetings";
            }
            if (preg_match('/Attendance: (\d+) meetings processed, (\d+) participants/', $output, $matches)) {
                $message .= ", {$matches[1]} attendance records, {$matches[2]} participants";
            }
            if (preg_match('/Recordings: (\d+) meetings processed/', $output, $matches)) {
                $message .= ", {$matches[1]} recordings synced";
            }

            return redirect()->route('admin.zoom-meetings.index')
                ->with('success', $message)
                ->with('show_deduction_report', true); // Flag to show report button
        } catch (\Exception $e) {
            Log::error('Zoom comprehensive sync failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }

    protected function extractSyncedCount(?string $output): ?int
    {
        if (!$output) {
            return null;
        }

        if (preg_match('/Total records processed:\s*(\d+)/i', $output, $matches)) {
            return (int) ($matches[1] ?? 0);
        }

        return null;
    }

    /**
     * Sync attendance from Zoom
     */
    public function syncAttendance($id)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Syncing attendance is disabled in demo mode.');
        }
        try {
            $meeting = ZoomMeeting::with(['registrants.user'])->findOrFail($id);

            $candidateIdentifier = $meeting->uuid
                ?? $meeting->meeting_uuid
                ?? $meeting->meeting_id;

            if (!$candidateIdentifier) {
                return back()->with('error', 'Meeting identifier not found for Zoom sync.');
            }

            $participants = $this->zoomService->getMeetingParticipants(
                $candidateIdentifier,
                $meeting->meeting_id,
                $meeting->start_time
            );

            if (empty($participants)) {
                return back()->with('error', 'No participants found for this meeting.');
            }

            $processedKeys = [];
            $syncedCount = 0;
            $matchedCount = 0;
            $convertTime = static function (?string $value) {
                if (empty($value)) {
                    return null;
                }

                try {
                    return Carbon::parse($value)->setTimezone('Asia/Kolkata');
                } catch (\Exception $exception) {
                    return null;
                }
            };

            foreach ($participants as $participant) {
                $rawEmail = $participant['user_email'] ?? $participant['email'] ?? null;
                $email = $rawEmail ? strtolower(trim($rawEmail)) : null;
                $name = trim($participant['name'] ?? '') ?: null;
                $registrantId = $participant['registrant_id'] ?? null;
                $participantId = $participant['id'] ?? $participant['participant_user_id'] ?? null;
                $zoomUserId = $participant['user_id'] ?? null;
                $joinTimeRaw = $participant['join_time'] ?? null;

                $uniqueKey = $participantId
                    ?? $registrantId
                    ?? $email;

                if (!$uniqueKey && $joinTimeRaw) {
                    $uniqueKey = md5(($participant['name'] ?? 'guest') . '|' . $joinTimeRaw);
                }

                if (!$uniqueKey) {
                    $uniqueKey = md5(json_encode([
                        $participant['name'] ?? 'guest',
                        $joinTimeRaw,
                        $participant['leave_time'] ?? null,
                        $participant['duration'] ?? null,
                    ]));
                }

                if (isset($processedKeys[$uniqueKey])) {
                    continue;
                }

                $processedKeys[$uniqueKey] = true;
                $syncedCount++;

                $generatedParticipantKey = null;
                if (!$participantId) {
                    $generatedParticipantKey = 'guest-' . $uniqueKey;
                    $participantId = $generatedParticipantKey;
                }

                $user = null;
                if ($email) {
                    $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
                }

                if (!$user && $registrantId) {
                    $registrant = $meeting->registrants->firstWhere('registrant_id', $registrantId);
                    if ($registrant && $registrant->user) {
                        $user = $registrant->user;
                        $email = $email ?: strtolower(trim($registrant->email ?? '')) ?: null;
                        $name = $name ?: ($registrant->first_name ?? $registrant->email ?? null);
                    }
                }

                $attendanceQuery = MeetingAttendance::where('zoom_meeting_id', $meeting->id);
                $hasLookupCriteria = false;

                if ($user) {
                    $attendanceQuery->where('user_id', $user->id);
                    $hasLookupCriteria = true;
                } elseif ($email) {
                    $attendanceQuery->where('zoom_email', $email);
                    $hasLookupCriteria = true;
                } elseif ($participantId) {
                    $attendanceQuery->where('zoom_participant_id', $participantId);
                    $hasLookupCriteria = true;
                } elseif ($zoomUserId) {
                    $attendanceQuery->where('zoom_user_id', $zoomUserId);
                    $hasLookupCriteria = true;
                } elseif ($registrantId) {
                    $attendanceQuery->where('zoom_registrant_id', $registrantId);
                    $hasLookupCriteria = true;
                }

                $joinTime = $convertTime($joinTimeRaw);
                if (!$hasLookupCriteria && $joinTime) {
                    $attendanceQuery->where('join_time', $joinTime->format('Y-m-d H:i:s'));
                    if ($name) {
                        $attendanceQuery->where(function ($q) use ($name) {
                            $q->where('zoom_name', $name)
                                ->orWhereHas('user', function ($userQuery) use ($name) {
                                    $userQuery->where('name', $name);
                                });
                        });
                    }
                    $hasLookupCriteria = true;
                }

                $attendance = $hasLookupCriteria ? $attendanceQuery->first() : null;

                if (!$attendance) {
                    $attendance = new MeetingAttendance([
                        'zoom_meeting_id' => $meeting->id,
                    ]);
                }

                $originalUserId = $attendance->user_id;

                $attendance->zoom_meeting_id = $meeting->id;
                $attendance->user_id = $user?->id;
                if ($email) {
                    $attendance->zoom_email = $email;
                }
                if ($name) {
                    $attendance->zoom_name = $name;
                }
                if ($participantId) {
                    $attendance->zoom_participant_id = $participantId;
                }
                if ($zoomUserId) {
                    $attendance->zoom_user_id = $zoomUserId;
                }
                if ($registrantId) {
                    $attendance->zoom_registrant_id = $registrantId;
                }
                $attendance->join_time = $joinTime;
                $attendance->leave_time = $convertTime($participant['leave_time'] ?? null);
                $attendance->duration = max(0, (int) ($participant['duration'] ?? 0));
                $attendance->status = 'joined';

                $attendance->save();

                if ($user) {
                    $matchedCount++;
                    // Update Streak
                    $user->updateStreak();

                    if (!$originalUserId) {
                        $this->subscriptionUsageService->consumeSessions($user, 1, [
                            'source' => 'zoom_attendance',
                            'zoom_meeting_id' => $meeting->id,
                            'zoom_meeting_meeting_id' => $meeting->meeting_id,
                            'meeting_attendance_id' => $attendance->id,
                        ]);
                    }
                }
            }

            $meeting->refresh()->updateParticipantCount();

            $message = "??? Attendance synced for {$syncedCount} participant" . ($syncedCount === 1 ? '' : 's') . '.';
            if ($matchedCount) {
                $message .= " Linked to {$matchedCount} portal user" . ($matchedCount === 1 ? '' : 's') . '.';
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Zoom attendance sync failed', [
                'meeting_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Attendance sync failed: ' . $e->getMessage());
        }
    }
    /**
     * Get session deduction report from most recent sync
     * Returns JSON data for modal display
     */
    public function getDeductionReport()
    {
        try {
            // Get deductions from the last attendance sync (last 5 minutes)
            $redemptions = \App\Models\SubscriptionRedemption::where('source', 'zoom_attendance')
                ->where('created_at', '>=', now()->subMinutes(5))
                ->with(['user', 'subscription.plan'])
                ->get();

            // Extract meeting IDs and find topics
            $meetingIds = $redemptions->map(fn($r) => $r->meta['zoom_meeting_id'] ?? null)->filter()->unique();
            $meetings = \App\Models\ZoomMeeting::whereIn('id', $meetingIds)->get()->keyBy('id');

            $data = $redemptions->map(function($r) use ($meetings) {
                $mId = $r->meta['zoom_meeting_id'] ?? null;
                $meeting = $meetings->get($mId);
                return [
                    'student' => $r->user?->name ?? 'Unknown',
                    'plan' => $r->subscription?->plan?->name ?? 'N/A',
                    'meeting' => $meeting?->topic ?? 'Unknown Meeting',
                    'deducted' => $r->sessions_used,
                    'remaining' => $r->remaining_after ?? $r->subscription?->remaining_sessions,
                ];
            });

            return response()->json([
                'success' => true,
                'deductions' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get deduction report', ['error' => $e->getMessage()]);
            return response()->json(['error' => true, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for adding participants to an existing meeting.
     */
    public function addParticipant(ZoomMeeting $zoomMeeting)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Adding participants is disabled in demo mode.');
        }
        // Get all valid subscribers
        $users = ZoomMeeting::getValidSubscribers();
        
        // Exclude those already invited
        $invitedUserIds = $zoomMeeting->registrants()
            ->where('is_auto', true)
            ->pluck('user_id')
            ->filter()
            ->toArray();
            
        $users = $users->whereNotIn('id', $invitedUserIds);

        return view('admin.zoom-meetings.add-participant', compact('zoomMeeting', 'users'));
    }

    /**
     * Store manual and bulk participants for an existing meeting.
     */
    public function storeParticipant(Request $request, ZoomMeeting $zoomMeeting)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Adding participants is disabled in demo mode.');
        }
        $validated = $request->validate([
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
            'manual_emails' => 'nullable|string',
        ]);

        try {
            // Re-use invitations logic (which handles both selected users and manual emails)
            $invitedCount = $this->autoInviteSubscribers(
                $zoomMeeting, 
                $validated['user_ids'] ?? [], 
                $validated['manual_emails'] ?? ''
            );

            // Increment local count
            $zoomMeeting->participants_count += $invitedCount;
            $zoomMeeting->save();

            return redirect()->route('admin.zoom-meetings.show', $zoomMeeting)
                ->with('success', "Successfully invited {$invitedCount} participants to the meeting.");
        } catch (\Exception $e) {
            Log::error('Failed to add participants to meeting', [
                'meeting_id' => $zoomMeeting->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Failed to add participants: ' . $e->getMessage());
        }
    }

    /**
     * Retry sending failed invitations
     */
    public function retryInvites(ZoomMeeting $zoomMeeting)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Retrying invitations is disabled in demo mode.');
        }
        try {
            $zoomMeeting->update(['invite_status' => 'processing']);
            
            // Re-run auto invite process - it handles skipping existing registrants
            $count = $this->autoInviteSubscribers($zoomMeeting);
            
            $zoomMeeting->update(['invite_status' => 'completed']);

            return back()->with('success', "Retried invitations. Processed {$count} users.");
        } catch (\Exception $e) {
            $zoomMeeting->update(['invite_status' => 'failed']);
            Log::error('Retry invites failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Retry failed: ' . $e->getMessage());
        }
    }

    /**
     * Bulk destroy meetings
     */
    public function bulkDestroy(Request $request)
    {
        if (config('app.demo_mode')) {
            return back()->with('error', 'Bulk deleting meetings is disabled in demo mode.');
        }
        $ids = explode(',', $request->input('ids'));

        if (empty($ids)) {
            return back()->with('error', 'No items selected.');
        }

        try {
            ZoomMeeting::whereIn('id', $ids)->delete();
            return back()->with('success', 'Selected meetings deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Bulk delete failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error deleting meetings: ' . $e->getMessage());
        }
    }
}

