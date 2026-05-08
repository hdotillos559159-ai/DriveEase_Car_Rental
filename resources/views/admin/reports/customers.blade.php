@extends('layouts.app')

@section('title', 'Customer Report')
@section('page-title', 'Customer Report')

@section('content')
<div class="container-fluid">
    <div class="mb-3">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Reports
        </a>
    </div>

    <div class="card p-4 report-panel">
        <h4 class="fw-bold mb-3">Customer Performance</h4>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Rentals</th>
                        <th>Total Paid</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $customer->user->name ?? '-' }}</td>
                            <td>{{ $customer->user->email ?? '-' }}</td>
                            <td>{{ $customer->rentals_count }}</td>
                            <td>₱{{ number_format($customer->payments_sum_amount ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $customers->links() }}
        </div>
    </div>
</div>
@endsection
