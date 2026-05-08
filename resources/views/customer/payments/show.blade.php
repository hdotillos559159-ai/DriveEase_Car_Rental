@extends('layouts.app')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')
<div class="container-fluid">
    <div class="card p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">{{ $payment->payment_number }}</h2>
                <p class="text-muted mb-0">Payment for your rental.</p>
            </div>
            <a href="{{ route('customer.payments.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Payments
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <strong>Status:</strong>
                @if($payment->status === 'completed')
                    <span class="badge bg-success px-3 py-2">Paid</span>
                @elseif($payment->status === 'claimed_paid')
                    <span class="badge bg-info text-dark px-3 py-2">Submitted - Waiting Staff Verification</span>
                @elseif($payment->status === 'pending')
                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                @else
                    <span class="badge bg-secondary px-3 py-2">{{ ucfirst($payment->status) }}</span>
                @endif
            </div>
            <div class="col-md-6">
                <strong>Amount:</strong> <span class="h4 fw-bold text-success">₱{{ number_format($payment->amount, 2) }}</span>
            </div>
            <div class="col-md-6">
                <strong>Rental:</strong> {{ $payment->rental->rental_number }}
            </div>
            <div class="col-md-6">
                <strong>Car:</strong> {{ $payment->rental->car->brand ?? $payment->rental->car->make }} {{ $payment->rental->car->model }}
            </div>
            <div class="col-md-6">
                <strong>Method:</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
            </div>
            <div class="col-md-6">
                <strong>Paid At:</strong> {{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : '-' }}
            </div>
        </div>

        @if($payment->status === 'completed')
            <div class="alert alert-success rounded-3">
                <h6>Payment Successful</h6>
                <p class="mb-0">
                    Your {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }} payment has been confirmed by staff.
                    @if($payment->rental && $payment->rental->booking && $payment->rental->booking->status === 'confirmed')
                        Your booking is now confirmed.
                    @endif
                </p>
            </div>
        @elseif($payment->status === 'pending')
            <div class="alert alert-warning rounded-3">
                <h6>Payment Pending</h6>
                @if($payment->payment_method === 'cash')
                    <p class="mb-0">Please pay cash to the staff. Once staff receives and confirms your payment, this will show as successful.</p>
                @else
                    <p class="mb-0">Your payment is pending confirmation by staff.</p>
                @endif
            </div>
        @elseif($payment->status === 'claimed_paid')
            <div class="alert alert-info rounded-3">
                <h6>Payment Submitted</h6>
                <p class="mb-0">Your payment reference was submitted successfully. Staff has been notified and will confirm your booking after verification.</p>
            </div>
        @endif

@if($payment->status !== 'completed' && $payment->payment_method !== 'cash' && !$payment->transaction_reference)
            <div class="row g-3">
                @if($payment->payment_method === 'gcash')
                    <div class="col-md-8">
                        <label class="form-label">GCash Reference Number</label>
                        <input type="text" class="form-control" id="gcashRef" placeholder="Enter GCash transaction reference">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-success w-100" onclick="submitGcashRef()">
                            Submit Reference
                        </button>
                    </div>
                @elseif($payment->payment_method === 'bank_transfer')
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h6>Bank Transfer Instructions</h6>
                            <p class="mb-2"><strong>Account:</strong> DriveEase Rentals Ltd - BDO Account #1234-5678-9012</p>
                            <p class="mb-2"><strong>Reference:</strong> {{ $payment->payment_number }}</p>
                            <p class="mb-0"><strong>Email screenshot + reference:</strong> payments@driveease.com</p>
                        </div>
                        <label class="form-label">Reference Number (optional)</label>
                        <input type="text" class="form-control" id="bankRef" placeholder="Enter bank transfer reference">
                        <div class="mt-3">
                            <button class="btn btn-primary" onclick="submitBankRef()">
                                I Have Transferred - Notify Staff
                            </button>
                        </div>
                    </div>
                @elseif($payment->payment_method === 'debit_card')

                    <div class="col-12">
                        <div class="alert alert-info">
                            <h6>Debit Card Payment - Notify Staff</h6>

                            <p class="mb-3">Fill in your debit card details so staff can verify during pickup.</p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Name on Card</label>
                                    <input type="text" class="form-control" id="debitCardName" placeholder="e.g., Juan Dela Cruz" autocomplete="off">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Debit Card Number (16 digits)</label>
                                    <input type="text" class="form-control" id="debitCardNumber" placeholder="1234 5678 9012 3456" maxlength="19" inputmode="numeric" autocomplete="off">
                                    <div class="form-text">You can type numbers only (spaces will be ignored).</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Expiration Date (MM/YY)</label>
                                    <input type="text" class="form-control" id="debitCardExpiration" placeholder="08/26" autocomplete="off" maxlength="5">
                                </div>
                            </div>

                            <button class="btn btn-success mt-3 mb-3 px-4" onclick="notifyDebitCardPaid()">
                                <i class="bi bi-credit-card-check me-2"></i>Submit
                            </button>

                            <div class="text-muted small">
                                <p>Staff will verify during pickup and confirm.</p>
                            </div>
                        </div>
                    </div>

                @endif
            </div>
        @elseif($payment->payment_method === 'cash' && $payment->status !== 'completed')
            <div class="alert alert-info rounded-3">
                <h6>Cash Payment</h6>
                <p class="mb-0">Bring exact amount ₱{{ number_format($payment->amount, 2) }} to the office. When you are ready, submit a cash payment notification so staff can confirm your booking after receiving your cash.</p>

            <div class="mt-3">
                    <button class="btn btn-success" type="button" id="cashSubmitBtn" onclick="notifyStaffCash()">
                        <i class="bi bi-cash-coin me-2"></i>Submit Cash Payment Notification
                    </button>
                </div>

        <script>
            // Prevent double-click / non-responsive behavior
            (function(){
                var btn = document.getElementById('cashSubmitBtn');
                if(!btn) return;
                btn.addEventListener('click', function(){
                    if(btn.dataset.submitted === '1') return;
                    btn.dataset.submitted = '1';
                    btn.disabled = true;
                }, { once: true });
            })();

            function notifyStaffCash() {
                var btn = document.getElementById('cashSubmitBtn');
                if(btn && btn.dataset.submitted === '1') return;

                // Fail-safe CSRF + Swal guards (prevents click handler from crashing)
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

                var swal = (typeof Swal !== 'undefined') ? Swal : null;
                var showSwal = function(payload){
                    if(swal){
                        return swal.fire(payload);
                    }
                    // basic fallback if SweetAlert didn't load
                    var title = payload && payload.title ? payload.title : 'Notification';
                    var text = payload && payload.text ? payload.text : '';
                    alert(title + (text ? ('\n' + text) : ''));
                    return Promise.resolve({});
                };
                var showSwalSimple = function(title, text, icon){
                    if(swal){
                        return swal.fire(title, text, icon);
                    }
                    alert(title + (text ? ('\n' + text) : ''));
                    return Promise.resolve({});
                };

                // Disable immediately to prevent double clicks
                if(btn){ btn.disabled = true; btn.dataset.submitted = '1'; }

                fetch('{{ route('customer.payments.pay', $payment) }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
                    },
                    body: JSON.stringify({ transaction_reference: 'Cash payment claimed by customer' })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showSwal({
                            icon: 'success',
                            title: 'Cash Submitted',
                            text: data.message || 'Staff notified. Please wait for confirmation.',
                            timer: 4000
                        }).then(() => location.reload());
                    } else {
                        showSwalSimple('Submission Failed', data.message || 'Please try again.', 'error');
                        if(btn){ btn.disabled = false; btn.dataset.submitted='0'; }
                    }
                })
                .catch(() => {
                    showSwalSimple('Submission Failed', 'Network error. Please try again.', 'error');
                    if(btn){ btn.disabled = false; btn.dataset.submitted='0'; }
                });
            }
        </script>
            </div>
        @endif

        @if($payment->transaction_reference)
            <div class="alert alert-success">
                <strong>Your Reference:</strong> {{ $payment->transaction_reference }}
                @if($payment->status !== 'completed')
                    <br><small>Waiting for staff verification...</small>
                @endif
            </div>
        @endif


        <script>
            function submitGcashRef() {
                const ref = document.getElementById('gcashRef').value.trim();
                if (!ref) {
                    Swal.fire('Missing Information', 'Please enter your GCash transaction reference number.', 'error');
                    return;
                }
                
                fetch('{{ route('customer.payments.pay', $payment) }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ transaction_reference: ref })
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Submission Successful',
                        text: data.message || 'Your GCash reference has been submitted. Staff has been notified.',
                        timer: 4000
                    }).then(() => location.reload());
                    } else {
                        Swal.fire('Submission Failed', data.message || 'We could not process your request. Please try again.', 'error');
                    }
                });
            }

            function submitBankRef() {
                const ref = document.getElementById('bankRef').value.trim();
                Swal.fire({
                    title: 'Confirm Notification',
                    html: 'We will notify staff to verify your bank transfer. Please email the payment screenshot to <strong>payments@driveease.com</strong>.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Notify Staff',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('{{ route('customer.payments.pay', $payment) }}', {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ transaction_reference: ref || 'Customer notified' })
                        }).then(response => response.json())
                        .then(data => {
                            if (data.success) {
                        Swal.fire('Notification Sent', 'Staff has been notified. Please check your payment status soon.', 'success').then(() => location.reload());
                            }
                        });
                    }
                });
            }

            function notifyDebitCardPaid() {
                const cardName = (document.getElementById('debitCardName')?.value || '').trim();
                const cardNumberRaw = (document.getElementById('debitCardNumber')?.value || '').trim();
                const cardExpiration = (document.getElementById('debitCardExpiration')?.value || '').trim();

                // Normalize: remove spaces
                const cardNumber = cardNumberRaw.replace(/\s+/g, '');

                if (!cardName) {
                    Swal.fire('Missing Information', 'Please enter the name on card.', 'error');
                    return;
                }
                if (!cardNumber || !/^\d{16}$/.test(cardNumber)) {
                    Swal.fire('Invalid Card Number', 'Debit card number must be exactly 16 digits.', 'error');
                    return;
                }
                if (!cardExpiration || !/^(0[1-9]|1[0-2])\/\d{2}$/.test(cardExpiration)) {
                    Swal.fire('Invalid Expiration Date', 'Use format MM/YY (e.g., 08/26).', 'error');
                    return;
                }

                Swal.fire({
                    title: 'Confirm Payment',
                    text: 'Submit debit card details to notify staff for verification?',
                    icon: 'question',

                    showCancelButton: true,
                    confirmButtonText: 'Yes, Submit',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    fetch('{{ route('customer.payments.pay', $payment) }}', {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            transaction_reference: null,
                            card_name: cardName,
                            card_number: cardNumber,
                            card_expiration: cardExpiration
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Payment Submitted!',
                                text: data.message || 'Debit card payment submitted. Staff will verify during pickup.',
                                timer: 4000
                            }).then(() => location.reload());
                        } else {
                            Swal.fire('Request Failed', data.message || 'We could not submit your request. Please try again.', 'error');
                        }
                    });
                });
            }

        </script>

    </div>
</div>
@endsection

