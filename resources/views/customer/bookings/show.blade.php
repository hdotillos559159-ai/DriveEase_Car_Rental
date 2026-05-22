@extends('layouts.app')

@section('title', 'Booking Details')
@section('page-title', 'Booking Details')

@section('content')
<div class="container-fluid">
    <div class="card p-4 rounded-4">
        <h3 class="fw-bold mb-4">{{ $booking->booking_number }}</h3>

        <div class="row g-3">
            <div class="col-md-6">
{{ $booking->car->brand ?? '-' }} {{ $booking->car->model ?? '' }}
            </div>

            <div class="col-md-6">
                <strong>Status:</strong> {{ ucfirst($booking->status) }}
            </div>

            <div class="col-md-6">
                <strong>Pickup Date:</strong> {{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}
            </div>

            <div class="col-md-6">
                <strong>Return Date:</strong> {{ \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') }}
            </div>

            <div class="col-md-6">
                <strong>Pickup Location:</strong> {{ $booking->pickup_location }}
            </div>

            <div class="col-md-6">
                <strong>Return Location:</strong> {{ $booking->return_location }}
            </div>

            <div class="col-md-6">
                <strong>Total Amount:</strong> ₱{{ number_format($booking->total_amount, 2) }}
            </div>

            <div class="col-12">
                <strong>Notes:</strong> {{ $booking->notes ?: '-' }}
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            @php
                $canCancel = ($booking->status === 'pending') && ! $booking->isFullyPaid();
                $canReturn = in_array($booking->status, ['confirmed', 'completed'], true);
            @endphp

            @if($canCancel)
                <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">Cancel Booking</button>
                </form>
            @endif

            @if($canReturn)
                <form action="{{ route('customer.bookings.return', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    {{-- BookingController@returnCar currently requires actual_return_date --}}
                    <input type="hidden" name="actual_return_date" value="{{ now()->toDateString() }}">
                    <button type="submit" class="btn btn-success" {{ $booking->status === 'completed' ? 'disabled' : '' }}>
                        {{ $booking->status === 'completed' ? 'Already Returned' : 'Return Car' }}
                    </button>
                </form>
            @endif


            <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>

    </div>
</div>
@endsection
