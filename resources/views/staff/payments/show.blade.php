@extends('layouts.app')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')
<div class="container-fluid">
    <div class="card p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">{{ $payment->payment_number }}</h2>
                <p class="text-muted mb-0">Payment record details.</p>
            </div>
            <a href="{{ route('staff.payments.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <strong>Customer:</strong> {{ $payment->customer->user->name ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>Rental Number:</strong> {{ $payment->rental->rental_number ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>Booking Number:</strong> {{ $payment->rental->booking->booking_number ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>Car:</strong> {{ $payment->rental->car->brand ?? $payment->rental->car->make ?? '-' }} {{ $payment->rental->car->model ?? '' }}
            </div>
            <div class="col-md-6">
                <strong>Amount:</strong> ₱{{ number_format($payment->amount, 2) }}
            </div>
            <div class="col-md-6">
                <strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '-')) }}
            </div>
            <div class="col-md-6">
                <strong>Status:</strong>
                @if($payment->status === 'completed')
                    <span class="badge bg-success px-3 py-2">Paid</span>
                @elseif($payment->status === 'claimed_paid')
                    <span class="badge bg-info text-dark px-3 py-2"><i class="bi bi-bell me-1"></i>Customer Paid - Verify</span>
                @elseif($payment->status === 'pending')
                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                @else
                    <span class="badge bg-secondary px-3 py-2">{{ ucfirst($payment->status) }}</span>
                @endif
            </div>
            <div class="col-md-6">
                <strong>Transaction Reference:</strong> {{ $payment->transaction_reference ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>Paid At:</strong> {{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y h:i A') : '-' }}
            </div>
            <div class="col-12">
                <strong>Notes:</strong> {{ $payment->notes ?: '-' }}
            </div>
        </div>

        @if($payment->rental && $payment->rental->booking)
            @php
                $booking = $payment->rental->booking;
                $isFullyPaid = $booking->isFullyPaid();
            @endphp

            <div class="mt-4 p-3 rounded-3 {{ $isFullyPaid ? 'bg-success-subtle border border-success' : 'bg-warning-subtle border border-warning' }}">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi {{ $isFullyPaid ? 'bi-check-circle-fill text-success' : 'bi-hourglass-split text-warning' }}"></i>
                    <strong>Booking Status:</strong>
                    @if($isFullyPaid)
                        Fully paid. Booking is confirmed.
                    @else
                        Waiting for full payment.
                    @endif
                </div>
            </div>
        @endif

        @if($payment->status !== 'completed')
            <div class="mt-5 pt-4 border-top">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-check-circle text-success me-2"></i>Confirm Payment
                </h5>

                @if($payment->payment_method === 'cash')
                    <div class="alert alert-info rounded-3 mb-4">
                        <h6>Cash Payment Verification</h6>
                        <p class="mb-0">Customer selected cash payment. After receiving the cash, click <strong>Mark as Cash Paid</strong>. The customer will see Payment Successful and the booking will be confirmed when fully paid.</p>
                    </div>
                @elseif($payment->payment_method === 'gcash')
                    <div class="alert alert-info rounded-3 mb-4">
                        <h6>GCash Payment Submitted</h6>
                        <p class="mb-0">Customer submitted GCash reference <strong>{{ $payment->transaction_reference ?? 'N/A' }}</strong>. Verify it, then confirm this payment to confirm the booking.</p>
                    </div>

                @elseif($payment->payment_method === 'debit_card')
                    <div class="alert alert-info rounded-3 mb-4">
                        <h6>Card Payment Verification</h6>
                        <p class="mb-0">Customer will pay via debit card at counter. Verify card transaction during pickup.</p>
                    </div>
                @endif



                <form action="{{ route('staff.payments.markPaid', $payment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-3">
                        <label class="form-label">Verification Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Cash verified at pickup, customer John Doe..."></textarea>
                    </div>

                    <button type="submit" class="btn {{ $payment->payment_method === 'cash' ? 'btn-outline-success' : 'btn-success' }} px-4">
                        <i class="bi bi-check-lg me-2"></i>
                        {{ $payment->payment_method === 'cash' ? 'Mark as Cash Paid' : 'Confirm Payment' }}
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection

