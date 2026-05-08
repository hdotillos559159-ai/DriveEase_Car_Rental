<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    private function freeCarsForDeletedCustomer(int $customerId): void
    {
        // Mark any in-progress rentals as cancelled so the car becomes available again.
        Rental::where('customer_id', $customerId)
            ->whereIn('status', ['active', 'overdue'])
            ->update(['status' => 'cancelled']);

        // Refresh cars' availability based on the new rental statuses.
        $cars = Car::whereHas('rentals', function ($q) use ($customerId) {
            $q->where('customer_id', $customerId);
        })->get();

        foreach ($cars as $car) {
            $car->refresh();
            if ($car->available_stock > 0) {
                $car->status = 'available';
                $car->save();
            }
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $customerId = $user->customer?->id;

        Auth::logout();

        DB::transaction(function () use ($user, $customerId) {
            if ($customerId) {
                $this->freeCarsForDeletedCustomer($customerId);
            }

            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

