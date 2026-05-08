<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index');
    }

    public function revenue(Request $request): View
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : now()->startOfMonth();

        $to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : now()->endOfMonth();

        $payments = Payment::with(['customer.user', 'rental.car'])
            ->where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->latest('paid_at')
            ->paginate(10)
            ->withQueryString();

        $totalRevenue = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->sum('amount');

        $cashRevenue = Payment::where('status', 'completed')
            ->where('payment_method', 'cash')
            ->whereBetween('paid_at', [$from, $to])
            ->sum('amount');

        $digitalRevenue = Payment::where('status', 'completed')
            ->whereIn('payment_method', ['gcash', 'maya', 'bank_transfer', 'credit_card', 'debit_card'])
            ->whereBetween('paid_at', [$from, $to])
            ->sum('amount');

        return view('admin.reports.revenue', compact(
            'payments',
            'from',
            'to',
            'totalRevenue',
            'cashRevenue',
            'digitalRevenue'
        ));
    }

    public function rentals(Request $request): View
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : now()->startOfMonth();

        $to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : now()->endOfMonth();

        $rentals = Rental::with(['customer.user', 'car', 'payment'])
            ->whereBetween('start_date', [$from, $to])
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        $totalRentals = Rental::whereBetween('start_date', [$from, $to])->count();
        $activeRentals = Rental::where('status', 'active')->whereBetween('start_date', [$from, $to])->count();
        $completedRentals = Rental::where('status', 'completed')->whereBetween('start_date', [$from, $to])->count();
        $overdueRentals = Rental::where('status', 'overdue')->whereBetween('start_date', [$from, $to])->count();

        return view('admin.reports.rentals', compact(
            'rentals',
            'from',
            'to',
            'totalRentals',
            'activeRentals',
            'completedRentals',
            'overdueRentals'
        ));
    }

    public function cars(): View
    {
        $cars = Car::withCount('rentals')
            ->withSum('rentals', 'total_amount')
            ->orderByDesc('rentals_count')
            ->paginate(10);

        return view('admin.reports.cars', compact('cars'));
    }

    public function customers(): View
    {
        $customers = Customer::with('user')
            ->withCount('rentals')
            ->withSum('payments', 'amount')
            ->orderByDesc('rentals_count')
            ->paginate(10);

        return view('admin.reports.customers', compact('customers'));
    }
}