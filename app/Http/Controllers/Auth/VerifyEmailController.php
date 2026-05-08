<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(match ($request->user()->role) {
                'admin' => route('admin.dashboard') . '?verified=1',
                'staff' => route('staff.dashboard') . '?verified=1',
                'customer' => route('customer.dashboard') . '?verified=1',
                default => route('home') . '?verified=1',
            });
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect()->intended(match ($request->user()->role) {
            'admin' => route('admin.dashboard') . '?verified=1',
            'staff' => route('staff.dashboard') . '?verified=1',
            'customer' => route('customer.dashboard') . '?verified=1',
            default => route('home') . '?verified=1',
        });
    }
}
