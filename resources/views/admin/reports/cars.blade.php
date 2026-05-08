@extends('layouts.app')

@section('title', 'Car Report')
@section('page-title', 'Car Report')

@section('content')
<div class="container-fluid">
    <div class="mb-3">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Reports
        </a>
    </div>

    <div class="card p-4 report-panel">
        <h4 class="fw-bold mb-3">Most Rented Cars</h4>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Car</th>
                        <th>Plate</th>
                        <th>Category</th>
                        <th>Rentals</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cars as $car)
                        <tr>
{{ $car->brand ?? '-' }} {{ $car->model ?? '' }}
                            <td>{{ $car->plate_number ?? '-' }}</td>
                            <td>{{ ucfirst($car->category ?? 'N/A') }}</td>
                            <td>{{ $car->rentals_count }}</td>
                            <td>₱{{ number_format($car->rentals_sum_total_amount ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No cars found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $cars->links() }}
        </div>
    </div>
</div>
@endsection
