@extends('layouts.app')

@section('title', 'Record Payment')
@section('page-title', 'Record Payment')

@section('content')
<div class="container-fluid">
    <div class="card p-4">
        <h4 class="fw-bold mb-4">New Payment</h4>

        <form action="{{ route('admin.payments.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Rental</label>
                    <select name="rental_id" class="form-select" required>
                        <option value="">Select rental</option>
                        @foreach($rentals as $rental)
                            <option value="{{ $rental->id }}">
                                {{ $rental->rental_number }} - {{ $rental->customer->user->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Amount</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="cash">Cash</option>
                        <option value="gcash">GCash</option>
                        <option value="maya">Maya</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="debit_card">Debit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Payment Type</label>
                    <select name="payment_type" class="form-select" required>
                        <option value="full">Full</option>
                        <option value="partial">Partial</option>
                        <option value="extra_charge">Extra Charge</option>
                        <option value="manual">Manual</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="completed">Completed</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Transaction Reference</label>
                    <input type="text" name="transaction_reference" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="3" class="form-control"></textarea>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-accent">Save Payment</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection