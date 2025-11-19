<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClassEnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $classSchedules = ClassSchedule::withCount('users')
            ->with(['class', 'instructor'])
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        return view('admin.enrollments.index', compact('classSchedules'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $classSchedules = ClassSchedule::with(['class', 'instructor'])
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->get();
            
        $users = User::where('role', 'user')->orderBy('name')->get();
        
        return view('admin.enrollments.create', compact('classSchedules', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_schedule_id' => 'required|exists:class_schedules,id',
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        try {
            $classSchedule = ClassSchedule::findOrFail($validated['class_schedule_id']);
            
            // Attach users to the class schedule
            $classSchedule->users()->syncWithoutDetaching($validated['user_ids']);
            
            return redirect()->route('admin.enrollments.show', $classSchedule->id)
                ->with('success', 'Users enrolled successfully!');
                
        } catch (\Exception $e) {
            Log::error('Error enrolling users: ' . $e->getMessage());
            return back()->with('error', 'Error enrolling users. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $classSchedule = ClassSchedule::with(['users', 'class', 'instructor'])
            ->withCount('users')
            ->findOrFail($id);
            
        $enrolledUserIds = $classSchedule->users->pluck('id')->toArray();
        $availableUsers = User::where('role', 'user')
            ->whereNotIn('id', $enrolledUserIds)
            ->orderBy('name')
            ->get();
            
        return view('admin.enrollments.show', compact('classSchedule', 'availableUsers'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        try {
            $classSchedule = ClassSchedule::findOrFail($id);
            
            // Sync users for this class schedule
            $classSchedule->users()->sync($validated['user_ids']);
            
            return back()->with('success', 'Enrollments updated successfully!');
            
        } catch (\Exception $e) {
            Log::error('Error updating enrollments: ' . $e->getMessage());
            return back()->with('error', 'Error updating enrollments. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $classSchedule = ClassSchedule::findOrFail($id);
            $userId = request()->query('user_id');

            if (!$userId) {
                return back()->with('error', 'User ID is required.');
            }

            // Detach the user from the class schedule using the Eloquent relationship
            $classSchedule->users()->detach($userId);

            return back()->with('success', 'User unenrolled successfully!');

        } catch (\Exception $e) {
            Log::error('Error unenrolling user: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while unenrolling the user. Please try again.');
        }
    }
}
