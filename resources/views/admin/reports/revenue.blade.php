@extends('layouts.app')

@section('title', 'Revenue Report')
@section('page-title', 'Revenue Report')

@section('content')
<div class="container-fluid">
    <div class="mb-3">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Reports
        </a>
    </div>

    <div class="card p-4 mb-4 report-panel">
        <form method="GET" action="{{ route('admin.reports.revenue') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">From</label>
                    <input type="date" name="from" class="form-control" value="{{ $from->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">To</label>
                    <input type="date" name="to" class="form-control" value="{{ $to->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <h6 class="text-muted">Total Revenue</h6>
                <h3 class="fw-bold">₱{{ number_format($totalRevenue, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6 class="text-muted">Cash Revenue</h6>
                <h3 class="fw-bold">₱{{ number_format($cashRevenue, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h6 class="text-muted">Digital Revenue</h6>
                <h3 class="fw-bold">₱{{ number_format($digitalRevenue, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="card p-4">
        <h4 class="fw-bold mb-3">Completed Payments</h4>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Payment #</th>
                        <th>Customer</th>
                        <th>Rental #</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Paid At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_number }}</td>
                            <td>{{ $payment->customer->user->name ?? '-' }}</td>
                            <td>{{ $payment->rental->rental_number ?? '-' }}</td>
                            <td>₱{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No revenue records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
