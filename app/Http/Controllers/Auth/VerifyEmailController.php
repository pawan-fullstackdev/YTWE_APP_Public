<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use App\Helpers\ActivityLogger;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(RouteServiceProvider::HOME.'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
            
            // Log email verification
            ActivityLogger::log(
                'user.email.verified',
                'Email verified for user: ' . $request->user()->email,
                \App\Models\User::class,
                $request->user()->id,
                null,
                ['email' => $request->user()->email],
                $request->user()
            );
        }

        return redirect()->intended(RouteServiceProvider::HOME.'?verified=1');
    }
}

