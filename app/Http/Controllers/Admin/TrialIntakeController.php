<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrialIntake;
use Illuminate\Http\Request;

class TrialIntakeController extends Controller
{
    /**
     * Display a listing of trial intakes.
     */
    public function index()
    {
        $intakes = TrialIntake::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.trial-intakes.index', compact('intakes'));
    }

    /**
     * Display the specified trial intake.
     */
    public function show(TrialIntake $trialIntake)
    {
        $trialIntake->load('user');
        
        return view('admin.trial-intakes.show', compact('trialIntake'));
    }
}
