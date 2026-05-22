<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function index(Request $request): View
    {
        Rental::where('status', 'active')
            ->where('end_date', '<', now())
            ->update(['status' => 'overdue']);

        $query = Rental::with(['customer.user', 'car', 'staff.user', 'booking']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('rental_number', 'like', "%{$search}%")
                    ->orWhereHas('customer.user', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('car', function ($sub) use ($search) {
                        // NOTE: your `cars` table appears to use `brand` + `model` (not `make`).
                        $sub->where('brand', 'like', "%{$search}%")
                            ->orWhere('model', 'like', "%{$search}%")
                            ->orWhere('plate_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rentals = $query->latest()->paginate(10)->withQueryString();

        return view('staff.rentals.index', compact('rentals'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::with('user')->get();
        $available_cars = Car::whereIn('status', ['available', 'unavailable'])->get();

        $booking = null;
        if ($request->filled('booking_id')) {
            $booking = Booking::with(['customer.user', 'car', 'rental'])
                ->whereIn('status', ['pending', 'confirmed'])
                ->find($request->booking_id);

            if ($booking && $booking->rental) {
                return redirect()
                    ->route('staff.bookings.show', $booking)
                    ->with('success', 'A rental already exists for this booking.');
            }
        }

        return view('staff.rentals.create', compact('customers', 'available_cars', 'booking'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'car_id' => ['required', 'exists:cars,id'],
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'start_mileage' => ['required', 'integer', 'min:0'],
            'payment_method' => ['required', 'in:cash,credit_card,debit_card,gcash,maya'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'extra_charges' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string'],
        ]);

        $car = Car::findOrFail($request->car_id);

        if (! $car->hasAvailableStock()) {
            return back()->withErrors([
                'car_id' => 'This car is out of stock.',
            ])->withInput();
        }

        $staff = Staff::where('user_id', auth()->id())->first();

        if (! $staff) {
            return back()->withErrors([
                'staff_id' => 'Your user account is not linked to a staff profile.',
            ])->withInput();
        }

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        $days = max(1, $start->diffInDays($end));
        $baseAmount = $days * $car->daily_rate;
        $extraCharges = $request->extra_charges ?? 0;
        $discount = $request->discount ?? 0;
        $totalAmount = $baseAmount + $extraCharges - $discount;

        $rental = Rental::create([
            'rental_number' => 'RNT-' . strtoupper(Str::random(8)),
            'customer_id' => $request->customer_id,
            'car_id' => $car->id,
            'staff_id' => $staff->id,
            'booking_id' => $request->booking_id,
            'start_date' => $start,
            'end_date' => $end,
            'start_mileage' => $request->start_mileage,
            'daily_rate' => $car->daily_rate,
            'total_days' => $days,
            'base_amount' => $baseAmount,
            'extra_charges' => $extraCharges,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            // Rental starts as pending until customer payment is completed/confirmed.
            'status' => 'pending',
            'remarks' => $request->remarks,
        ]);


        Payment::create([
            'payment_number' => 'PAY-' . strtoupper(Str::random(8)),
            'rental_id' => $rental->id,
            'customer_id' => $request->customer_id,
            'amount' => $totalAmount,
            'payment_method' => $request->payment_method,
            'payment_type' => 'full',
            'status' => 'pending',
            'transaction_reference' => null,
            'paid_at' => null,
            'notes' => 'Awaiting customer payment.',
        ]);

        if ($request->filled('booking_id')) {
            Booking::where('id', $request->booking_id)->update([
                'status' => 'pending',
            ]);
        }

        return redirect()
            ->route('staff.rentals.index')
            ->with('success', 'Rental created successfully. Waiting for full payment before confirmation.');
    }

    public function show(Rental $rental): View
    {
        $rental->load(['customer.user', 'car', 'staff.user', 'booking']);

        return view('staff.rentals.show', compact('rental'));
    }

    public function returnCar(Request $request, Rental $rental): RedirectResponse
    {
        $request->validate([
            'actual_return_date' => ['required', 'date'],
            'extra_charges' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'in:cash,credit_card,debit_card,gcash,maya'],
            'remarks' => ['nullable', 'string'],
        ]);

        $actualReturnDate = Carbon::parse($request->actual_return_date);
        $oldExtraCharges = $rental->extra_charges ?? 0;
        $newExtraCharges = $request->extra_charges ?? 0;
        $overdueDays = 0;

        if ($actualReturnDate->isAfter($rental->end_date)) {
            $overdueDays = $actualReturnDate->diffInDays($rental->end_date);
            $newExtraCharges += $overdueDays * $rental->daily_rate;
        }

        $newTotal = $rental->base_amount + $newExtraCharges - $rental->discount;

        $rental->update([
            'actual_return_date' => $actualReturnDate,
            'extra_charges' => $newExtraCharges,
            'total_amount' => $newTotal,
            'status' => 'completed',
            'remarks' => $request->remarks,
        ]);

        if ($rental->booking_id) {
            Booking::where('id', $rental->booking_id)->update([
                'status' => 'completed',
            ]);
        }

        // Update car status back to available if stock remains
        $rental->car->refresh();
        if ($rental->car->available_stock > 0) {
            $rental->car->update(['status' => 'available']);
        }

        return redirect()
            ->route('staff.rentals.index')
            ->with('success', 'Car returned successfully.');
    }
}
