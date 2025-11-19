<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Display a listing of plans.
     */
    public function index()
    {
        $plans = Plan::latest()->paginate(10);
        return view('admin.plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new plan.
     */
    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'sessions' => 'required|integer|min:1',
        'validity_days' => 'required|integer|min:1',
        'price' => 'required|numeric|min:0',
        'recommended_for' => 'nullable|string',
    ]);

    Plan::create($validated);

    return redirect()->route('admin.plans.index')->with('success', 'Plan created successfully.');
    }


    /**
     * Show the form for editing a specific plan.
     */
    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    /**
     * Update a specific plan in storage.
     */
    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sessions' => 'required|integer|min:1',
            'validity_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'recommended_for' => 'nullable|string|max:1000',
        ]);

        $plan->update($validated);

        return redirect()->route('admin.plans.index')
            ->with('success', '✅ Plan updated successfully!');
    }

    /**
     * Remove the specified plan.
     */
    public function destroy(Plan $plan)
    {
        $plan->delete();

        return redirect()->route('admin.plans.index')
            ->with('success', '🗑️ Plan deleted successfully!');
    }
}
