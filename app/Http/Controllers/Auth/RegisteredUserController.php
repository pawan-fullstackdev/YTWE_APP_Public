<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Mail\AdminUserRegisteredMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.-]+$/u'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'regex:/^\+?[\d\s-]{7,15}$/'],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
        ]);

        // Notify admin about new registration (if configured)
        try {
            if (config('mail.admin_to')) {
                Mail::to(config('mail.admin_to'))->send(new AdminUserRegisteredMail($user));
            }
        } catch (\Throwable $e) {
            \Log::warning('Failed to send admin registration notification', [
                'error' => $e->getMessage(),
                'user_id' => $user->id
            ]);
        }

        // Generate email verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
        );

        // Send welcome email with verification link
        try {
            Mail::to($user->email)->send(new \App\Mail\WelcomeUser($user, $verificationUrl));
        } catch (\Throwable $e) {
            \Log::warning('Failed to send welcome email', [
                'error' => $e->getMessage(),
                'user_id' => $user->id
            ]);
        }

        // Log in the user so they can access the verification page
        Auth::login($user);

        return redirect()->route('verification.notice')->with('status', 'Registration successful! Please check your email to verify your account.');
    }
}
