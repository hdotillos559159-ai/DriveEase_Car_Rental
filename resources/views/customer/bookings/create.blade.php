@extends('layouts.app')

@section('title', 'Create Booking')
@section('page-title', 'Create Booking')

@section('content')
<div class="container-fluid">
    <div class="row g-4">

        {{-- LEFT: BOOKING FORM --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="mb-4">
                    <h2 class="fw-bold mb-1">Book Your Car</h2>
                    <p class="text-muted mb-0">Complete your rental details to submit your booking request.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger rounded-3">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div id="formError" class="alert alert-danger rounded-3 d-none">
                    Please complete all required fields correctly before submitting.
                </div>

                <form id="bookingForm" action="{{ route('customer.bookings.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="car_id" value="{{ $car->id }}">
                    <input type="hidden" id="daily_rate" value="{{ $car->daily_rate }}">

                    {{-- CUSTOMER DETAILS --}}
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Customer Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" class="form-control form-control-lg" value="{{ auth()->user()->name }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control form-control-lg" value="{{ auth()->user()->email }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="text" class="form-control form-control-lg" value="{{ auth()->user()->customer->phone ?? '' }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Driver's License</label>
                                <input type="text" class="form-control form-control-lg" value="{{ auth()->user()->customer->license_number ?? '' }}" readonly>
                            </div>
                        </div>
                    </div>

                    {{-- RENTAL DETAILS --}}
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Rental Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pickup Date</label>
                                <input
                                    type="date"
                                    name="pickup_date"
                                    id="pickup_date"
                                    class="form-control form-control-lg required-field"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ old('pickup_date') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Return Date</label>
                                <input
                                    type="date"
                                    name="return_date"
                                    id="return_date"
                                    class="form-control form-control-lg required-field"
                                    value="{{ old('return_date') }}"
                                    required
                                >
                            </div>
                        </div>
                    </div>

                    {{-- PAYMENT DETAILS --}}
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Payment Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Payment Method</label>
                                <select name="payment_method" id="payment_method" class="form-select form-select-lg required-field" required>
                                    <option value="">Select payment method</option>

                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="gcash" {{ old('payment_method') == 'gcash' ? 'selected' : '' }}>GCash</option>
                                    <option value="debit_card" {{ old('payment_method') == 'debit_card' ? 'selected' : '' }}>Debit Card</option>

                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Promo Code</label>
                                <input
                                    type="text"
                                    name="promo_code"
                                    id="promo_code"
                                    class="form-control form-control-lg"
                                    placeholder="Optional promo code"
                                    value="{{ old('promo_code') }}"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- NOTES --}}
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Additional Notes</h5>
                        <textarea
                            name="notes"
                            class="form-control"
                            rows="5"
                            placeholder="Add any special requests or notes (optional)"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>

                        <button type="button" id="openBookingModalBtn" class="btn btn-success px-4">
                            Submit Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- RIGHT: BOOKING SUMMARY --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 95px;">
                <h4 class="fw-bold mb-3">Booking Summary</h4>

                <div class="border rounded-4 p-3 mb-4 bg-light">
                    <div class="d-flex gap-3 align-items-center">
                        <div style="width: 110px; height: 80px; overflow: hidden; border-radius: 14px; flex-shrink: 0;">
                            @if($car->image)
                                <img
                                    src="{{ asset('storage/' . $car->image) }}"
                                    alt="{{ $car->make }} {{ $car->model }}"
                                    style="width:100%; height:100%; object-fit:cover;"
                                >
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-secondary text-white rounded-3">
                                    <i class="bi bi-car-front fs-3"></i>
                                </div>
                            @endif
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">{{ $car->year }} {{ $car->make }} {{ $car->model }}</h5>
                            <div class="text-muted small mb-1">{{ ucfirst($car->category ?? 'N/A') }}</div>
                            <div class="fw-semibold text-primary">₱{{ number_format($car->daily_rate, 2) }}/day</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Pickup Date</span>
                        <span class="fw-semibold" id="summaryPickupDate">—</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Return Date</span>
                        <span class="fw-semibold" id="summaryReturnDate">—</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Daily Rate</span>
                        <span class="fw-semibold">₱{{ number_format($car->daily_rate, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Estimated Days</span>
                        <span class="fw-semibold" id="estimatedDays">0 day(s)</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold" id="subtotalAmount">₱0.00</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Discount</span>
                        <span class="fw-semibold text-success" id="discountAmount">₱0.00</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Estimated Total</span>
                        <span class="fw-bold fs-5 text-primary" id="estimatedTotal">₱0.00</span>
                    </div>
                </div>

                <div class="alert alert-light border rounded-3 mt-3 mb-0">
                    <small class="text-muted">
                        This is an estimated rental total. Final charges may vary based on approval or additional fees.
                    </small>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- CONFIRMATION MODAL --}}
<div class="modal fade" id="confirmBookingModal" tabindex="-1" aria-labelledby="confirmBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="confirmBookingModalLabel">Submit Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <p class="text-muted mb-3">Please review your booking details before submitting.</p>

                <div class="border rounded-4 p-3 mb-3 bg-light">
                    <div class="d-flex gap-3 align-items-center">
                        <div style="width: 90px; height: 65px; overflow: hidden; border-radius: 10px; flex-shrink: 0;">
                            @if($car->image)
                                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make }} {{ $car->model }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-secondary text-white rounded-3">
                                    <i class="bi bi-car-front fs-4"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">{{ $car->year }} {{ $car->make }} {{ $car->model }}</h6>
                            <div class="text-muted small">{{ ucfirst($car->category ?? 'N/A') }} • ₱{{ number_format($car->daily_rate, 2) }}/day</div>
                        </div>
                    </div>
                </div>

                <div class="small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Pickup Date</span>
                        <span class="fw-semibold" id="modalPickupDate">—</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Return Date</span>
                        <span class="fw-semibold" id="modalReturnDate">—</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Duration</span>
                        <span class="fw-semibold" id="modalDuration">0 day(s)</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Payment Method</span>
                        <span class="fw-semibold text-capitalize" id="modalPaymentMethod">—</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold" id="modalSubtotal">₱0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Discount</span>
                        <span class="fw-semibold text-success" id="modalDiscount">₱0.00</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold fs-5 text-primary" id="modalTotal">₱0.00</span>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button"
                    id="modalConfirmBtn"
                    class="btn btn-primary"
                    onclick="if(this.dataset.submitted==='1') return; this.dataset.submitted='1'; this.disabled=true; var f=document.getElementById('bookingForm'); if(f){ f.submit(); }">
                    Yes, Submit Booking
                </button>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
(function() {
    'use strict';

    var openModalBtn = document.getElementById('openBookingModalBtn');
    var formError = document.getElementById('formError');
    var bookingForm = document.getElementById('bookingForm');
    var pickupDate = document.getElementById('pickup_date');
    var returnDate = document.getElementById('return_date');
    var dailyRateEl = document.getElementById('daily_rate');
    var promoCode = document.getElementById('promo_code');
    var paymentMethod = document.getElementById('payment_method');

    var estimatedDays = document.getElementById('estimatedDays');
    var estimatedTotal = document.getElementById('estimatedTotal');
    var discountAmount = document.getElementById('discountAmount');
    var subtotalAmount = document.getElementById('subtotalAmount');
    var summaryPickupDate = document.getElementById('summaryPickupDate');
    var summaryReturnDate = document.getElementById('summaryReturnDate');

    var modalPickupDate = document.getElementById('modalPickupDate');
    var modalReturnDate = document.getElementById('modalReturnDate');
    var modalDuration = document.getElementById('modalDuration');
    var modalPaymentMethod = document.getElementById('modalPaymentMethod');
    var modalSubtotal = document.getElementById('modalSubtotal');
    var modalDiscount = document.getElementById('modalDiscount');
    var modalTotal = document.getElementById('modalTotal');

    var requiredFields = document.querySelectorAll('.required-field');
    var dailyRate = dailyRateEl ? parseFloat(dailyRateEl.value || 0) : 0;

    // ---- Modal setup with fallback ----
    var modalEl = document.getElementById('confirmBookingModal');
    var bookingModal = null;
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal && modalEl) {
        try {
            bookingModal = new bootstrap.Modal(modalEl);
        } catch (e) {
            bookingModal = null;
        }
    }

    function showModal() {
        if (bookingModal && typeof bookingModal.show === 'function') {
            bookingModal.show();
        } else if (modalEl) {
            modalEl.classList.add('show');
            modalEl.style.display = 'block';
            document.body.classList.add('modal-open');
            var backdrop = document.querySelector('.modal-backdrop');
            if (!backdrop) {
                backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            }
        }
    }

    function getDiscount(total) {
        var code = (promoCode.value || '').trim().toUpperCase();
        if (code === 'SAVE10') {
            return total * 0.10;
        }
        if (code === 'LESS500') {
            return total >= 500 ? 500 : 0;
        }
        return 0;
    }

    function updateEstimate() {
        var days = 0;
        var total = 0;
        var discount = 0;
        var subtotal = 0;

        if (summaryPickupDate) {
            summaryPickupDate.textContent = pickupDate && pickupDate.value
                ? new Date(pickupDate.value).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
                : '—';
        }
        if (summaryReturnDate) {
            summaryReturnDate.textContent = returnDate && returnDate.value
                ? new Date(returnDate.value).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
                : '—';
        }

        if (pickupDate && pickupDate.value && returnDate && returnDate.value) {
            var start = new Date(pickupDate.value);
            var end = new Date(returnDate.value);
            var diffTime = end - start;
            var diffDays = diffTime / (1000 * 60 * 60 * 24);

            if (diffDays > 0) {
                days = Math.ceil(diffDays);
                subtotal = days * dailyRate;
                discount = getDiscount(subtotal);
                total = subtotal - discount;
            }
        }

        if (estimatedDays) estimatedDays.textContent = days + ' day(s)';
        if (subtotalAmount) subtotalAmount.textContent = '₱' + subtotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (discountAmount) discountAmount.textContent = '₱' + discount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (estimatedTotal) estimatedTotal.textContent = '₱' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        if (modalPickupDate) {
            modalPickupDate.textContent = pickupDate && pickupDate.value
                ? new Date(pickupDate.value).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
                : '—';
        }
        if (modalReturnDate) {
            modalReturnDate.textContent = returnDate && returnDate.value
                ? new Date(returnDate.value).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
                : '—';
        }
        if (modalDuration) modalDuration.textContent = days + ' day(s)';
        if (modalPaymentMethod) {
            modalPaymentMethod.textContent = paymentMethod && paymentMethod.value
                ? paymentMethod.options[paymentMethod.selectedIndex].text
                : '—';
        }
        if (modalSubtotal) modalSubtotal.textContent = '₱' + subtotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (modalDiscount) modalDiscount.textContent = '₱' + discount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (modalTotal) modalTotal.textContent = '₱' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function clearValidationState() {
        if (formError) formError.classList.add('d-none');
        requiredFields.forEach(function(field) {
            field.classList.remove('is-invalid');
        });
    }

    function validateBookingForm() {
        var isValid = true;
        clearValidationState();

        requiredFields.forEach(function(field) {
            if (!field.value || !field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            }
        });

        if (pickupDate && pickupDate.value && returnDate && returnDate.value) {
            var start = new Date(pickupDate.value);
            var end = new Date(returnDate.value);
            if (end <= start) {
                returnDate.classList.add('is-invalid');
                isValid = false;
            }
        }

        if (!isValid && formError) {
            formError.classList.remove('d-none');
        }

        return isValid;
    }

    // ---- Main button ----
    if (openModalBtn) {
        openModalBtn.addEventListener('click', function() {
            if (validateBookingForm()) {
                showModal();
            }
        });
    }

    // ---- Date/payment listeners ----
    if (pickupDate) {
        pickupDate.addEventListener('change', function() {
            if (pickupDate.value && returnDate) {
                returnDate.min = pickupDate.value;
            }
            updateEstimate();
        });
    }
    if (returnDate) {
        returnDate.addEventListener('change', updateEstimate);
    }
    if (promoCode) {
        promoCode.addEventListener('input', updateEstimate);
    }
    if (paymentMethod) {
        paymentMethod.addEventListener('change', updateEstimate);
    }

    requiredFields.forEach(function(field) {
        field.addEventListener('input', function() {
            if (field.value.trim()) {
                field.classList.remove('is-invalid');
            }
        });
        field.addEventListener('change', function() {
            if (field.value.trim()) {
                field.classList.remove('is-invalid');
            }
        });
    });

    updateEstimate();
})();
</script>
@endpush
