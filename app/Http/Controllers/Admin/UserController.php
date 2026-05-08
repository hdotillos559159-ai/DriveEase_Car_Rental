<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    private function freeCarsForDeletedCustomer(int $customerId): void
    {
        Rental::where('customer_id', $customerId)
            ->whereIn('status', ['active', 'overdue'])
            ->update(['status' => 'cancelled']);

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

    public function index(Request $request): View
    {
        $query = User::query();


        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        // Stats for admin dashboard / users page
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_staff' => User::where('role', 'staff')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        // Prevent admin from deactivating own account
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'error' => 'You cannot deactivate your own account.',
            ]);
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User {$status} successfully.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'error' => 'You cannot delete your own account.',
            ]);
        }

        $customerId = $user->customer?->id;

        DB::transaction(function () use ($user, $customerId) {
            if ($customerId) {
                $this->freeCarsForDeletedCustomer($customerId);
            }

            $user->delete();
        });


        return back()->with('success', 'User deleted successfully.');
    }
}


