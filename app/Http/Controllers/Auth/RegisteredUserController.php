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
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.]+$/u'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'regex:/^\+\d{1,3}\d{7,12}$/'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'city' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'city' => $validated['city'] ?? null,
            'password' => Str::random(32),
        ]);

        // Notify admin about new registration (if configured)
        if (config('mail.admin_to')) {
            Mail::to(config('mail.admin_to'))->send(new AdminUserRegisteredMail($user));
        }

        event(new Registered($user));

        // Send password reset link so user can set their password
        Password::sendResetLink(['email' => $user->email]);

        return redirect()->route('login')->with('status', 'We have emailed you an activation link to verify your email and set your password.');
    }
}
