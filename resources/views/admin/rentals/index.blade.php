@extends('layouts.app')

@section('title', 'Rental Management')
@section('page-title', 'Rental Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Rental Management</h2>
            <p class="text-muted mb-0">View all rental transactions here.</p>
        </div>

        <a href="{{ route('admin.rentals.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-circle me-1"></i> Create Rental
        </a>
    </div>

    <div class="filter-card mb-4">
        <form method="GET" action="{{ route('admin.rentals.index') }}">
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Search rental #, customer, or car">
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
                    <button type="submit" class="btn btn-dark w-100">Filter</button>
                    <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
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

                            <td>{{ $rental->customer->user->name ?? '-' }}</td>

                            {{-- FIXED: properly inside <td> --}}
                            <td>
                                {{ $rental->car->brand ?? '' }}
                                {{ $rental->car->model ?? '' }}
                            </td>

                            <td>
                                <div>{{ \Carbon\Carbon::parse($rental->start_date)->format('M d, Y') }}</div>
                                <small class="text-muted">
                                    to {{ \Carbon\Carbon::parse($rental->end_date)->format('M d, Y') }}
                                </small>
                            </td>

                            <td class="fw-semibold text-success">
                                ₱{{ number_format($rental->total_amount, 2) }}
                            </td>

                            <td>
                                @if($rental->status === 'active')
                                    <span class="badge bg-primary px-3 py-2">Active</span>
                                @elseif($rental->status === 'completed')
                                    <span class="badge bg-success px-3 py-2">Completed</span>
                                @elseif($rental->status === 'overdue')
                                    <span class="badge bg-danger px-3 py-2">Overdue</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">
                                        {{ ucfirst($rental->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.rentals.show', $rental) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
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
@endsection