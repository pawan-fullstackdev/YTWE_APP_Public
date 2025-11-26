<?php

namespace App\Http\Controllers;

use App\Models\ZoomMeeting;
use App\Models\User;
use App\Services\ZoomService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ZoomController extends Controller
{
    protected $zoomService;

    public function __construct(ZoomService $zoomService)
    {
        $this->zoomService = $zoomService;
        $this->middleware('auth');
    }

    public function index()
    {
        $meetings = ZoomMeeting::orderBy('start_time', 'desc')->paginate(15);
        return view('zoom.index', compact('meetings'));
    }

    public function create()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('zoom.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'topic' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date|after:now',
            'duration' => 'required|integer|min:1|max:240',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        try {
            $zoomMeeting = $this->zoomService->createMeeting([
                'topic' => $validated['topic'],
                'description' => $validated['description'] ?? '',
                'start_time' => $validated['start_time'],
                'duration' => $validated['duration'],
            ]);

            $meeting = ZoomMeeting::create([
                'meeting_id' => $zoomMeeting['id'],
                'topic' => $zoomMeeting['topic'],
                'description' => $zoomMeeting['agenda'] ?? null,
                'start_time' => $zoomMeeting['start_time'],
                'duration' => $zoomMeeting['duration'],
                'join_url' => $zoomMeeting['join_url'],
                'start_url' => $zoomMeeting['start_url'] ?? null,
                'password' => $zoomMeeting['password'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $meeting->participants()->attach($validated['user_ids']);

            return redirect()->route('zoom.index')->with('success', 'Meeting created successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to create meeting', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to create meeting: ' . $e->getMessage());
        }
    }

    public function destroy(ZoomMeeting $zoom)
    {
        try {
            // Try to delete from Zoom (will succeed even if already deleted due to 3001 handling)
            $this->zoomService->deleteMeeting($zoom->meeting_id);
            
            // Soft delete from database
            $zoom->update(['sync_status' => 'deleted_on_zoom']);
            $zoom->delete();

            return redirect()->route('zoom.index')->with('success', 'Meeting deleted successfully!');
            
        } catch (\Exception $e) {
            Log::error('Failed to delete meeting', [
                'meeting_id' => $zoom->meeting_id,
                'error' => $e->getMessage()
            ]);
            
            // If Zoom API fails, still soft-delete locally
            $zoom->update(['sync_status' => 'error']);
            $zoom->delete();
            
            return redirect()->route('zoom.index')
                ->with('warning', 'Meeting removed from dashboard (Zoom sync may have failed)');
        }
    }

    public function syncMeetings()
    {
        try {
            $zoomData = $this->zoomService->listMeetings('scheduled');
            $meetings = $zoomData['meetings'] ?? [];

            // Get all Zoom meeting IDs
            $zoomMeetingIds = collect($meetings)->pluck('id')->toArray();

            // Update/Create meetings from Zoom
            foreach ($meetings as $meeting) {
                ZoomMeeting::withTrashed()->updateOrCreate(
                    ['meeting_id' => $meeting['id']],
                    [
                        'topic' => $meeting['topic'],
                        'start_time' => $meeting['start_time'],
                        'duration' => $meeting['duration'],
                        'join_url' => $meeting['join_url'],
                        'created_by' => Auth::id(),
                        'sync_status' => 'synced',
                        'last_synced_at' => now(),
                        'deleted_at' => null, // Restore if was soft-deleted
                    ]
                );
            }

            // Mark meetings deleted on Zoom (soft delete them)
            $deletedCount = ZoomMeeting::whereNotIn('meeting_id', $zoomMeetingIds)
                ->whereNull('deleted_at')
                ->update([
                    'sync_status' => 'deleted_on_zoom',
                    'deleted_at' => now(),
                ]);

            $syncedCount = count($meetings);
            $message = "Synced {$syncedCount} meeting(s) successfully!";
            if ($deletedCount > 0) {
                $message .= " {$deletedCount} meeting(s) were deleted on Zoom.";
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Failed to sync meetings', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to sync meetings: ' . $e->getMessage());
        }
    }
}
