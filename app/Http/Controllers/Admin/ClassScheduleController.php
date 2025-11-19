<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClassScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $classSchedules = ClassSchedule::with(['class', 'instructor'])
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        return view('admin.class-schedules.index', compact('classSchedules'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $classes = ClassModel::all();
        $instructors = User::where('role', 'instructor')->get();
        
        return view('admin.class-schedules.create', compact('classes', 'instructors'));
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
            'class_id' => 'required|exists:classes,id',
            'instructor_id' => 'required|exists:users,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'recurring' => 'sometimes|boolean',
            'day_of_week' => 'required_if:recurring,1|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
        ]);

        $schedule = ClassSchedule::create([
            'class_id' => $validated['class_id'],
            'instructor_id' => $validated['instructor_id'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'recurring' => $request->has('recurring') ? 1 : 0,
            'day_of_week' => $validated['day_of_week'] ?? null,
        ]);

        return redirect()->route('admin.zoom-meetings.create')
            ->with('success', 'Class schedule created successfully. You can now create a Zoom meeting for this schedule.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ClassSchedule  $classSchedule
     * @return \Illuminate\Http\Response
     */
    public function show(ClassSchedule $classSchedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ClassSchedule  $classSchedule
     * @return \Illuminate\Http\Response
     */
    public function edit(ClassSchedule $classSchedule)
    {
        $classes = ClassModel::all();
        $instructors = User::where('role', 'instructor')->get();

        return view('admin.class-schedules.edit', compact('classSchedule', 'classes', 'instructors'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ClassSchedule  $classSchedule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ClassSchedule $classSchedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ClassSchedule  $classSchedule
     * @return \Illuminate\Http\Response
     */
    public function destroy(ClassSchedule $classSchedule)
    {
        //
    }
}
