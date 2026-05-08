@extends('layouts.app')

@section('title', 'Payments')
@section('page-title', 'Payment Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Payment Management</h2>
            <p class="text-muted mb-0">View and manage all rental payments here.</p>
        </div>

        <a href="{{ route('admin.payments.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-circle me-1"></i> Record Payment
        </a>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Payment #</th>
                        <th>Customer</th>
                        <th>Rental #</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_number }}</td>
                            <td>{{ $payment->customer->user->name ?? '-' }}</td>
                            <td>{{ $payment->rental->rental_number ?? '-' }}</td>
                            <td class="fw-semibold text-success">₱{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>
                                @if($payment->status === 'completed')
                                    <span class="badge bg-success px-3 py-2">Completed</span>
                                @elseif($payment->status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2">Failed</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection