<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['customer.user', 'rental.car']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                    ->orWhereHas('customer.user', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('rental', function ($sub) use ($search) {
                        $sub->where('rental_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->latest()->paginate(10)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function create(): View
    {
        $rentals = Rental::with(['customer.user', 'car'])->get();

        return view('admin.payments.create', compact('rentals'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'rental_id' => ['required', 'exists:rentals,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:cash,credit_card,debit_card,bank_transfer,gcash,maya'],
            'payment_type' => ['required', 'in:full,deposit,balance,extra_charge,refund'],
            'status' => ['required', 'in:pending,completed,failed'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $rental = Rental::with(['booking.payments', 'car'])->findOrFail($request->rental_id);

        $payment = Payment::create([
            'payment_number' => 'PAY-' . strtoupper(Str::random(8)),
            'rental_id' => $rental->id,
            'customer_id' => $rental->customer_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_type' => $request->payment_type,
            'status' => $request->status,
            'transaction_reference' => $request->transaction_reference ?: 'TXN-' . strtoupper(Str::random(8)),
            'paid_at' => $request->status === 'completed' ? now() : null,
            'notes' => $request->notes,
        ]);

        $this->syncBookingAfterPayment($rental);

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['customer.user', 'rental.car', 'rental.booking']);

        return view('admin.payments.show', compact('payment'));
    }

    public function markPaid(Payment $payment): RedirectResponse
    {
        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
            'transaction_reference' => $payment->transaction_reference ?: 'TXN-' . strtoupper(Str::random(8)),
        ]);

        $rental = $payment->rental()->with(['booking.payments', 'car'])->first();

        if ($rental) {
            $this->syncBookingAfterPayment($rental);
        }

        return back()->with('success', 'Payment marked as paid.');
    }

    private function syncBookingAfterPayment(Rental $rental): void
    {
        if (! $rental->booking) {
            return;
        }

        if ($rental->booking->isFullyPaid()) {
            $rental->update([
                'status' => 'active',
            ]);

            $rental->booking->update([
                'status' => 'confirmed',
            ]);

            if ($rental->car) {
                // Refresh to get updated stock after observer decrements
                $rental->car->refresh();
                
                // Only set status to unavailable if stock is depleted
                if ($rental->car->available_stock <= 0) {
                    $rental->car->update(['status' => 'unavailable']);
                } else {
                    // Keep as available if stock remains
                    $rental->car->update(['status' => 'available']);
                }
            }

            return;
        }

        $rental->booking->update([
            'status' => 'pending',
        ]);

        if ($rental->car) {
            $rental->car->refresh();
            // Set unavailable only if stock is depleted
            if ($rental->car->available_stock <= 0) {
                $rental->car->update(['status' => 'unavailable']);
            } else {
                $rental->car->update(['status' => 'available']);
            }
        }
    }
}
