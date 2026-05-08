@extends('layouts.app')

@section('title', 'Booking Details')
@section('page-title', 'Booking Details')

@section('content')
<div class="container-fluid">
    @if(!isset($booking) || !$booking)
        <div class="alert alert-danger">
            Booking not found.
        </div>
    @else
    @php
        $amountPaid = $booking->completed_payments_total;
        $amountDue = $booking->amount_due_for_confirmation;
        $isFullyPaid = $booking->isFullyPaid();
    @endphp

    <div class="card p-4 rounded-4">
        <h3 class="fw-bold mb-4">{{ $booking->booking_number }}</h3>

        <div class="row g-3">
            <div class="col-md-6">
                <strong>Customer:</strong> {{ $booking->customer->user->name ?? '-' }}
            </div>

            <div class="col-md-6">
{{ $booking->car->brand ?? '-' }} {{ $booking->car->model ?? '' }}
            </div>

            <div class="col-md-6">
                <strong>Pickup Date:</strong>
                {{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}
            </div>

            <div class="col-md-6">
                <strong>Return Date:</strong>
                {{ \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') }}
            </div>

            <div class="col-md-6">
                <strong>Pickup Location:</strong> {{ $booking->pickup_location }}
            </div>

            <div class="col-md-6">
                <strong>Return Location:</strong> {{ $booking->return_location }}
            </div>

            <div class="col-md-6">
                <strong>Total Amount:</strong> PHP {{ number_format($booking->total_amount, 2) }}
            </div>

            <div class="col-md-6">
                <strong>Status:</strong> {{ ucfirst($booking->status) }}
            </div>

            <div class="col-md-6">
                <strong>Paid Amount:</strong> PHP {{ number_format($amountPaid, 2) }}
            </div>

            <div class="col-md-6">
                <strong>Required for Confirmation:</strong> PHP {{ number_format($amountDue, 2) }}
            </div>

            <div class="col-12">
                <strong>Notes:</strong> {{ $booking->notes ?: '-' }}
            </div>
        </div>

        @if(! $booking->rental)
            <div class="alert alert-info mt-4 mb-0">
                No rental record exists yet for this booking. Please create the rental first, then confirm after the customer pays in full.
            </div>
        @elseif($booking->status === 'pending' && ! $isFullyPaid)
            <div class="alert alert-warning mt-4 mb-0">
                Staff cannot confirm this booking yet. The customer has paid PHP {{ number_format($amountPaid, 2) }}
                out of PHP {{ number_format($amountDue, 2) }}.
            </div>
        @endif

        <div class="mt-4 d-flex gap-2">
            @if(! $booking->rental)
                <a href="{{ route('staff.rentals.create', ['booking_id' => $booking->id]) }}" class="btn btn-primary">
                    Create Rental
                </a>
            @elseif($booking->status === 'pending')
                @if($isFullyPaid)
                    <form action="{{ route('staff.bookings.confirm', $booking) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Confirm Booking</button>
                    </form>
                @else
                    <button type="button" class="btn btn-secondary" disabled>Waiting for Full Payment</button>
                @endif
            @endif

@if($booking->status === 'pending' && !$booking->isFullyPaid())
                <form action="{{ route('staff.bookings.cancel', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">Cancel Booking</button>
                </form>
            @endif

            <a href="{{ route('staff.bookings.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
    @endif
</div>
@endsection
