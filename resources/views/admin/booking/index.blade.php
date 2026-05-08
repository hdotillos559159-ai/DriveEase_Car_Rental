@extends('layouts.app')

@section('title', 'Bookings')
@section('page-title', 'Bookings')

@section('content')
<style>
    .booking-management-table .amount-column {
        text-align: right;
    }

    .booking-management-table .status-column {
        text-align: center;
    }

    .booking-management-table .action-column {
        text-align: center;
        width: 180px;
    }

    .booking-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: .4rem;
        flex-wrap: wrap;
        max-width: 180px;
        margin-left: auto;
        margin-right: auto;
    }

    .booking-actions .btn {
        min-width: 76px;
        padding-left: .55rem;
        padding-right: .55rem;
    }

    .booking-actions .btn-awaiting {
        min-width: 156px;
    }
</style>

<div class="container-fluid">
    <div class="card p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Booking Management</h2>
                <p class="text-muted mb-0">View and manage all customer bookings.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle booking-management-table">
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th class="amount-column">Total</th>
                        <th class="status-column">Status</th>
                        <th class="action-column">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        @php
                            $amountPaid = $booking->completed_payments_total;
                            $amountDue = $booking->amount_due_for_confirmation;
                            $isFullyPaid = $booking->isFullyPaid();
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $booking->booking_number }}</td>
                            <td>{{ $booking->customer->user->name ?? '-' }}</td>
                            <td>{{ $booking->car->brand ?? '' }} {{ $booking->car->model ?? '' }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') }}</td>
                            <td class="amount-column">PHP {{ number_format($booking->total_amount, 2) }}</td>
                            <td class="status-column">
                                @if($booking->status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="badge bg-success px-3 py-2">Confirmed</span>
                                @elseif($booking->status === 'completed')
                                    <span class="badge bg-primary px-3 py-2">Completed</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="badge bg-danger px-3 py-2">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                            <td class="action-column">
                                <div class="booking-actions">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>

                                    @if($booking->status === 'cancelled' || $booking->status === 'completed')
                                        <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="m-0 delete-form" onsubmit="return handleDelete(event, { title: `Delete booking ${'$'}{{ $booking->booking_number }}?`, confirmButtonText: 'Yes, Delete' })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                    @if($booking->status === 'pending')
                                        @if($isFullyPaid)
                                            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    Confirm
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-secondary btn-awaiting" disabled title="Paid {{ number_format($amountPaid, 2) }} of {{ number_format($amountDue, 2) }}">
                                                Awaiting
                                            </button>
                                        @endif
                                    @endif

                                    @if($booking->status === 'pending' && ! $isFullyPaid)
                                        <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
