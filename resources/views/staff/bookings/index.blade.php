@extends('layouts.app')

@section('title', 'Staff Bookings')
@section('page-title', 'Staff Bookings')

@section('content')
<div class="container-fluid">
    <div class="card p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Booking Management</h2>
                <p class="text-muted mb-0">View and manage customer bookings.</p>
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

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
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
{{ $booking->car->brand ?? '-' }} {{ $booking->car->model ?? '' }}
                            <td>{{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') }}</td>

                            <td>
                                @php
                                    $hasPaymentRecord = $booking->payments()->exists();
                                @endphp

                                @if($amountPaid > 0)
                                    @if($isFullyPaid)
                                        <span class="badge bg-success px-3 py-2">Fully Paid</span>
                                    @else
                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            Partial: {{ number_format($amountPaid, 2) }}/{{ number_format($amountDue, 2) }}
                                        </span>
                                    @endif
                                @elseif($hasPaymentRecord)
                                    <span class="badge bg-warning text-dark px-3 py-2">Payment Pending</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">No Record</span>
                                @endif
                            </td>

                            <td>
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

                            <td class="text-end">
                                <a href="{{ route('staff.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                    View
                                </a>




                                @if($booking->status === 'pending')
                                    @if($isFullyPaid)
                                        <form action="{{ route('staff.bookings.confirm', $booking) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">
                                                Confirm
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>
                                            Waiting for Full Payment
                                        </button>
                                    @endif
                                @endif

                                @if($booking->status === 'confirmed')
                                    <form action="{{ route('staff.bookings.return', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-dark">
                                            Return
                                        </button>
                                    </form>

                                    <form action="{{ route('staff.bookings.destroy', $booking) }}" method="POST" class="d-inline delete-form"
                                        onsubmit="return handleDelete(event, { title: 'Delete this booking?', confirmButtonText: 'Yes, Delete' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger ms-1">
                                            Delete
                                        </button>
                                    </form>
                                @endif




@if($booking->status === 'pending' && !$isFullyPaid)


                                    <form action="{{ route('staff.bookings.cancel', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Cancel
                                        </button>
                                    </form>
                                @elseif($booking->status === 'cancelled')
                                    <form action="{{ route('staff.bookings.destroy', $booking) }}" method="POST" class="d-inline delete-form"
                                        onsubmit="return handleDelete(event, { title: 'Delete this cancelled booking?', confirmButtonText: 'Yes, Delete' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No bookings found.
                            </td>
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
