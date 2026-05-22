@extends('layouts.app')

@section('title', 'Create Rental')
@section('page-title', 'Create Rental')

@section('content')
<div class="container-fluid">
    <div class="card p-4">
        <h4 class="fw-bold mb-4">New Rental</h4>

        <form action="{{ route('admin.rentals.store') }}" method="POST">
            @csrf

            @if($booking)
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <div class="alert alert-info">
                    Creating rental from booking <strong>{{ $booking->booking_number }}</strong>
                </div>
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Customer</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">Select customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">
                                {{ $customer->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Car</label>
                    <select name="car_id" class="form-select" required>
                        <option value="">Select car</option>
                        @foreach($available_cars as $car)
                            <option value="{{ $car->id }}">
{{ $car->brand }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Staff</label>
                    <select name="staff_id" class="form-select" required>
                        <option value="">Select staff</option>
                        @foreach($staffMembers as $staff)
                            <option value="{{ $staff->id }}" {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                {{ $staff->user->name }} ({{ $staff->employee_id }})
                            </option>
                        @endforeach
                    </select>
                    @error('staff_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Start Date</label>
                    <input type="datetime-local" name="start_date" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">End Date</label>
                    <input type="datetime-local" name="end_date" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Start Mileage</label>
                    <input type="number" name="start_mileage" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">Select payment method</option>
                        <option value="cash">Cash</option>
                        <option value="gcash">GCash</option>
                        <option value="maya">Maya</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="debit_card">Debit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Discount</label>
                    <input type="number" step="0.01" name="discount" class="form-control" value="0">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Extra Charges</label>
                    <input type="number" step="0.01" name="extra_charges" class="form-control" value="0">
                </div>

                <div class="col-12">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" rows="3" class="form-control"></textarea>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-accent">Save Rental</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
