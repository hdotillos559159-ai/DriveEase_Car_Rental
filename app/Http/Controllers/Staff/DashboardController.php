<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'active_rentals' => Rental::where('status', 'active')->count(),
            'overdue_rentals' => Rental::where('status', 'overdue')->count(),
            'completed_payments' => Payment::where('status', 'completed')->sum('amount'),
            'payment_claims' => Payment::where('status', 'claimed_paid')->count(),
        ];

        $recent_bookings = Booking::with(['customer.user', 'car'])->latest()->take(5)->get();
        $recent_rentals = Rental::with(['customer.user', 'car'])->latest()->take(5)->get();

        return view('staff.dashboard', compact('stats', 'recent_bookings', 'recent_rentals'));
    }
}
