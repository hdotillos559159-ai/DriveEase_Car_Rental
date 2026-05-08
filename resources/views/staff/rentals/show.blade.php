@extends('layouts.app')

@section('title', 'Rental Details')
@section('page-title', 'Rental Details')

@section('content')
<div class="container-fluid">

    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">{{ $rental->rental_number }}</h4>

            @if($rental->status === 'active')
                <span class="badge badge-active px-3 py-2">Active</span>
            @elseif($rental->status === 'completed')
                <span class="badge badge-completed px-3 py-2">Completed</span>
            @else
                <span class="badge badge-overdue px-3 py-2">Overdue</span>
            @endif
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <strong>Customer:</strong> {{ $rental->customer->user->name ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>Car:</strong> {{ $rental->car->brand }} {{ $rental->car->model }} ({{ $rental->car->plate_number }})
            </div>
            <div class="col-md-6">
                <strong>Start Date:</strong> {{ \Carbon\Carbon::parse($rental->start_date)->format('M d, Y') }}
            </div>
            <div class="col-md-6">
                <strong>End Date:</strong> {{ \Carbon\Carbon::parse($rental->end_date)->format('M d, Y') }}
            </div>
            <div class="col-md-6">
                <strong>Daily Rate:</strong> ₱{{ number_format($rental->daily_rate, 2) }}
            </div>
            <div class="col-md-6">
                <strong>Total Amount:</strong> ₱{{ number_format($rental->total_amount, 2) }}
            </div>
            <div class="col-md-6">
                <strong>Start Mileage:</strong> {{ number_format($rental->start_mileage) }}
            </div>
            <div class="col-md-6">
                <strong>End Mileage:</strong> {{ $rental->end_mileage ? number_format($rental->end_mileage) : '-' }}
            </div>
            <div class="col-md-6">
                <strong>Discount:</strong> ₱{{ number_format($rental->discount, 2) }}
            </div>
            <div class="col-md-6">
                <strong>Extra Charges:</strong> ₱{{ number_format($rental->extra_charges, 2) }}
            </div>
            <div class="col-12">
                <strong>Remarks:</strong> {{ $rental->remarks ?: '-' }}
            </div>
        </div>
    </div>

    @if(in_array($rental->status, ['active', 'overdue']))
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Return Car</h5>

            <form action="{{ route('staff.rentals.return', $rental) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Actual Return Date</label>
                        <input type="date" name="actual_return_date" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="cash">Cash</option>
                            <option value="gcash">GCash</option>
                            <option value="maya">Maya</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="debit_card">Debit Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Extra Charges</label>
                        <input type="number" step="0.01" name="extra_charges" value="0" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Remarks</label>
                        <input type="text" name="remarks" class="form-control">
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-accent">Return Car</button>
                    </div>
                </div>
            </form>
        </div>
    @endif

</div>
@endsection
