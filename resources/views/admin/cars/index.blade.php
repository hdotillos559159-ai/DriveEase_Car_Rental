@extends('layouts.app')
@section('title', 'Car Management')
@section('page-title', 'Car Management')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form action="" method="GET" class="d-flex gap-2 flex-wrap">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search cars..."
            value="{{ request('search') }}"
            style="width:220px;"
        >

        <select name="status" class="form-select" style="width:160px;">
            <option value="">All Status</option>
            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Rented</option>
            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
        </select>

        <select name="category" class="form-select" style="width:150px;">
            <option value="">All Category</option>
            @foreach(['economy','sedan','suv','luxury','van','truck'] as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                    {{ ucfirst($cat) }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
        </button>
    </form>

    <a href="{{ route('admin.cars.create') }}" class="btn btn-accent">
        <i class="bi bi-plus-lg me-1"></i>Add Car
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Car</th>
                    <th>Plate No.</th>
                    <th>Category</th>
                    <th>Daily Rate</th>
                    <th>Stock</th>
                    <th>Available</th>
                    <th>Status</th>
                    <th>Mileage</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cars as $car)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                @if($car->image)
                                    <img
                                        src="{{ asset('storage/' . $car->image) }}"
                                        class="rounded"
                                        style="width:45px;height:35px;object-fit:cover;"
                                        alt="{{ $car->full_name }}"
                                    >
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:45px;height:35px;">
                                        <i class="bi bi-car-front text-muted"></i>
                                    </div>
                                @endif

                                <div>
                                    <div class="fw-medium">{{ $car->full_name }}</div>
                                    <small class="text-muted">{{ $car->color }} · {{ ucfirst($car->transmission) }}</small>
                                </div>
                            </div>
                        </td>

                        <td class="fw-medium">{{ $car->plate_number ?? '—' }}</td>
                        <td>
                            <span class="badge bg-light text-dark">{{ ucfirst($car->category) }}</span>
                        </td>
                        <td class="fw-medium">₱{{ number_format($car->daily_rate, 2) }}</td>
                        <td class="fw-medium">{{ $car->stock }}</td>
                        <td class="fw-medium">{{ $car->available_stock }}</td>
                        <td>
                            @if($car->available_stock > 0)
                                <span class="badge bg-success px-3 py-2 fs-6 fw-bold shadow-sm" style="opacity:1 !important; visibility:visible !important; min-width: 80px; text-align:center;">
                                    Available
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2 fs-6 fw-bold shadow-sm" style="opacity:1 !important; visibility:visible !important; min-width: 80px; text-align:center;">
                                    Out of Stock
                                </span>
                            @endif
                        </td>
                        <td>{{ number_format($car->mileage) }} km</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('admin.cars.destroy', $car) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return handleCarDelete(event)"
                                data-car-id="{{ $car->id }}"
                                data-car-name="{{ $car->full_name }}"
                            >
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No cars found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($cars->hasPages())
        <div class="card-footer bg-transparent">
            {{ $cars->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection

