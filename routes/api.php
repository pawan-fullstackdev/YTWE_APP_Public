<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\MeetingController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\RecordingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/plans', [SubscriptionController::class, 'plans']); // Public - users can see plans before login

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/password', [AuthController::class, 'updatePassword']);
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto']);
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);
    
    // Subscriptions
    Route::get('/subscription/current', [SubscriptionController::class, 'current']);
    Route::get('/subscription/history', [SubscriptionController::class, 'history']);
    Route::post('/subscription/order', [SubscriptionController::class, 'createOrder']);
    Route::post('/subscription/verify', [SubscriptionController::class, 'verifyPayment']);
    
    // Meetings
    Route::get('/meetings/upcoming', [MeetingController::class, 'upcoming']);
    Route::get('/meetings/past', [MeetingController::class, 'past']);
    Route::get('/meetings/today', [MeetingController::class, 'today']);
    Route::get('/meetings/{id}', [MeetingController::class, 'show']);
    Route::get('/meetings/{id}/join-url', [MeetingController::class, 'joinUrl']);
    
    // Attendance
    Route::get('/attendance', [MeetingController::class, 'attendance']);
    Route::get('/statistics', [MeetingController::class, 'statistics']);
    
    // User Dashboard (for regular users)
    Route::get('/user/dashboard', [UserController::class, 'dashboard']);
    
    // Recordings
    Route::get('/recordings', [RecordingController::class, 'index']);
    Route::get('/recordings/{id}', [RecordingController::class, 'show']);
    Route::post('/recordings/sync', [RecordingController::class, 'sync']);
    
    // Users (Admin only)
    Route::middleware('admin')->group(function () {
        // Dashboard Stats
        Route::get('/dashboard/stats', [\App\Http\Controllers\Admin\DashboardController::class, 'stats']);
        
        // Users Management
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);
        Route::post('/users/{id}/toggle-active', [UserController::class, 'toggleActive']);
        
        // Payments
        Route::get('/payments', [PaymentController::class, 'index']);
        
        // Subscriptions
        Route::get('/admin/subscriptions', [SubscriptionController::class, 'adminIndex']);
        Route::get('/admin/subscriptions/stats', [SubscriptionController::class, 'stats']);
        
        // Plans
        Route::get('/admin/plans', [SubscriptionController::class, 'adminPlans']);
        Route::get('/admin/plans/stats', [SubscriptionController::class, 'planStats']);
        Route::post('/admin/plans', [SubscriptionController::class, 'createPlan']);
        
        // Meetings
        Route::get('/meetings', [MeetingController::class, 'index']);
        Route::post('/meetings', [MeetingController::class, 'store']);
    });
});
