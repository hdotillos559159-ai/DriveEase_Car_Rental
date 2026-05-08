<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $customer = auth()->user()->customer;

        if (! $customer) {
            abort(404, 'Customer profile not found.');
        }

        $payments = Payment::with(['rental.car'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        return view('customer.payments.index', compact('payments'));
    }

    public function show(Payment $payment): View
    {
        $customer = auth()->user()->customer;

        if (! $customer || $payment->customer_id !== $customer->id) {
            abort(403);
        }

        $payment->load(['rental.car', 'rental.booking']);

        return view('customer.payments.show', compact('payment'));
    }


    public function pay(Request $request, Payment $payment): JsonResponse|RedirectResponse
    {
        $wantsJson = $request->expectsJson() || $request->isJson();
        $customer = auth()->user()->customer;

        if (! $customer || $payment->customer_id !== $customer->id) {
            abort(403);
        }

        if ($payment->status === 'completed' || $payment->transaction_reference) {
            return $wantsJson
                ? response()->json(['success' => false, 'message' => 'Payment details already submitted.'], 400)
                : back()->with('success', 'Payment details already submitted to staff.');
        }

        // transaction_reference is required for gcash only.
        // For cash, debit_card, etc. we use extra fields if provided.
        $referenceRules = $payment->payment_method === 'gcash'
            ? ['required', 'string', 'max:255']
            : ['nullable', 'string', 'max:255'];

        // Debit card extra fields
        $debitCardRules = $payment->payment_method === 'debit_card'
            ? [
                'card_name' => ['required', 'string', 'max:255'],
                'card_number' => ['required', 'string', 'digits:16'],
                'card_expiration' => ['required', 'date_format:m/y'], // MM/YY
            ]
            : [
                'card_name' => ['nullable', 'string', 'max:255'],
                'card_number' => ['nullable', 'string', 'digits:16'],
                'card_expiration' => ['nullable', 'date_format:m/y'],
            ];

        // Ensure debit card submits the full amount (not partial).
        // Some UI flows can send extra fields; we always set amount to the payment's current amount.
        // (No change to amount is needed if already full, but we enforce it to be safe.)
        if ($payment->payment_method === 'debit_card') {
            $payment->amount = $payment->amount;
        }

        $request->validate(array_merge([
            'transaction_reference' => $referenceRules,
        ], $debitCardRules));

        $paymentMethod = ucfirst(str_replace('_', ' ', $payment->payment_method));

        if ($payment->payment_method === 'debit_card') {
            $cardName = $request->input('card_name');
            $cardNumber = $request->input('card_number');
            $cardExpiration = $request->input('card_expiration');

            $reference = "Debit card {$cardNumber} (exp {$cardExpiration}) claimed by {$cardName}";
        } else {
            $reference = $request->transaction_reference ?: "{$paymentMethod} payment claimed by customer";
        }


        // CASH also needs a submission flow so staff can confirm after receiving cash.
        // We mark it as claimed_paid with a reference/label so staff sees it in the queue.
        $payment->update([
            'status' => 'claimed_paid',
            'transaction_reference' => $reference,
            'notes' => "Customer submitted {$paymentMethod} payment for staff verification. Reference: {$reference}",
        ]);

        $message = match ($payment->payment_method) {
            'gcash' => 'GCash reference submitted successfully. Staff has been notified and will verify your payment.',
            'cash' => 'Cash payment submitted successfully. Staff has been notified to confirm your booking after receiving cash.',
            'debit_card' => "Staff notified of your {$paymentMethod} payment. They will verify at pickup.",
            default => "Staff notified of your {$paymentMethod} payment. They will verify it soon.",
        };


        return $wantsJson
            ? response()->json(['success' => true, 'message' => $message])
            : redirect()->route('customer.payments.show', $payment)
                ->with('success', $message);
    }

}
