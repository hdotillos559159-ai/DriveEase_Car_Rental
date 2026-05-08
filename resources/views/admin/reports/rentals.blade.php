{{-- resources/views/admin/reports/rentals.blade.php --}}
@extends('layouts.app')

@section('title', 'Rentals Report')
@section('page-title', 'Rentals Report')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Rentals</h4>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.rentals') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">From</label>
                    <input type="date" name="from" class="form-control" value="{{ $from?->toDateString() }}" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">To</label>
                    <input type="date" name="to" class="form-control" value="{{ $to?->toDateString() }}" />
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="stat-card h-100">
                <p class="text-muted mb-1 small fw-medium">TOTAL RENTALS</p>
                <h3 class="fw-bold mb-0">{{ $totalRentals ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card h-100">
                <p class="text-muted mb-1 small fw-medium">ACTIVE</p>
                <h3 class="fw-bold mb-0">{{ $activeRentals ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card h-100">
                <p class="text-muted mb-1 small fw-medium">COMPLETED</p>
                <h3 class="fw-bold mb-0">{{ $completedRentals ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card h-100">
                <p class="text-muted mb-1 small fw-medium">OVERDUE</p>
                <h3 class="fw-bold mb-0">{{ $overdueRentals ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Rental #</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($rentals ?? collect()) as $rental)
                        <tr>
                            <td class="fw-medium">{{ $rental->rental_number ?? '' }}</td>
                            <td>{{ $rental->customer?->user?->name ?? '-' }}</td>
                            <td>{{ $rental->car?->full_name ?? '-' }}</td>
                            <td>{{ optional($rental->start_date)->format('Y-m-d') }}</td>
                            <td>{{ optional($rental->end_date)->format('Y-m-d') }}</td>
                            <td>₱{{ number_format($rental->total_amount ?? 0, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'completed' ? 'primary' : 'secondary') }} px-3 py-2 rounded-pill">
                                    {{ ucfirst($rental->status ?? '') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No rentals found for the selected range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ ($rentals ?? collect())->links() }}
    </div>
</div>
@endsection

