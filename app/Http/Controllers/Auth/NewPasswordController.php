<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon;
use App\Models\User;
use App\Helpers\ActivityLogger;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        // Check if token is valid and not expired
        $tokenData = DB::table('password_resets')
            ->where('email', $request->email)
            ->first();

        $isValidToken = false;
        $tokenExpired = true;

        if ($tokenData) {
            $createdAt = Carbon::parse($tokenData->created_at);
            $tokenExpired = $createdAt->diffInMinutes(Carbon::now()) > config('auth.passwords.users.expire', 60);
            
            // Verify the token using Laravel's hash check
            $isValidToken = !$tokenExpired && \Illuminate\Support\Facades\Hash::check(
                $request->route('token'), 
                $tokenData->token
            );
        }

        if (!$isValidToken) {
            $errorMessage = $tokenExpired 
                ? 'This password reset link has expired. Please request a new one.'
                : 'Invalid password reset link.';
                
            return view('auth.reset-password', [
                'request' => $request,
                'tokenExpired' => $tokenExpired,
                'errorMessage' => $errorMessage
            ]);
        }

        return view('auth.reset-password', [
            'request' => $request,
            'tokenExpired' => false
        ]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Check if token exists and is not expired
        $tokenData = DB::table('password_resets')
            ->where('email', $request->email)
            ->first();

        if (!$tokenData) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid password reset token.']);
        }

        // Check if token is expired
        $createdAt = Carbon::parse($tokenData->created_at);
        if ($createdAt->diffInMinutes(Carbon::now()) > config('auth.passwords.users.expire', 60)) {
            // Delete expired token
            DB::table('password_resets')
                ->where('email', $request->email)
                ->delete();
                
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'This password reset link has expired. Please request a new one.']);
        }

        // Verify token matches using hash check
        if (!\Illuminate\Support\Facades\Hash::check($request->token, $tokenData->token)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid password reset token.']);
        }

        // Reset password
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        $wasUnverified = is_null($user->email_verified_at);

        // Update password and mark email as verified if this was the activation reset
        $updateData = [
            'password' => $request->password,
            'remember_token' => Str::random(60),
        ];

        if ($wasUnverified) {
            $updateData['email_verified_at'] = now();
        }

        $user->forceFill($updateData)->save();

        // Delete the token so it can't be used again
        DB::table('password_resets')
            ->where('email', $request->email)
            ->delete();

        // Log the user in (optional)
        // Auth::login($user);

        // Fire the password reset event
        event(new PasswordReset($user));
        
        // Log password reset activity
        ActivityLogger::log(
            'auth.password.changed',
            'Password reset for user: ' . $user->email,
            User::class,
            $user->id,
            null,
            ['email' => $user->email, 'was_unverified' => $wasUnverified],
            $user
        );

        if ($wasUnverified) {
            event(new Verified($user));
        }

        // Redirect to login with success message
        return redirect()->route('login')
            ->with('status', 'Your password has been reset successfully! You can now login with your new password.');
    }
}
