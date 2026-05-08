@extends('layouts.app')
@section('title', 'Book a Car')
@section('page-title', 'Book a Car')
@section('content')

<div class="container-fluid">

@if($cars->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        No available cars right now.
    </div>
@else
    <div class="row g-3">
        @foreach($cars as $car)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 rounded-4">
                    @if($car->image)
                        <img
                            src="{{ asset('storage/' . $car->image) }}"
                            class="card-img-top"
                            style="height: 180px; object-fit: cover;"
                            alt="{{ $car->full_name }}"
                        >
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height: 180px;">
                            <i class="bi bi-car-front text-muted" style="font-size: 3rem;"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1">{{ $car->full_name }}</h6>
                        <p class="text-muted small mb-2">{{ $car->plate_number }} · {{ ucfirst($car->category) }}</p>

                        <div class="d-flex gap-2 flex-wrap mb-3">
                            <span class="badge bg-light text-dark">
                                <i class="bi bi-people me-1"></i>{{ $car->seats }} seats
                            </span>
                            <span class="badge bg-light text-dark">{{ ucfirst($car->transmission) }}</span>
                            <span class="badge bg-light text-dark">{{ ucfirst($car->fuel_type) }}</span>
                        </div>

                        <div class="mt-auto">
                            <p class="fw-bold text-success mb-2">
                                ₱{{ number_format($car->daily_rate, 2) }}
                                <small class="text-muted fw-normal">/day</small>
                            </p>

                            <button
                                class="btn btn-accent btn-sm w-100"
                                onclick='openBookingModal(@json($car->id), @json($car->full_name), @json($car->daily_rate))'
                            >
                                <i class="bi bi-calendar-plus me-1"></i>Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

</div>

<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Book a Car</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('customer.bookings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="car_id" id="modalCarId">

                <div class="modal-body">
                    <div class="alert alert-info py-2">
                        Booking: <strong id="modalCarName"></strong><br>
                        Rate: <strong id="modalCarRate"></strong>/day
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Pickup Date</label>
                        <input
                            type="date"
                            name="pickup_date"
                            class="form-control"
                            id="modalPickup"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Return Date</label>
                        <input type="date" name="return_date" class="form-control" id="modalReturn" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Pickup Location</label>
                        <input type="text" name="pickup_location" class="form-control" placeholder="e.g. Main Branch, Davao City" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Return Location</label>
                        <input type="text" name="return_location" class="form-control" placeholder="e.g. Main Branch, Davao City" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Notes (optional)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="p-2 rounded bg-light" id="modalCostPreview" style="display:none;">
                        Estimated Total: <strong id="modalEstTotal" class="text-success"></strong>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Submit Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentRate = 0;

function openBookingModal(id, name, rate) {
    currentRate = parseFloat(rate) || 0;
    document.getElementById('modalCarId').value = id;
    document.getElementById('modalCarName').textContent = name;
    document.getElementById('modalCarRate').textContent =
        '₱' + currentRate.toLocaleString('en', { minimumFractionDigits: 2 });

    const modalEl = document.getElementById('bookingModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

function calcEstimate() {
    const p = document.getElementById('modalPickup').value;
    const r = document.getElementById('modalReturn').value;

    if (!p || !r) return;

    const days = Math.max(1, Math.ceil((new Date(r) - new Date(p)) / 86400000));
    const total = days * currentRate;

    document.getElementById('modalCostPreview').style.display = 'block';
    document.getElementById('modalEstTotal').textContent =
        '₱' + total.toLocaleString('en', { minimumFractionDigits: 2 }) + ' (' + days + ' days)';
}

document.getElementById('modalPickup')?.addEventListener('change', calcEstimate);
document.getElementById('modalReturn')?.addEventListener('change', calcEstimate);
</script>
@endpush