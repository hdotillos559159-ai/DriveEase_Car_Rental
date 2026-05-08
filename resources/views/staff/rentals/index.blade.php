@extends('layouts.app')

@section('title', 'Rentals')
@section('page-title', 'Rental Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Rental Management</h2>
            <p class="text-muted mb-0">View all rental transactions here.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
            @if(auth()->user()->role === 'staff' || auth()->user()->role === 'admin')
                <a href="{{ route('staff.rentals.create') }}" class="btn btn-accent">
                    <i class="bi bi-plus-circle me-1"></i> Create Rental
                </a>
            @endif
        </div>
    </div>

    <div class="filter-card mb-4">
        <form method="GET" action="{{ request()->url() }}">
            <div class="row g-3">
                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Search rental #, customer, or car"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ request()->url() }}" class="btn btn-outline-secondary w-100">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Rental #</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Dates</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rentals as $rental)
                        <tr>
                            <td class="fw-semibold">{{ $rental->rental_number }}</td>

                            <td>
                                {{ $rental->customer->user->name ?? '-' }}
                            </td>

                            <td>
{{ $rental->car->brand ?? '' }} {{ $rental->car->model ?? '' }}
                                <br>
                                <small class="text-muted">{{ $rental->car->plate_number ?? '-' }}</small>
                            </td>

                            <td>
                                <div>{{ \Carbon\Carbon::parse($rental->start_date)->format('M d, Y h:i A') }}</div>
                                <small class="text-muted">
                                    to {{ \Carbon\Carbon::parse($rental->end_date)->format('M d, Y h:i A') }}
                                </small>
                            </td>

                            <td class="fw-semibold text-success">
                                ₱{{ number_format($rental->total_amount, 2) }}
                            </td>

                            <td>
                                @if($rental->status === 'active')
                                    <span class="badge badge-active px-3 py-2">Active</span>
                                @elseif($rental->status === 'completed')
                                    <span class="badge badge-completed px-3 py-2">Completed</span>
                                @elseif($rental->status === 'overdue')
                                    <span class="badge badge-overdue px-3 py-2">Overdue</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">{{ ucfirst($rental->status) }}</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.rentals.show', $rental) }}" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    @else
                                        <a href="{{ route('staff.rentals.show', $rental) }}" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>

                                        @if(in_array($rental->status, ['active', 'overdue']))
                                            <a href="{{ route('staff.rentals.show', $rental) }}" class="btn btn-sm btn-outline-success">
                                                Return Car
                                            </a>
                                        @endif

                                        @if($rental->status === 'completed')
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteRentalCompleted({{ $rental->id }})">
                                                <i class="bi bi-trash me-1"></i> Delete
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No rentals found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $rentals->links() }}
        </div>
    </div>
</div>

<script>
    function deleteRentalCompleted(rentalId) {
        if (typeof Swal === 'undefined') {
            alert('SweetAlert not loaded');
            return;
        }

        Swal.fire({
            title: 'Delete this rental?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (!result.isConfirmed) return;

            Swal.fire({
                icon: 'info',
                title: 'Not implemented',
                text: 'Delete route is not configured yet.',
            });
        });
    }
</script>

@endsection
