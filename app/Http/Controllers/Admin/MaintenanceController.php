<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class MaintenanceController extends Controller
{
    /**
     * Clear application caches (config, route, view, app cache).
     * Admin-only route, triggered from the dashboard.
     */
    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Application cache cleared successfully.');
    }
}
