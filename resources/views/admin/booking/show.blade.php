@extends('layouts.app')

@section('title', 'Booking Details')
@section('page-title', 'Booking Details')

@section('content')
<div class="container-fluid">
    @php
        $amountPaid = $booking->completed_payments_total;
        $amountDue = $booking->amount_due_for_confirmation;
        $isFullyPaid = $booking->isFullyPaid();
    @endphp

    <div class="card p-4 rounded-4">
        <h3 class="fw-bold mb-4">{{ $booking->booking_number }}</h3>

        <div class="row g-3">
            <div class="col-md-6"><strong>Customer:</strong> {{ $booking->customer->user->name ?? '-' }}</div>
{{ $booking->car->brand ?? '' }} {{ $booking->car->model ?? '' }}
            <div class="col-md-6"><strong>Pickup Date:</strong> {{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}</div>
            <div class="col-md-6"><strong>Return Date:</strong> {{ \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') }}</div>
            @php
                $pickupLocation = trim((string) ($booking->pickup_location ?? ''));
                $returnLocation = trim((string) ($booking->return_location ?? ''));
            @endphp

            @if($pickupLocation !== '')
                <div class="col-md-6"><strong>Pickup Location:</strong> {{ $pickupLocation }}</div>
            @endif

            @if($returnLocation !== '')
                <div class="col-md-6"><strong>Return Location:</strong> {{ $returnLocation }}</div>
            @endif
            <div class="col-md-6"><strong>Total Amount:</strong> PHP {{ number_format($booking->total_amount, 2) }}</div>
            <div class="col-md-6"><strong>Status:</strong> {{ ucfirst($booking->status) }}</div>
            <div class="col-md-6"><strong>Paid Amount:</strong> PHP {{ number_format($amountPaid, 2) }}</div>
            <div class="col-md-6"><strong>Required for Confirmation:</strong> PHP {{ number_format($amountDue, 2) }}</div>
            <div class="col-12"><strong>Notes:</strong> {{ $booking->notes ?: '-' }}</div>
        </div>

        @if($booking->status === 'pending' && ! $isFullyPaid)
            <div class="alert alert-warning mt-4 mb-0">
                This booking cannot be confirmed yet. The customer has paid PHP {{ number_format($amountPaid, 2) }}
                out of PHP {{ number_format($amountDue, 2) }}.
            </div>
        @endif

        <div class="mt-4 d-flex gap-2">
            @if($booking->status === 'pending')
                @if($isFullyPaid)
                    <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-success">Confirm Booking</button>
                    </form>
                @else
                    <button type="button" class="btn btn-secondary" disabled>Waiting for Full Payment</button>
                @endif
            @endif

@if($booking->status === 'pending' && !$isFullyPaid())
                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-danger">Cancel Booking</button>
                </form>
            @endif

            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
