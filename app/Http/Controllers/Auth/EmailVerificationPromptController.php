<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended(match ($request->user()->role) {
                        'admin' => route('admin.dashboard'),
                        'staff' => route('staff.dashboard'),
                        'customer' => route('customer.dashboard'),
                        default => route('home'),
                    })
                    : view('auth.verify-email');
    }
}
