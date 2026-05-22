<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['customer.user', 'rental.car', 'rental.booking']);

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

        $payments = $query->latest()->paginate(10)->withQueryString();

        return view('staff.payments.index', compact('payments'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['customer.user', 'rental.car', 'rental.booking']);

        return view('staff.payments.show', compact('payment'));
    }

    public function markPaid(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($payment->status === 'completed') {
            return back()->with('error', 'Payment already confirmed.');
        }

        $notes = $request->filled('notes')
            ? trim(($payment->notes ? $payment->notes . "\n\n" : '') . 'Staff verification: ' . $request->notes)
            : $payment->notes;

        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
            'notes' => $notes,
        ]);

        // After staff marks payment completed, re-sync booking/rental state
        // based on fully-paid rules.
        $rental = $payment->rental()->with(['booking', 'car'])->first();

        if ($rental && $rental->booking) {
            $rental->booking->refresh();

            if ($rental->booking->isFullyPaid()) {
                // Paid + staff confirmed => immutable confirmed/active states.
                $rental->update([
                    'status' => 'active',
                    'remarks' => trim(($rental->remarks ?? '') . ' Payment confirmed by staff.'),
                ]);

                $rental->booking->update([
                    'status' => 'confirmed',
                ]);

                // Update car availability based on stock
                if ($rental->car) {
                    $rental->car->refresh();
                    
                    // Only set status to unavailable if stock is depleted
                    if ($rental->car->available_stock <= 0) {
                        $rental->car->update(['status' => 'unavailable']);
                    } else {
                        // Keep as available if stock remains
                        $rental->car->update(['status' => 'available']);
                    }
                }
            }
        }

        return redirect()->route('staff.payments.show', $payment)
            ->with('success', 'Payment confirmed and booking/rental re-synced.');
    }
}

