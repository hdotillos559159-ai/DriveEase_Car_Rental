@extends('layouts.app')

@section('title', 'Customer Dashboard')
@section('page-title', 'Customer Dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4 d-flex justify-content-between align-items-start">
        <div>
            <h2 class="fw-bold mb-1">Welcome, {{ auth()->user()->name }}</h2>
            <p class="text-muted mb-0">Manage your bookings and browse available cars.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('customer.bookings.index') }}" class="btn btn-accent">
                <i class="bi bi-calendar-check me-1"></i> My Bookings
            </a>
            <a href="{{ route('customer.payments.index') }}" class="btn btn-outline-dark">
                <i class="bi bi-credit-card me-1"></i> Payments
            </a>

            @php
                $pendingPaymentCount = $customer ? $customer->payments()->where('status', 'claimed_paid')->count() : 0;
            @endphp

            @if($pendingPaymentCount > 0)
                <span class="badge bg-danger ms-2">{{ $pendingPaymentCount }} pending verifications</span>
            @endif

        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Total Bookings</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['total_bookings'] }}</h3>
                    </div>
                    <i class="bi bi-calendar-check fs-4" style="color: var(--accent);"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Pending</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['pending_bookings'] }}</h3>
                    </div>
                    <i class="bi bi-hourglass-split fs-4" style="color: #f59e0b;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Confirmed</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['confirmed_bookings'] }}</h3>
                    </div>
                    <i class="bi bi-check-circle fs-4" style="color: #10b981;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted">Total Paid</h6>
                        <h3 class="fw-bold mb-0">₱{{ number_format($stats['total_payments'], 2) }}</h3>
                    </div>
                    <i class="bi bi-coin fs-4" style="color: #059669;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <div class="d-flex flex-column gap-2">
                    
                    <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-list-check me-1"></i> View My Bookings
                    </a>
                    <a href="{{ route('customer.payments.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-credit-card me-1"></i> Manage Payments
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-3">📊 My Activity Summary</h5>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="fw-bold text-primary">{{ $stats['total_rentals'] }}</h4>
                            <small class="text-muted">Total Rentals</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="fw-bold text-success">₱{{ number_format($stats['total_payments'], 2) }}</h4>
                            <small class="text-muted">Total Paid</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-calendar-event me-2" style="color: var(--accent);"></i>Recent Bookings</h4>
                <p class="text-muted mb-0">Your latest rental bookings</p>
            </div>
            <a href="{{ route('customer.bookings.index') }}" class="btn btn-sm btn-outline-primary">
                View All
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Car</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_bookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_number ?? 'N/A' }}</td>
                            <td>{{ $booking->car->brand ?? $booking->car->make ?? '-' }}</td>
                            <td>{{ $booking->pickup_date ? \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') : '-' }}</td>
                            <td>{{ $booking->return_date ? \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') : '-' }}</td>
                            <td>
                                @if($booking->status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="badge bg-success px-3 py-2">Confirmed</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="badge bg-danger px-3 py-2">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($booking->status === 'pending')
                                    <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" class="d-inline delete-form" onsubmit="return handleDelete(event, { title: 'Cancel this booking?', confirmButtonText: 'Yes, Cancel' })">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                    </form>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No bookings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-car-front me-2" style="color: #3b82f6;"></i>Recent Rentals</h4>
                <p class="text-muted mb-0">Your latest rental records</p>
            </div>
            <a href="{{ route('customer.payments.index') }}" class="btn btn-sm btn-outline-primary">
                View Payments
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Rental #</th>
                        <th>Car</th>
                        <th>Rental Dates</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_rentals as $rental)
                        <tr>
                            <td class="fw-semibold">{{ $rental->rental_number ?? 'N/A' }}</td>
                            <td>{{ $rental->car->brand ?? $rental->car->make ?? '-' }} {{ $rental->car->model ?? '' }}</td>
                            <td>
                                <div>{{ $rental->start_date ? $rental->start_date->format('M d, Y') : '-' }}</div>
                                <small class="text-muted">to {{ $rental->end_date ? $rental->end_date->format('M d, Y') : '-' }}</small>
                            </td>
                            <td class="fw-semibold text-success">₱{{ number_format($rental->total_amount ?? 0, 2) }}</td>
                            <td>
                                @if($rental->status === 'active')
                                    <span class="badge bg-primary px-3 py-2">Active</span>
                                @elseif($rental->status === 'completed')
                                    <span class="badge bg-success px-3 py-2">Completed</span>
                                @elseif($rental->status === 'overdue')
                                    <span class="badge bg-danger px-3 py-2">Overdue</span>
                                @elseif($rental->status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2">{{ ucfirst($rental->status ?? 'Unknown') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($rental->booking)
                                    <a href="{{ route('customer.bookings.show', $rental->booking) }}" class="btn btn-sm btn-outline-primary">View Booking</a>
                                @else
                                    <a href="{{ route('customer.payments.index') }}" class="btn btn-sm btn-outline-primary">View Payments</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No rentals yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-car-front me-2" style="color: var(--accent);"></i>Available Cars</h4>
                <p class="text-muted mb-0">Browse and book from our collection</p>
            </div>

            <div class="d-flex align-items-center gap-2">
                @php
                    $brandList = $brands ?? collect();
                @endphp

                <div class="d-flex flex-wrap align-items-center gap-2" aria-label="Brand filter">
                    <span class="fw-medium text-muted">Brands:</span>

                    <a href="{{ route('customer.dashboard') }}"
                       class="btn btn-sm rounded-pill {{ empty($selectedBrand) ? 'btn-primary' : 'btn-outline-primary' }} px-3">
                        All
                    </a>

                    @foreach($brandList as $brand)
                        <a href="{{ route('customer.dashboard', ['brand' => $brand]) }}"
                           class="btn btn-sm rounded-pill {{ $selectedBrand === $brand ? 'btn-primary' : 'btn-outline-primary' }} px-3">
                            {{ $brand }}
                        </a>
                    @endforeach

                    @if(!empty($selectedBrand))
                        <a href="{{ route('customer.dashboard') }}"
                           class="btn btn-sm rounded-pill btn-outline-secondary px-3">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-4">

            @forelse($cars as $car)
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        @if($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make ?? $car->brand }} {{ $car->model }}" class="card-img-top" style="height: 200px; width: 100%; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center card-img-top" style="height: 200px;">
                                <i class="bi bi-car-front fs-1 text-muted"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold card-title">{{ $car->year }} {{ $car->make ?? $car->brand }} {{ $car->model }}</h5>
                            <p class="text-muted mb-2">{{ ucfirst($car->category ?? 'N/A') }}</p>
                            @if($car->description)
                                <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($car->description, 120) }}</p>
                            @endif
                            
                            <div class="mb-3">
                                @if($car->status === 'available')
                                    @if($car->hasAvailableStock())
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                @elseif($car->status === 'maintenance')
                                    <span class="badge bg-warning text-dark">Maintenance</span>
                                @elseif($car->status === 'unavailable')
                                    <span class="badge bg-secondary">Unavailable</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($car->status) }}</span>
                                @endif
                                <span class="badge bg-info text-dark">Stock: {{ $car->available_stock }} / {{ $car->stock }}</span>
                            </div>

                            <p class="fs-5 fw-semibold text-primary mb-3">₱{{ number_format($car->daily_rate, 2) }}<span class="fs-6 text-muted">/day</span></p>

                            @if($car->hasAvailableStock())
                                <a href="{{ route('customer.bookings.create', $car->id) }}" class="btn btn-success mt-auto">
                                    <i class="bi bi-calendar-plus me-1"></i> Book Now
                                </a>
                            @else
                                <button class="btn btn-secondary mt-auto" disabled>
                                    Out of Stock
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-car-front fs-1 mb-3 d-block"></i>
                    <p>No cars available at the moment.</p>
                </div>
            @endforelse
        </div>

        @if(false)
        <div class="row g-4">
            @forelse($cars as $car)
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        @if($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make ?? $car->brand }} {{ $car->model }}" class="card-img-top" style="height: 200px; width: 100%; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center card-img-top" style="height: 200px;">
                                <i class="bi bi-car-front fs-1 text-muted"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold card-title">{{ $car->year }} {{ $car->make ?? $car->brand }} {{ $car->model }}</h5>
                            <p class="text-muted mb-2">{{ ucfirst($car->category ?? 'N/A') }}</p>
                            
                            <div class="mb-3">
                                @if($car->status === 'available')
                                    @if($car->hasAvailableStock())
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                @elseif($car->status === 'maintenance')
                                    <span class="badge bg-warning text-dark">Maintenance</span>
                                @elseif($car->status === 'unavailable')
                                    <span class="badge bg-secondary">Unavailable</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($car->status) }}</span>
                                @endif
                                <span class="badge bg-info text-dark">Stock: {{ $car->available_stock }} / {{ $car->stock }}</span>
                            </div>

                            <p class="fs-5 fw-semibold text-primary mb-3">₱{{ number_format($car->daily_rate, 2) }}<span class="fs-6 text-muted">/day</span></p>

                            @if($car->hasAvailableStock())
                                <a href="{{ route('customer.bookings.create', $car->id) }}" class="btn btn-success mt-auto">
                                    <i class="bi bi-calendar-plus me-1"></i> Book Now
                                </a>
                            @else
                                <button class="btn btn-secondary mt-auto" disabled>
                                    Out of Stock
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-car-front fs-1 mb-3 d-block"></i>
                    <p>No cars available at the moment.</p>
                </div>
            @endforelse
        </div>
        @endif
    </div>

</div>
@endsection
