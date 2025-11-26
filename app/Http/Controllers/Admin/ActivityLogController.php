<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        // Check for OTP authentication
        if (!$request->session()->has('activity_log_auth')) {
            return redirect()->route('admin.activity-logs.otp.request');
        }
        
        // Check session expiry (15 minutes)
        $authTime = $request->session()->get('activity_log_auth_time');
        if (!$authTime || now()->diffInMinutes($authTime) >= 15) {
            $request->session()->forget(['activity_log_auth', 'activity_log_auth_time']);
            return redirect()->route('admin.activity-logs.otp.request')
                ->with('error', 'Session expired. Please verify again.');
        }

        $query = ActivityLog::query();

        // Filters
        if ($request->filled('user')) {
            $query->where('user_email', 'like', '%' . $request->user . '%')
                  ->orWhere('user_name', 'like', '%' . $request->user . '%');
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $logs = $query->latest()->paginate(20)->withQueryString();
        
        // Get categories for filter dropdown
        $categories = \App\Helpers\ActivityLogger::getActionCategories();

        if ($request->ajax()) {
            return view('admin.activity-logs.partials.logs-list', compact('logs'))->render();
        }

        return view('admin.activity-logs.index', compact('logs', 'categories'));
    }
}
