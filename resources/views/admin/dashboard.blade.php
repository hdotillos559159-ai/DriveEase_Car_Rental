
{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('content')

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1 small fw-medium">TOTAL CARS</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_cars'] }}</h3>
                    <small class="text-success">{{ $stats['available_cars'] }} available</small>
                </div>
                <div class="icon" style="background:#dbeafe; color:#1e40af;"><i class="bi bi-car-front"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1 small fw-medium">ACTIVE RENTALS</p>
                    <h3 class="fw-bold mb-0">{{ $stats['active_rentals'] }}</h3>
                    @if($stats['overdue_rentals'] > 0)
                        <small class="text-danger">{{ $stats['overdue_rentals'] }} overdue</small>
                    @else
                        <small class="text-muted">all on time</small>
                    @endif
                </div>
                <div class="icon" style="background:#d1fae5; color:#065f46;"><i class="bi bi-key"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1 small fw-medium">TOTAL CUSTOMERS</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_customers'] }}</h3>
                    <small class="text-muted">{{ $stats['pending_bookings'] }} pending bookings</small>
                </div>
                <div class="icon" style="background:#fce7f3; color:#9d174d;"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1 small fw-medium">MONTHLY REVENUE</p>
                    <h3 class="fw-bold mb-0">₱{{ number_format($stats['monthly_revenue'], 2) }}</h3>
                    <small class="text-muted">This month</small>
                </div>
                <div class="icon" style="background:#fef3c7; color:#92400e;"><i class="bi bi-cash-coin"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-transparent border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">Recent Rentals</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr>
                        <th class="ps-3">Rental #</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr></thead>
                    <tbody>
@foreach(($recent_rentals ?? collect()) as $rental)
                        <tr>

                            <td class="ps-3 fw-medium">{{ $rental->rental_number }}</td>
                            <td>{{ $rental->customer->user->name }}</td>
                            <td>{{ $rental->car->full_name }}</td>
                            <td>₱{{ number_format($rental->total_amount, 2) }}</td>
                            <td><span class="badge bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'completed' ? 'primary' : 'secondary') }} px-3 py-2 rounded-pill">{{ ucfirst($rental->status) }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-transparent border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">Recent Payments</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr>
                        <th class="ps-3">Customer</th>
                        <th>Amount</th>
                        <th>Method</th>
                    </tr></thead>
                    <tbody>
                    @foreach($recent_payments as $payment)
                        <tr>
                            <td class="ps-3">{{ $payment->customer->user->name }}</td>
                            <td class="fw-medium text-success">₱{{ number_format($payment->amount, 2) }}</td>
                            <td><span class="badge bg-light text-dark">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

