<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user()->loadMissing('customer');
        $customer = $user->customer;

        $stats = [
            'total_bookings' => $customer ? $customer->bookings()->count() : 0,
            'pending_bookings' => $customer ? $customer->bookings()->where('status', 'pending')->count() : 0,
            'confirmed_bookings' => $customer ? $customer->bookings()->where('status', 'confirmed')->count() : 0,
            'total_rentals' => $customer ? $customer->rentals()->count() : 0,

            // Sum only completed payments
            'total_payments' => $customer
                ? $customer->payments()->where('status', 'completed')->sum('amount')
                : 0,
        ];

        $recent_bookings = $customer
            ? $customer->bookings()
                ->with('car')
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $recent_rentals = $customer
            ? $customer->rentals()
                ->with(['car', 'booking'])
                ->latest()
                ->take(5)
                ->get()
            : collect();

        // Only show cars that have available stock (stock > 0)
        $selectedBrand = request()->query('brand');

        $availableCars = Car::where('stock', '>', 0)
            ->get();

        $brands = $availableCars
            ->pluck('brand')
            ->filter()
            ->unique()
            ->values()
            ->sort()
            ->values();

        $carsQuery = $availableCars;

        if ($selectedBrand) {
            $carsQuery = $carsQuery->filter(fn ($car) => $car->brand === $selectedBrand);
        }

        $cars = $carsQuery
            ->filter(fn ($car) => ($car->available_stock ?? 0) > 0)
            ->sortByDesc('created_at')
            ->take(6)
            ->values();



        return view('customer.dashboard', [
            'stats' => $stats,
            'recent_bookings' => $recent_bookings,
            'recent_rentals' => $recent_rentals,
            'cars' => $cars,
            'brands' => $brands,
            'selectedBrand' => $selectedBrand,
            'customer' => $customer,
        ]);

    }
}
