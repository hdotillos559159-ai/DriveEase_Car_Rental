<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->role === 'customer' && $user->customer) {
            $bookings = $user->customer->bookings()
                ->with(['car', 'rental', 'payments'])
                ->latest()
                ->paginate(10);

            return view('customer.bookings.index', compact('bookings'));
        }

        $bookings = Booking::with(['car', 'customer.user', 'rental', 'payments'])
            ->latest()
            ->paginate(10);

        if ($user->role === 'admin') {
            return view('admin.booking.index', compact('bookings'));
        }

        // Staff view for listing bookings
        return view('staff.bookings.index', compact('bookings'));
    }


    public function create(Car $car): View|RedirectResponse
    {
        if (! $car->hasAvailableStock()) {
            return redirect()
                ->route('customer.dashboard')
                ->withErrors([
                    'error' => 'This car is out of stock.',
                ]);
        }

        return view('customer.bookings.create', compact('car'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'car_id' => ['required', 'exists:cars,id'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:pickup_date'],
            'payment_method' => ['required', 'string', 'max:50'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $customer = auth()->user()->customer;

        if (! $customer) {
            return back()->withErrors([
                'error' => 'Customer profile not found.',
            ])->withInput();
        }

        $car = Car::findOrFail($request->car_id);

        if (! $car->hasAvailableStock()) {
            return back()->withErrors([
                'error' => 'This car is out of stock.',
            ])->withInput();
        }

        $staffId = Staff::query()->oldest('id')->value('id');

        if (! $staffId) {
            return back()->withErrors([
                'error' => 'No staff profile is available to assign to this rental.',
            ])->withInput();
        }

        $start = Carbon::parse($request->pickup_date);
        $end = Carbon::parse($request->return_date);

        $days = max(1, $start->diffInDays($end));
        $totalAmount = $days * $car->daily_rate;

        if (! empty($request->promo_code)) {
            $promoCode = strtoupper(trim($request->promo_code));

            if ($promoCode === 'SAVE10') {
                $totalAmount -= ($totalAmount * 0.10);
            } elseif ($promoCode === 'LESS500') {
                $totalAmount = max(0, $totalAmount - 500);
            }
        }

        $booking = Booking::create([
            'booking_number' => 'BKG-' . strtoupper(Str::random(8)),
            'customer_id' => $customer->id,
            'car_id' => $request->car_id,
            'pickup_date' => $request->pickup_date,
            'pickup_time' => '00:00:00',
            'return_date' => $request->return_date,
            'return_time' => '00:00:00',

            'payment_method' => $request->payment_method,
            'promo_code' => $request->promo_code,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        $rental = Rental::create([
            'rental_number' => 'RNT-' . strtoupper(Str::random(8)),
            'customer_id' => $customer->id,
            'car_id' => $car->id,
            'staff_id' => $staffId,
            'booking_id' => $booking->id,
            'start_date' => $request->pickup_date,
            'end_date' => $request->return_date,
            'start_mileage' => 0,
            'daily_rate' => $car->daily_rate,
            'total_days' => $days,
            'base_amount' => $totalAmount,
            'extra_charges' => 0,
            'discount' => 0,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'remarks' => 'Auto-created from customer booking. Waiting for payment confirmation.',
        ]);

        Payment::create([
            'payment_number' => 'PAY-' . strtoupper(Str::random(8)),
            'rental_id' => $rental->id,
            'customer_id' => $customer->id,
            'amount' => $totalAmount,
            'payment_method' => $request->payment_method,
            'payment_type' => 'full',
            'status' => 'pending',
            'notes' => 'Awaiting customer payment.',
        ]);

        return redirect()
            ->route('customer.bookings.index')
            ->with('success', 'Booking submitted successfully. Please go to Payments to complete your payment.');
    }

    public function show(Booking $booking): View
    {
        $booking->load(['car', 'customer.user', 'rental', 'payments']);

        $user = auth()->user();

        if ($user->role === 'customer') {
            if (! $user->customer || $booking->customer_id !== $user->customer->id) {
                abort(403, 'Unauthorized');
            }

            return view('customer.bookings.show', compact('booking'));
        }

        if ($user->role === 'admin') {
            return view('admin.booking.show', compact('booking'));
        }

        return view('staff.bookings.show', compact('booking'));
    }

    public function confirm(Booking $booking): RedirectResponse
    {
        $booking->load(['car', 'rental', 'payments']);

        // Mark booking as eligible for actions by attaching a computed value.
        // (Some blades expect a closure to exist; we ensure the attribute call works consistently.)
        if (isset($booking->rental) && ! $booking->relationLoaded('payments')) {
            $booking->load('payments');
        }


        if (! $booking->car) {
            return back()->withErrors([
                'error' => 'Car not found for this booking.',
            ]);
        }

        $completedPaymentTotal = $booking->completed_payments_total;
        $amountDue = $booking->amount_due_for_confirmation;

        if ($completedPaymentTotal <= 0) {
            return back()->withErrors([
                'error' => 'This booking cannot be confirmed yet because no completed payment exists.',
            ]);
        }

        if ($amountDue <= 0 || ! $booking->isFullyPaid()) {
            return back()->withErrors([
                'error' => 'This booking cannot be confirmed yet because the customer has not fully paid. '
                    . 'Paid: PHP ' . number_format($completedPaymentTotal, 2)
                    . ' of PHP ' . number_format(max(0, $amountDue), 2) . '.',
            ]);
        }

        // Ensure there is exactly one rental for this booking.
        if (! $booking->rental) {
            $staffId = auth()->user()?->role === 'staff'
                ? auth()->user()->staff?->id
                : Staff::query()->oldest('id')->value('id');

            if (! $staffId) {
                return back()->withErrors([
                    'error' => 'No staff profile is available to assign to this rental.',
                ]);
            }

            Rental::create([
                'rental_number' => 'RNT-' . strtoupper(Str::random(8)),
                'customer_id' => $booking->customer_id,
                'car_id' => $booking->car_id,
                'staff_id' => $staffId,
                'booking_id' => $booking->id,
                'start_date' => $booking->pickup_date,
                'end_date' => $booking->return_date,
                'start_mileage' => 0,
                'daily_rate' => $booking->car?->daily_rate,
                'total_days' => max(1, Carbon::parse($booking->pickup_date)->diffInDays(Carbon::parse($booking->return_date))),
                'base_amount' => $booking->total_amount,
                'extra_charges' => 0,
                'discount' => 0,
                'total_amount' => $booking->total_amount,
                'status' => 'active',
                'remarks' => 'Auto-created from confirmed booking after full payment.',
            ]);
        }

        $booking->load('rental');

        // Sync immutable state.
        $booking->update(['status' => 'confirmed']);

        $booking->rental->update([
            'status' => 'active',
            'remarks' => trim(($booking->rental->remarks ?? '') . ' Confirmed after payment.'),
        ]);

        if ($booking->car) {
            // Refresh to get updated stock after observer decrements
            $booking->car->refresh();
            
            // Only set status to unavailable if stock is depleted
            if ($booking->car->available_stock <= 0) {
                $booking->car->update(['status' => 'unavailable']);
            } else {
                // Keep as available if stock remains
                $booking->car->update(['status' => 'available']);
            }
        }

        // Cancel other pending bookings if car stock is exhausted.
        if ($booking->car && $booking->car->available_stock <= 0) {
            Booking::where('car_id', $booking->car_id)
                ->where('id', '!=', $booking->id)
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);
        }

        // Once a booking is confirmed, it must never be cancelled.
        $booking->refresh();

        return back()->with('success', 'Booking confirmed. Car is now rented.');
    }





    public function returnCar(Booking $booking): RedirectResponse
    {
        $booking->load(['car', 'rental']);

        if ($booking->status !== 'confirmed') {
            return back()->withErrors([
                'error' => 'Only confirmed bookings can be returned.',
            ]);
        }

        $booking->update([
            'status' => 'completed',
        ]);

        if ($booking->rental) {
            $booking->rental->update([
                'status' => 'completed',
                'actual_return_date' => now(),
                'remarks' => trim(($booking->rental->remarks ?? '') . ' Returned.'),
            ]);
        }

        // Update car status back to available after stock is returned
        if ($booking->car) {
            $booking->car->refresh();
            if ($booking->car->available_stock > 0) {
                $booking->car->update(['status' => 'available']);
            }
        }

        return back()->with('success', 'Car returned successfully. Car is now available again.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $user = auth()->user();

        if ($user->role === 'customer') {
            if (! $user->customer || $booking->customer_id !== $user->customer->id) {
                abort(403, 'Unauthorized');
            }
        }

        if ($booking->status !== 'cancelled') {
            return back()->withErrors([
                'error' => 'Only cancelled bookings can be deleted.',
            ]);
        }

        if ($booking->rental) {
            $booking->rental->payments()->delete();
            $booking->rental->delete();
        }

        $booking->delete();

        return back()->with('success', 'Booking deleted successfully.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {

        $booking->load(['car', 'payments']);

        $user = auth()->user();

        if ($user->role === 'customer') {
            if (! $user->customer || $booking->customer_id !== $user->customer->id) {
                abort(403, 'Unauthorized');
            }
        }

        // After confirmation, booking must never be cancelled.
        if ($booking->status === 'confirmed') {
            return back()->withErrors([
                'error' => 'Cannot cancel a confirmed booking.',
            ]);
        }

        // Once fully-paid, staff confirmation should be automatic; block cancellation anyway.
        if ($booking->isFullyPaid()) {
            return back()->withErrors([
                'error' => 'Cannot cancel a fully paid booking.',
            ]);
        }

        // Extra safety: if rental is already active, block cancellation.
        if ($booking->rental && $booking->rental->status === 'active') {
            return back()->withErrors([
                'error' => 'Cannot cancel because rental is already active.',
            ]);
        }


        $booking->update(['status' => 'cancelled']);

        if ($booking->rental) {
            $booking->rental->update(['status' => 'cancelled']);
        }

        // If car was locked due to this booking, free it if stock is available.
        if ($booking->car) {
            $booking->car->refresh();
            if ($booking->car->available_stock > 0) {
                $booking->car->update(['status' => 'available']);
            }
        }


        return back()->with('success', 'Booking cancelled successfully.');

    }
}
