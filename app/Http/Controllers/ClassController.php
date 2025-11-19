<?php

namespace App\Http\Controllers;

use App\Models\ClassSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassSchedule::with('instructor')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $instructors = User::where('role', 'instructor')->get();
        return view('admin.classes.create', compact('instructors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
            'schedule' => 'required|string',
            'duration' => 'required|integer|min:1',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        ClassSchedule::create($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function show(ClassSchedule $class)
    {
        return view('admin.classes.show', compact('class'));
    }

    public function edit(ClassSchedule $class)
    {
        $instructors = User::where('role', 'instructor')->get();
        return view('admin.classes.edit', compact('class', 'instructors'));
    }

    public function update(Request $request, ClassSchedule $class)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
            'schedule' => 'required|string',
            'duration' => 'required|integer|min:1',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        $class->update($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(ClassSchedule $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
