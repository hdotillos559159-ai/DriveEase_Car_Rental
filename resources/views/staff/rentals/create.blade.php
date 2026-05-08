@extends('layouts.app')

@section('title', 'Create Rental')
@section('page-title', 'Create New Rental')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 px-4 py-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div>
                            <h4 class="fw-bold mb-1">New Rental</h4>
                            <p class="text-muted mb-0">Fill out the rental details and process the initial payment.</p>
                        </div>
                        <a href="{{ route('staff.rentals.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Back to Rentals
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('staff.rentals.store') }}" method="POST" id="rentalForm">
                        @csrf

                        @if($booking)
                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                            <div class="alert alert-info border-0 rounded-4 d-flex align-items-center mb-4">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <div>
                                    Creating rental from booking
                                    <strong>{{ $booking->booking_number }}</strong>
                                </div>
                            </div>
                        @endif

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
                                <select name="customer_id" class="form-select rounded-3" required>
                                    <option value="">Select customer...</option>
                                    @foreach($customers as $customer)
                                        <option
                                            value="{{ $customer->id }}"
                                            {{ ($booking && $booking->customer_id == $customer->id) || old('customer_id') == $customer->id ? 'selected' : '' }}
                                        >
                                            {{ $customer->user->name }} ({{ $customer->license_number }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Car <span class="text-danger">*</span></label>
                                <select name="car_id" class="form-select rounded-3" required id="carSelect">
                                    <option value="">Select car...</option>
                                    @foreach($available_cars as $car)
                                        <option
                                            value="{{ $car->id }}"
                                            data-rate="{{ $car->daily_rate }}"
                                            {{ ($booking && $booking->car_id == $car->id) || old('car_id') == $car->id ? 'selected' : '' }}
                                        >
                                            {{ $car->full_name }} - ₱{{ number_format($car->daily_rate, 2) }}/day ({{ $car->plate_number }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
                                <input
                                    type="datetime-local"
                                    name="start_date"
                                    class="form-control rounded-3"
                                    id="startDate"
                                    value="{{ $booking ? $booking->pickup_date->format('Y-m-d') . 'T08:00' : old('start_date') }}"
                                    required
                                >
                                @error('start_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">End Date <span class="text-danger">*</span></label>
                                <input
                                    type="datetime-local"
                                    name="end_date"
                                    class="form-control rounded-3"
                                    id="endDate"
                                    value="{{ $booking ? $booking->return_date->format('Y-m-d') . 'T08:00' : old('end_date') }}"
                                    required
                                >
                                @error('end_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Start Mileage (km) <span class="text-danger">*</span></label>
                                <input
                                    type="number"
                                    name="start_mileage"
                                    class="form-control rounded-3"
                                    value="{{ old('start_mileage') }}"
                                    required
                                >
                                @error('start_mileage')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-select rounded-3" required>
                                    <option value="">Select...</option>
@foreach(['cash','credit_card','debit_card','gcash','maya'] as $method)
                                        <option value="{{ $method }}" {{ old('payment_method') == $method ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $method)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_method')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Extra Charges (₱)</label>
                                <input
                                    type="number"
                                    name="extra_charges"
                                    class="form-control rounded-3"
                                    value="{{ old('extra_charges', 0) }}"
                                    step="0.01"
                                    id="extraCharges"
                                >
                                @error('extra_charges')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Discount (₱)</label>
                                <input
                                    type="number"
                                    name="discount"
                                    class="form-control rounded-3"
                                    value="{{ old('discount', 0) }}"
                                    step="0.01"
                                    id="discount"
                                >
                                @error('discount')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Remarks</label>
                                <textarea name="remarks" class="form-control rounded-3" rows="3" placeholder="Optional remarks...">{{ old('remarks') }}</textarea>
                                @error('remarks')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 p-4 rounded-4 border bg-light-subtle" id="costSummary">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-calculator fs-5 me-2 text-primary"></i>
                                <h6 class="fw-bold mb-0">Cost Summary</h6>
                            </div>

                            <div class="row g-2">
                                <div class="col-6 text-muted">Daily Rate:</div>
                                <div class="col-6 text-end fw-semibold" id="summaryRate">₱0.00</div>

                                <div class="col-6 text-muted">Total Days:</div>
                                <div class="col-6 text-end fw-semibold" id="summaryDays">0</div>

                                <div class="col-6 text-muted">Base Amount:</div>
                                <div class="col-6 text-end fw-semibold" id="summaryBase">₱0.00</div>

                                <div class="col-6 text-muted">Extra Charges:</div>
                                <div class="col-6 text-end fw-semibold" id="summaryExtra">₱0.00</div>

                                <div class="col-6 text-muted">Discount:</div>
                                <div class="col-6 text-end fw-semibold text-danger" id="summaryDiscount">-₱0.00</div>

                                <div class="col-12"><hr class="my-2"></div>

                                <div class="col-6 fw-bold">Total Amount:</div>
                                <div class="col-6 text-end fw-bold fs-4 text-success" id="summaryTotal">₱0.00</div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-accent px-4">
                                <i class="bi bi-check-lg me-1"></i> Create Rental & Process Payment
                            </button>

                            <a href="{{ route('staff.rentals.index') }}" class="btn btn-outline-secondary px-4">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calcCost() {
    const carSelect = document.getElementById('carSelect');
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    const extra = parseFloat(document.getElementById('extraCharges').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;

    if (!carSelect.value || !startDate || !endDate) {
        document.getElementById('summaryRate').textContent = '₱0.00';
        document.getElementById('summaryDays').textContent = '0';
        document.getElementById('summaryBase').textContent = '₱0.00';
        document.getElementById('summaryExtra').textContent = '₱' + extra.toLocaleString('en', { minimumFractionDigits: 2 });
        document.getElementById('summaryDiscount').textContent = '-₱' + discount.toLocaleString('en', { minimumFractionDigits: 2 });
        document.getElementById('summaryTotal').textContent = '₱0.00';
        return;
    }

    const selectedOpt = carSelect.options[carSelect.selectedIndex];
    const rate = parseFloat(selectedOpt.dataset.rate) || 0;
    const start = new Date(startDate);
    const end = new Date(endDate);

    const days = Math.max(1, Math.ceil((end - start) / (1000 * 60 * 60 * 24)));
    const base = days * rate;
    const total = Math.max(0, base + extra - discount);

    document.getElementById('summaryRate').textContent = '₱' + rate.toLocaleString('en', { minimumFractionDigits: 2 });
    document.getElementById('summaryDays').textContent = days;
    document.getElementById('summaryBase').textContent = '₱' + base.toLocaleString('en', { minimumFractionDigits: 2 });
    document.getElementById('summaryExtra').textContent = '₱' + extra.toLocaleString('en', { minimumFractionDigits: 2 });
    document.getElementById('summaryDiscount').textContent = '-₱' + discount.toLocaleString('en', { minimumFractionDigits: 2 });
    document.getElementById('summaryTotal').textContent = '₱' + total.toLocaleString('en', { minimumFractionDigits: 2 });
}

['carSelect', 'startDate', 'endDate', 'extraCharges', 'discount'].forEach(id => {
    document.getElementById(id)?.addEventListener('change', calcCost);
    document.getElementById(id)?.addEventListener('input', calcCost);
});

document.addEventListener('DOMContentLoaded', calcCost);
</script>
@endpush