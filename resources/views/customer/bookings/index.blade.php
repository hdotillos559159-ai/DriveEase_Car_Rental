@extends('layouts.app')

@section('title', 'My Bookings')
@section('page-title', 'My Bookings')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success rounded-3 mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($bookings->count())
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Car</th>
                                <th>Pickup Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                                <tr>
                                    <td>
                                        {{ $booking->car->year ?? '' }}
                                        {{ $booking->car->brand ?? '' }}
                                        {{ $booking->car->model ?? '' }}
                                    </td>

                                    <td>{{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') }}</td>

                                    <td>
                                        @if($booking->status === 'pending')
                                            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                        @elseif($booking->status === 'confirmed')
                                            <span class="badge bg-success px-3 py-2">Confirmed</span>
                                        @elseif($booking->status === 'cancelled')
                                            <span class="badge bg-danger px-3 py-2">Cancelled</span>
                                        @elseif($booking->status === 'completed')
                                            <span class="badge bg-primary px-3 py-2">Completed</span>
                                        @else
                                            <span class="badge bg-secondary px-3 py-2">{{ ucfirst($booking->status) }}</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{-- Cancel Button --}}
                                        @if($booking->status === 'pending')
                                            <form action="{{ route('customer.bookings.cancel', $booking) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Cancel this booking? This action cannot be undone.')">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-danger">
                                                    Cancel
                                                </button>
                                            </form>
                                        @elseif($booking->status === 'cancelled' || $booking->status === 'completed')
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="if (typeof Swal !== 'undefined') { Swal.fire({title:'Delete booking?',text:'Delete route not configured yet.',icon:'info'}); } else { alert('Delete route not configured yet.'); }">
                                                Delete
                                            </button>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="mb-0 text-muted">You have no bookings yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
