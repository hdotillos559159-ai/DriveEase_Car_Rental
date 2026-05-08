@extends('layouts.app')

@section('title', 'Staff Dashboard')
@section('page-title', 'Staff Dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-start">
        <div>
            <h2 class="fw-bold mb-1">Welcome, {{ auth()->user()->name }}</h2>
            <p class="text-muted mb-0">Staff dashboard for bookings and rental processing.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('staff.payments.index', ['status' => 'claimed_paid']) }}" class="btn btn-outline-primary">
                <i class="bi bi-bell me-1"></i> Payment Claims
                @if($stats['payment_claims'] > 0)
                    <span class="badge bg-danger ms-1">{{ $stats['payment_claims'] }}</span>
                @endif
            </a>
            <a href="{{ route('staff.bookings.index') }}" class="btn btn-accent">
                <i class="bi bi-calendar-event me-1"></i> View Bookings
            </a>
            <a href="{{ route('staff.rentals.index') }}" class="btn btn-outline-dark">
                <i class="bi bi-car-front me-1"></i> View Rentals
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card p-4 stat-card rounded-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Total Bookings</h6>
                        <h3 class="fw-bold">{{ $stats['total_bookings'] }}</h3>
                    </div>
                    <i class="bi bi-calendar-check fs-4" style="color: var(--accent);"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card p-4 stat-card rounded-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Pending</h6>
                        <h3 class="fw-bold">{{ $stats['pending_bookings'] }}</h3>
                    </div>
                    <i class="bi bi-hourglass-split fs-4" style="color: #f59e0b;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card p-4 stat-card rounded-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Confirmed</h6>
                        <h3 class="fw-bold">{{ $stats['confirmed_bookings'] }}</h3>
                    </div>
                    <i class="bi bi-check-circle fs-4" style="color: #10b981;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card p-4 stat-card rounded-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Active Rentals</h6>
                        <h3 class="fw-bold">{{ $stats['active_rentals'] }}</h3>
                    </div>
                    <i class="bi bi-car-front fs-4" style="color: #3b82f6;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card p-4 stat-card rounded-4 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Overdue Rentals</h6>
                        <h3 class="fw-bold text-danger">{{ $stats['overdue_rentals'] }}</h3>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card p-4 stat-card rounded-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Revenue</h6>
                        <h3 class="fw-bold text-success">₱{{ number_format($stats['completed_payments'], 0) }}</h3>
                    </div>
                    <i class="bi bi-cash-stack fs-4" style="color: #10b981;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-6">
            <div class="card p-4 rounded-4 h-100">
                <h5 class="fw-bold mb-3">⚡ Quick Actions</h5>
                <div class="d-flex gap-2 flex-wrap">
                    @if($stats['payment_claims'] > 0)
                        <a href="{{ route('staff.payments.index', ['status' => 'claimed_paid']) }}" class="btn btn-warning">
                            <i class="bi bi-bell me-2"></i>Verify Customer Payments ({{ $stats['payment_claims'] }})
                        </a>
                    @endif
                    <a href="{{ route('staff.rentals.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-circle me-2"></i> Create New Rental
                    </a>
                    <a href="{{ route('staff.bookings.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-list-check me-2"></i> Review Pending Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-calendar-event me-2" style="color: var(--accent);"></i>Recent Bookings</h5>
                    <a href="{{ route('staff.bookings.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Booking #</th>
                                <th>Customer</th>
                                <th>Car</th>
                                <th>Pickup Date</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_bookings as $booking)
                                <tr>
                                    <td class="fw-semibold">{{ $booking->booking_number }}</td>
                                    <td>{{ $booking->customer->user->name ?? '-' }}</td>
{{ $booking->car->brand ?? '-' }} {{ $booking->car->model ?? '' }}
                                    <td>{{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}</td>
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
                                        <a href="{{ route('staff.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No recent bookings.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Rentals -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-car-front me-2" style="color: #3b82f6;"></i>Recent Rentals</h5>
                    <a href="{{ route('staff.rentals.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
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
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_rentals as $rental)
                                <tr>
                                    <td class="fw-semibold">{{ $rental->rental_number }}</td>
                                    <td>{{ $rental->customer->user->name ?? '-' }}</td>
{{ $rental->car->brand ?? '' }} {{ $rental->car->model ?? '' }}
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($rental->start_date)->format('M d, Y') }}</div>
                                        <small class="text-muted">to {{ \Carbon\Carbon::parse($rental->end_date)->format('M d, Y') }}</small>
                                    </td>
                                    <td class="fw-semibold text-success">₱{{ number_format($rental->total_amount, 2) }}</td>
                                    <td>
                                        @if($rental->status === 'active')
                                            <span class="badge bg-primary px-3 py-2">Active</span>
                                        @elseif($rental->status === 'completed')
                                            <span class="badge bg-success px-3 py-2">Completed</span>
                                        @elseif($rental->status === 'overdue')
                                            <span class="badge bg-danger px-3 py-2">Overdue</span>
                                        @else
                                            <span class="badge bg-secondary px-3 py-2">{{ ucfirst($rental->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('staff.rentals.show', $rental) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No recent rentals.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

