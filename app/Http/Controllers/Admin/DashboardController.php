<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now();

        $stats = [
            'total_cars' => Car::count(),
            'available_cars' => Car::where('status', 'available')->count(),
            'rented_cars' => Car::where('status', 'rented')->count(),

            'total_customers' => Customer::count(),

            'total_rentals' => Rental::count(),
            'active_rentals' => Rental::where('status', 'active')->count(),
            'completed_rentals' => Rental::where('status', 'completed')->count(),
            'overdue_rentals' => Rental::where('status', 'active')
                ->where('end_date', '<', $now)
                ->count(),

            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),

            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'monthly_revenue' => Payment::where('status', 'completed')
                ->whereMonth('paid_at', $now->month)
                ->whereYear('paid_at', $now->year)
                ->sum('amount'),
        ];

        $recent_rentals = Rental::with(['customer.user', 'car'])
            ->latest()
            ->take(5)
            ->get();

        // Ensure views always receive these variables
        $recent_rentals = $recent_rentals ?? collect();

        $recent_payments = Payment::with(['customer.user', 'rental.car'])

            ->where('status', 'completed')
            ->latest()
            ->take(5)
            ->get();

        $recent_bookings = Booking::with(['customer.user', 'car'])
            ->latest()
            ->take(5)
            ->get();

        $monthly_revenue = Payment::where('status', 'completed')
            ->whereNotNull('paid_at')
            ->whereYear('paid_at', $now->year)
            ->selectRaw('MONTH(paid_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_rentals',
            'recent_payments',
            'recent_bookings',
            'monthly_revenue'
        ));
    }
}