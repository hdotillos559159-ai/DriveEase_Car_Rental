@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 fw-bold">Available Cars</h1>

    <div class="row g-4">
        @forelse($cars as $car)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <div class="p-3">
                        @if($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}"
                                 alt="{{ $car->name }}"
                                 class="img-fluid rounded-4"
                                 style="height: 220px; width: 100%; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center"
                                 style="height: 220px;">
                                <i class="fas fa-car fa-3x text-secondary"></i>
                            </div>
                        @endif
                    </div>

                    <div class="card-body">
                        <h3 class="fw-bold mb-2">
{{ $car->brand ?? $car->make ?? '' }}
                        </h3>

                        <p class="text-muted mb-2">{{ ucfirst($car->category ?? 'N/A') }}</p>

                        <h4 class="fw-bold mb-3">₱{{ number_format($car->daily_rate, 2) }}/day</h4>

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

                        @if($car->hasAvailableStock())
                            <a href="{{ route('customer.bookings.create', $car->id) }}" class="btn btn-outline-primary w-100 rounded-3">
                                Book This Car
                            </a>
                        @else
                            <button class="btn btn-secondary w-100 rounded-3" disabled>
                                Out of Stock
                            </button>
                        @endif
                    </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No cars available.</div>
        @endforelse
    </div>
@endsection
