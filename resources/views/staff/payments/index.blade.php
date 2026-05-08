@extends('layouts.app')

@section('title', 'Staff Payments')
@section('page-title', 'Payment Records')

@section('content')
<div class="container-fluid">
    <div class="card p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Payment Records</h2>
                <p class="text-muted mb-0">View all customer payments and their status.</p>
            </div>
            <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control rounded-3" placeholder="Search payment or customer..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select rounded-3">
                    <option value="">All Statuses</option>

                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="claimed_paid" {{ request('status') === 'claimed_paid' ? 'selected' : '' }}>Payment Claimed</option>

                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 rounded-3">Filter</button>
            </div>
            @if(request()->hasAny(['search', 'status']))
                <div class="col-md-2">
                    <a href="{{ route('staff.payments.index') }}" class="btn btn-outline-secondary w-100 rounded-3">Clear</a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Payment #</th>
                        <th>Customer</th>
                        <th>Rental #</th>
                        <th>Car</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->payment_number }}</td>
                            <td>{{ $payment->customer->user->name ?? '-' }}</td>
                            <td>{{ $payment->rental->rental_number ?? '-' }}</td>
{{ $payment->rental->car->brand ?? '-' }} {{ $payment->rental->car->model ?? '' }}
                            <td>₱{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '-')) }}</td>
                            <td>

                                @if($payment->status === 'completed')
                                    <span class="badge bg-success px-3 py-2">Paid</span>
                                @elseif($payment->status === 'claimed_paid')
                                    <span class="badge bg-info text-dark px-3 py-2"><i class="bi bi-bell me-1"></i>Claimed - Verify</span>
                                @elseif($payment->status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">{{ ucfirst($payment->status) }}</span>
                                @endif

                            </td>
                            <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y h:i A') : '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('staff.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No payment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($payments, 'links'))
            <div class="mt-3">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

