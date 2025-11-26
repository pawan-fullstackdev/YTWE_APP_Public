<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLogOtp;
use App\Mail\ActivityLogOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ActivityLogOtpController extends Controller
{
    private $allowedEmail = 'csenerds@gmail.com';

    public function showRequestForm()
    {
        return view('admin.activity-logs.otp-request');
    }

    public function sendOtp(Request $request)
    {
        // Use hardcoded allowed email
        $email = $this->allowedEmail;

        // Rate limiting: Check recent requests
        $recentRequests = ActivityLogOtp::where('email', $email)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($recentRequests >= 5) {
            return back()->withErrors(['email' => 'Too many attempts. Please try again in an hour.']);
        }

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP
        ActivityLogOtp::create([
            'email' => $email,
            'otp' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10),
        ]);

        // Send Email
        try {
            Mail::to($email)->send(new ActivityLogOtpMail($otp));
        } catch (\Exception $e) {
            // Log the actual error
            \Log::error('OTP Email Send Failed: ' . $e->getMessage());
            
            // For debugging purposes, we'll show the error if app is in debug mode, otherwise generic message
            $errorMessage = config('app.debug') 
                ? 'Failed to send email: ' . $e->getMessage() 
                : 'Failed to send email. Please check mail configuration.';
                
            return back()->withErrors(['email' => $errorMessage]);
        }

        return redirect()->route('admin.activity-logs.otp.verify')
            ->with('success', 'OTP sent to registered admin email.');
    }

    public function showVerifyForm()
    {
        return view('admin.activity-logs.otp-verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6'
        ]);

        // Find valid OTP
        $otpRecord = ActivityLogOtp::where('email', $this->allowedEmail)
            ->where('used_at', null)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otpRecord || !Hash::check($request->otp, $otpRecord->otp)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        // Mark as used
        $otpRecord->update(['used_at' => now()]);

        // Set session
        $request->session()->put('activity_log_auth', true);
        $request->session()->put('activity_log_auth_time', now());

        return redirect()->route('admin.activity-logs.index')
            ->with('success', 'Authentication successful.');
    }
}
