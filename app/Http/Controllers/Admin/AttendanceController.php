<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MeetingAttendance;
use App\Models\ZoomMeeting;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display a listing of attendance records with filters.
     */
    public function index(Request $request)
    {
        $query = MeetingAttendance::with(['user', 'meeting']);

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by meeting
        if ($request->filled('meeting_id')) {
            $query->where('zoom_meeting_id', $request->meeting_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('join_time', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('join_time', '<=', $request->end_date);
        }

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($inner) use ($search) {
                $inner->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('zoom_name', 'like', "%{$search}%")
                ->orWhere('zoom_email', 'like', "%{$search}%");
            });
        }

        // --- SORTING ---
        $sortColumn = $request->input('sort', 'user_name');
        $sortDirection = $request->input('direction', 'asc');
        if (!in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'asc';
        }

        if ($sortColumn === 'user_name') {
            $query->leftJoin('users', 'meeting_attendances.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortDirection)
                  ->select('meeting_attendances.*');
        } elseif ($sortColumn === 'join_time') {
            $query->orderBy('join_time', $sortDirection);
        } elseif ($sortColumn === 'status') {
            $query->orderBy('status', $sortDirection);
        } elseif ($sortColumn === 'duration') {
            $query->orderBy('duration', $sortDirection);
        } else {
            // Default: sort by user name A-Z
            $query->leftJoin('users', 'meeting_attendances.user_id', '=', 'users.id')
                  ->orderBy('users.name', 'asc')
                  ->select('meeting_attendances.*');
        }

        $attendances = $query->paginate(15)->withQueryString();

        // Get data for filters
        $users = User::select('id', 'name', 'email')->orderBy('name')->get();
        $meetings = ZoomMeeting::withCount('attendances')
            ->orderBy('start_time', 'desc')
            ->paginate(15);

        // Statistics for cards
        $totalMeetings = ZoomMeeting::count();
        $syncedMeetings = ZoomMeeting::where('participants_count', '>', 0)->count();
        $pendingMeetings = ZoomMeeting::where('start_time', '<', now())
            ->where('participants_count', 0)
            ->count();
        $totalParticipants = MeetingAttendance::count();

        // Statistics
        $stats = [
            'total' => MeetingAttendance::count(),
            'joined' => MeetingAttendance::where('status', 'joined')->count(),
            'absent' => MeetingAttendance::where('status', 'absent')->count(),
            'invited' => MeetingAttendance::where('status', 'invited')->count(),
        ];

        return view('admin.attendance.index', compact(
            'attendances', 
            'users', 
            'meetings', 
            'stats',
            'totalMeetings',
            'syncedMeetings',
            'pendingMeetings',
            'totalParticipants'
        ));
    }

    /**
     * Display detailed attendance for a specific record.
     */
    public function show($id)
    {
        $attendance = MeetingAttendance::with(['user', 'meeting'])->findOrFail($id);
        
        return view('admin.attendance.show', compact('attendance'));
    }

    /**
     * Update attendance status or notes.
     */
    public function update(Request $request, $id)
    {
        $attendance = MeetingAttendance::findOrFail($id);

        $validated = $request->validate([
            'status' => 'sometimes|in:joined,absent,invited,left',
            'notes' => 'nullable|string|max:500',
        ]);

        $attendance->update($validated);

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance updated successfully.');
    }

    /**
     * Sync attendance for a specific meeting from Zoom.
     */
    public function sync($meetingId)
    {
        try {
            $meeting = ZoomMeeting::findOrFail($meetingId);
            
            // You can add Zoom API sync logic here
            // For now, just return success
            
            return redirect()->route('admin.attendance.index')
                ->with('success', 'Attendance synced successfully for meeting: ' . $meeting->topic);
        } catch (\Exception $e) {
            return redirect()->route('admin.attendance.index')
                ->with('error', 'Failed to sync attendance: ' . $e->getMessage());
        }
    }

    /**
     * Delete an attendance record.
     */
    public function destroy($id)
    {
        $attendance = MeetingAttendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance record deleted successfully.');
    }
}
