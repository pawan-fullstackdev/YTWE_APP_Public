<?php

use App\Http\Controllers\ProfileController;
use App\Services\ZoomMeetingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\ZoomService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Full, complete application routes file for your project ??? includes:
| - all test/debug routes
| - zoom debug + test routes
| - admin group with users, plans, classes, class-schedules, zoom-meetings, enrollments
|
*/
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Main application routes file for your project ??? includes:
| - auth & dashboard routes
| - user and admin route groups
| - zoom meetings, subscriptions, attendance, etc.
|
*/

/** ------------------------------------------------------------------
 * Main Application Routes (preserve your existing auth & admin group)
 * ------------------------------------------------------------------ */

use App\Http\Controllers\ZoomController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ZoomMeetingController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\MaintenanceController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Remote Cron Trigger (Strictly Silent for cron-job.org)
Route::get('/system/cron', function () {
    // 0. Disable Debug Mode
    config(['app.debug' => false]);

    // 1. Secure Secret Check
    $secret = config('services.cron.secret') ?? config('app.key');
    
    abort_unless(
        hash_equals((string)$secret, (string)request('key')),
        403,
        'Unauthorized'
    );

    // 2. Execution Lock (Prevent overlapping runs)
    if (! cache()->add('cron_lock', true, 300)) {
        return response('OK', 200);
    }
    
    try {
        // 3. Run Artisan WITHOUT Output
        \Illuminate\Support\Facades\Artisan::call('automation:run', [], new \Symfony\Component\Console\Output\NullOutput());
    } finally {
        // Always release lock
        cache()->forget('cron_lock');
    }

    return response('OK', 200)->header('Content-Type', 'text/plain');

})->middleware('throttle:cron')->name('system.cron');

// Secure Backup Download Link (Used by email notifications)
Route::get('/system/backups/download/{filename}/{token}', function ($filename, $token) {
    // 1. Validate Token (HMAC of filename using APP_KEY)
    $expectedToken = hash_hmac('sha256', $filename, config('app.key'));
    
    abort_unless(hash_equals($expectedToken, $token), 403, 'Invalid or expired download link.');

    $path = storage_path('app/backups/' . $filename);

    if (!file_exists($path)) {
        abort(404, 'Backup file not found.');
    }

    return response()->download($path);
})->name('system.backups.download');


// Two Factor Auth Routes
Route::post('two-factor/verify', [\App\Http\Controllers\Auth\TwoFactorController::class, 'verify'])
    ->middleware('auth')
    ->name('two-factor.verify');

Route::post('two-factor/resend', [\App\Http\Controllers\Auth\TwoFactorController::class, 'resend'])
    ->middleware('auth')
    ->name('two-factor.resend');

Route::get('/dashboard', function () {
    // Redirect based on user role
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
    return redirect()->route('login');
})->middleware(['auth'])->name('dashboard');

// ========================================
// SECURE JOIN GATEWAY (Enterprise Security)
// ========================================
Route::get('/join/{token}', [\App\Http\Controllers\JoinGatewayController::class, 'handle'])
    ->middleware(['auth', 'verified'])
    ->name('meeting.secure-join');

// ========================================
// ZOOM WEBHOOKS (Public - verified by signature)
// ========================================
Route::post('/webhooks/zoom', [\App\Http\Controllers\ZoomWebhookController::class, 'handle'])
    ->name('webhooks.zoom');

// ========================================
// SMART JOIN LINKS (For WhatsApp sharing)
// ========================================
// Universal link - joins the next upcoming class
Route::get('/class/join', [\App\Http\Controllers\SmartJoinController::class, 'joinNextClass'])
    ->middleware(['auth'])
    ->name('class.join');

// Specific meeting join by ID
Route::get('/meeting/{meetingId}/join', [\App\Http\Controllers\SmartJoinController::class, 'joinMeeting'])
    ->middleware(['auth'])
    ->name('meeting.smart-join');

Route::middleware(['auth', 'concurrent.sessions'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/send-verification', [ProfileController::class, 'sendVerification'])->name('profile.send-verification');

    // User Dashboard Routes - ONLY for regular users
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
        
        Route::middleware('subscription.active')->group(function () {
            // Meetings
            Route::get('/meetings', [\App\Http\Controllers\User\MeetingController::class, 'index'])->name('meetings.index');
            Route::get('/meetings/{meeting}', [\App\Http\Controllers\User\MeetingController::class, 'show'])->name('meetings.show');

            // Attendance
            Route::get('/attendance', [\App\Http\Controllers\User\AttendanceController::class, 'index'])->name('attendance.index');
        });

        // Subscription
        Route::get('/subscription', [\App\Http\Controllers\User\SubscriptionController::class, 'index'])->name('subscription');
        Route::post('/subscription/order', [\App\Http\Controllers\User\SubscriptionController::class, 'createOrder'])
            ->middleware('throttle:payments')
            ->name('subscription.order');
        Route::post('/subscription/verify', [\App\Http\Controllers\User\SubscriptionController::class, 'verifyPayment'])
            ->middleware('throttle:payments')
            ->name('subscription.verify');
        Route::post('/subscription/failure', [\App\Http\Controllers\User\SubscriptionController::class, 'recordFailedPayment'])
            ->middleware('throttle:payments')
            ->name('subscription.failure');
        Route::post('/subscription/purchase', [\App\Http\Controllers\User\SubscriptionController::class, 'purchase'])
            ->middleware('throttle:payments')
            ->name('subscription.purchase');

        // Payments
        Route::get('/payments', [\App\Http\Controllers\User\PaymentController::class, 'index'])
            ->middleware('throttle:payments')
            ->name('payments.index');

        // Plans
        Route::get('/plans', [\App\Http\Controllers\User\PlanController::class, 'index'])->name('plans.index');
        Route::post('/plans/{plan}/request', [\App\Http\Controllers\User\PlanController::class, 'requestPurchase'])->name('plans.request');
        Route::post('/plans/extend-validity', [\App\Http\Controllers\User\PlanController::class, 'requestValidityExtension'])->name('plans.extend-validity');

        // Trial onboarding flows (first-time users)
        Route::post('/trial-request', [\App\Http\Controllers\User\DashboardController::class, 'submitTrialRequest'])->name('trial.request');
        Route::get('/trial-recording', [\App\Http\Controllers\User\RecordingController::class, 'trial'])->name('trial-recording');
        
        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\User\NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifications/{id}/mark-read', [\App\Http\Controllers\User\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\User\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::get('/notifications/summary', [\App\Http\Controllers\User\NotificationController::class, 'summary'])
            ->middleware('throttle:notifications')
            ->name('notifications.summary');
    });

    // User recording access routes - MUST BE AUTHENTICATED
    Route::prefix('user')->middleware(['auth', 'verified'])->name('user.')->group(function () {
        // New route for dashboard recording access
        Route::post('meetings/{meeting}/recordings/{recording}/request-access', [\App\Http\Controllers\User\RecordingController::class, 'requestAccess'])
            ->name('recordings.request-access');

        Route::post('meetings/{meeting}/recordings/{recording}/request', [\App\Http\Controllers\User\RecordingController::class, 'request'])
            ->name('recordings.request');

        Route::get('meetings/{meeting}/recordings/{recording}', [\App\Http\Controllers\User\RecordingController::class, 'watch'])
            ->name('recordings.watch');
    });

    /**
     * ========================================
     * ADMIN ONLY ROUTES - Protected by 'admin' middleware
     * ========================================
     */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        
        // ── Admin Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [\App\Http\Controllers\Admin\DashboardController::class, 'stats'])->name('dashboard.stats');

        // ??? Reports
        Route::get('reports', [\App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('reports.index');
        Route::get('reports/subscriptions/export', [\App\Http\Controllers\Admin\ReportsController::class, 'exportSubscriptions'])->name('reports.subscriptions.export');
        Route::get('reports/trials/export', [\App\Http\Controllers\Admin\ReportsController::class, 'exportTrials'])->name('reports.trials.export');
        Route::get('reports/payments/export', [\App\Http\Controllers\Admin\ReportsController::class, 'exportPayments'])->name('reports.payments.export');
        Route::get('reports/recording-access/export', [\App\Http\Controllers\Admin\ReportsController::class, 'exportRecordingAccess'])->name('reports.recording-access.export');
        Route::get('reports/meeting-deductions/export', [\App\Http\Controllers\Admin\ReportsController::class, 'exportDeductions'])->name('reports.deductions.export');
        Route::get('reports/meetings/{zoomMeeting}/export', [\App\Http\Controllers\Admin\ReportsController::class, 'exportMeetingAttendance'])->name('reports.meetings.export');

        // ??? Trial Intakes
        Route::get('trial-intakes', [\App\Http\Controllers\Admin\TrialIntakeController::class, 'index'])->name('trial-intakes.index');
        Route::get('trial-intakes/{trialIntake}', [\App\Http\Controllers\Admin\TrialIntakeController::class, 'show'])->name('trial-intakes.show');

        // ??? Database Backups
        Route::get('backups', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backups.index');
        Route::post('backups/create', [\App\Http\Controllers\Admin\BackupController::class, 'create'])->name('backups.create');
        Route::get('backups/download/{filename}', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('backups.download');
        Route::post('backups/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('backups.restore');
        Route::delete('backups/delete/{filename}', [\App\Http\Controllers\Admin\BackupController::class, 'delete'])->name('backups.delete');
        
        // Activity Logs
        Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
            // OTP Routes
            Route::get('/otp/request', [App\Http\Controllers\Admin\ActivityLogOtpController::class, 'showRequestForm'])->name('otp.request');
            Route::post('/otp/send', [App\Http\Controllers\Admin\ActivityLogOtpController::class, 'sendOtp'])->name('otp.send');
            Route::get('/otp/verify', [App\Http\Controllers\Admin\ActivityLogOtpController::class, 'showVerifyForm'])->name('otp.verify');
            Route::post('/otp/verify', [App\Http\Controllers\Admin\ActivityLogOtpController::class, 'verifyOtp'])->name('otp.verify.post');

            // Main Log View
            Route::get('/', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('index');
        });

        // ??? Maintenance utilities (admin-only)
        Route::post('maintenance/clear-cache', [MaintenanceController::class, 'clearCache'])
            ->name('maintenance.clear-cache');

        // ??? Notifications
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::post('/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('mark-read');
            Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
            Route::get('/summary', [NotificationController::class, 'summary'])
                ->middleware('throttle:notifications')
                ->name('summary');
        });

        // ??? MOVED INSIDE ADMIN - Zoom Routes (ADMIN ONLY)
        Route::resource('zoom', ZoomController::class);
        Route::get('zoom/{zoom}/sync', [ZoomController::class, 'syncAttendance'])->name('zoom.sync');
        Route::get('zoom/{zoom}/export', [ZoomController::class, 'exportAttendance'])->name('zoom.export');

    // -------------------------
    // User import / template routes (added)
    // -------------------------
    Route::get('users/download-template', [\App\Http\Controllers\Admin\UserController::class, 'downloadTemplate'])
        ->name('users.download-template');

    Route::post('users/import', [\App\Http\Controllers\Admin\UserController::class, 'import'])
        ->name('users.import');

    // users filter route
    Route::get('users/filter/{type?}', [UserController::class, 'index'])->name('users.filter');

    // Users resource (keep all CRUD)
    Route::resource('users', UserController::class);

    // Classes & schedules (keep existing)
    Route::resource('classes', ClassController::class);
    Route::resource('class-schedules', \App\Http\Controllers\Admin\ClassScheduleController::class);

    // Enhanced Zoom meeting routes - MUST BE BEFORE RESOURCE ROUTE
    Route::post('zoom-meetings/sync', [ZoomMeetingController::class, 'sync'])->name('zoom-meetings.sync');
    Route::get('zoom-meetings/deduction-report', [ZoomMeetingController::class, 'getDeductionReport'])->name('zoom-meetings.deduction-report');
    Route::get('zoom-meetings-participants', [ZoomMeetingController::class, 'participantsPage'])
        ->name('zoom-meetings.participants');
    Route::get('zoom-meetings-get-participants/{meeting}', [ZoomMeetingController::class, 'getParticipants'])
        ->name('zoom-meetings.get-participants');
    Route::get('zoom-meetings/{zoomMeeting}/invited-users', [ZoomMeetingController::class, 'invitedUsers'])
        ->name('zoom-meetings.invited-users');
    Route::get('zoom-meetings/{zoomMeeting}/attendance-report', [ZoomMeetingController::class, 'attendanceReport'])
        ->name('zoom-meetings.attendance-report');
    Route::get('zoom-meetings/{zoomMeeting}/export/{format}', [ZoomMeetingController::class, 'exportAttendance'])
        ->name('zoom-meetings.export');
    Route::post('zoom-meetings/{zoomMeeting}/sync-registrants', [ZoomMeetingController::class, 'syncRegistrants'])
        ->name('zoom-meetings.sync-registrants');
    Route::post('zoom-meetings/{zoomMeeting}/resend-invitation/{registrant}', [ZoomMeetingController::class, 'resendInvitation'])
        ->name('zoom-meetings.resend-invitation');
    Route::get('zoom-meetings/{zoomMeeting}/sync-attendance', [ZoomMeetingController::class, 'syncAttendance'])
        ->name('zoom-meetings.sync-attendance');

    // Zoom session recordings listing + delete
    Route::get('zoom-recordings', [ZoomMeetingController::class, 'recordingsIndex'])
        ->name('zoom-recordings.index');
    Route::delete('zoom-meetings/{zoomMeeting}/recordings/{recordingId}', [ZoomMeetingController::class, 'deleteRecording'])
        ->name('zoom-recordings.destroy');
    
    // Bulk Delete
    Route::post('zoom-meetings/bulk-destroy', [ZoomMeetingController::class, 'bulkDestroy'])
        ->name('zoom-meetings.bulk-destroy');

    // Add Participant (Single) - Custom routes
    Route::get('zoom-meetings/{zoomMeeting}/add-participant', [ZoomMeetingController::class, 'addParticipant'])
        ->name('zoom-meetings.add-participant');
    Route::post('zoom-meetings/{zoomMeeting}/add-participant', [ZoomMeetingController::class, 'storeParticipant'])
        ->name('zoom-meetings.store-participant');

    // Retry/Sync Invites (for failed or missing participants)
    Route::post('zoom-meetings/{zoomMeeting}/retry-invites', [ZoomMeetingController::class, 'retryInvites'])
        ->name('zoom-meetings.retry-invites');

    // Zoom meetings resource - MUST BE AFTER CUSTOM ROUTES
    Route::resource('zoom-meetings', ZoomMeetingController::class);

        // Plan requests management
        Route::prefix('plan-requests')->name('plan-requests.')->group(function () {
            Route::get('{plan_request}', [\App\Http\Controllers\Admin\PlanRequestController::class, 'show'])
                ->name('show');
            Route::post('{plan_request}', [\App\Http\Controllers\Admin\PlanRequestController::class, 'process'])
                ->name('process');
        });

        // Plans CRUD (preserve)
        Route::resource('plans', PlanController::class);

    // Subscriptions - Custom routes BEFORE resource
    Route::get('subscriptions/export', [\App\Http\Controllers\Admin\SubscriptionController::class, 'export'])
        ->name('subscriptions.export');
    Route::post('subscriptions/import', [\App\Http\Controllers\Admin\SubscriptionController::class, 'import'])
        ->name('subscriptions.import');
    Route::get('subscriptions/filter/{type?}', [\App\Http\Controllers\Admin\SubscriptionController::class, 'index'])
        ->name('subscriptions.filter');
    Route::get('subscriptions/user/{userId}', [\App\Http\Controllers\Admin\SubscriptionController::class, 'userSubscription'])
        ->name('subscriptions.user');
    
    // Subscriptions CRUD
    Route::resource('subscriptions', \App\Http\Controllers\Admin\SubscriptionController::class);

    // Payments
    Route::get('payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])
        ->middleware('throttle:payments')
        ->name('payments.index');

    // Enrollments (preserve)
    Route::resource('enrollments', \App\Http\Controllers\Admin\ClassEnrollmentController::class)->except(['edit']);
    Route::patch('enrollments/{enrollment}/attendance', [\App\Http\Controllers\Admin\ClassEnrollmentController::class, 'updateAttendance'])
        ->name('enrollments.attendance.update');

    // -------------------------
    // Attendance Management
    // -------------------------
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('index');
        Route::get('/{meeting}', [\App\Http\Controllers\Admin\AttendanceController::class, 'show'])->name('show');
        Route::get('/{meeting}/sync', [\App\Http\Controllers\Admin\AttendanceController::class, 'sync'])->name('sync');
    });

    // Cloud recordings management for Zoom meetings
    Route::post('zoom-meetings/{zoomMeeting}/recordings/sync', [\App\Http\Controllers\Admin\ZoomMeetingController::class, 'syncRecordings'])
        ->name('zoom-meetings.recordings.sync');

    Route::delete('zoom-meetings/{zoomMeeting}/recordings/{recording}', [\App\Http\Controllers\Admin\ZoomMeetingController::class, 'deleteCloudRecording'])
        ->name('zoom-meetings.recordings.destroy');

}); // end admin group

}); // end auth group

// Duplicate sync-attendance route removed and replaced by admin->attendance routes above.
// If you still need a non-admin debug route for sync, define it below guarded appropriately.

/** ------------------------------------------------------------------
 * Keep other includes and auth helpers
 * ------------------------------------------------------------------ */
require __DIR__ . '/auth.php';

// Fallback route for storage files (Fix for missing symlink)
Route::get('/storage/{extra}', function ($extra) {
    $path = storage_path('app/public/' . $extra);
    if (file_exists($path)) {
        return response()->file($path);
    }
    abort(404);
})->where('extra', '.*');


