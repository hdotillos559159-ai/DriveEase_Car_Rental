@extends('layouts.app')

@section('title', 'My Payments')
@section('page-title', 'My Payments')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        <h4 class="mb-3">Payment History</h4>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Payment #</th>
                        <th>Rental #</th>
                        <th>Car</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->payment_number }}</td>
                            <td>{{ $payment->rental->rental_number ?? '-' }}</td>
{{ $payment->rental->car->brand ?? '-' }} {{ $payment->rental->car->model ?? '' }}
                            <td>₱{{ number_format($payment->amount ?? 0, 2) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '-')) }}</td>
                            <td>
                                @if($payment->status === 'completed')
                                    <span class="badge bg-success">Paid</span>
                                @elseif($payment->status === 'claimed_paid')
                                    <span class="badge bg-info text-dark">Submitted - Staff Verification</span>
                                @elseif($payment->status === 'pending')
                                    <span class="badge bg-warning text-dark">
                                        {{ $payment->payment_method === 'cash' ? 'Cash - Pay Staff' : 'Pending' }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($payment->status ?? '-') }}</span>
                                @endif
                            </td>
                            <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y h:i A') : '-' }}</td>
                            <td>
                                <a href="{{ route('customer.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No payment records available yet.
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
