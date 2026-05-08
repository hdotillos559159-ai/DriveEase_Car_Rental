@extends('layouts.app')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')
<div class="container-fluid">
    <div class="card p-4">
        <h4 class="fw-bold mb-4">{{ $payment->payment_number }}</h4>

        <div class="row g-3">
            <div class="col-md-6"><strong>Customer:</strong> {{ $payment->customer->user->name ?? '-' }}</div>
            <div class="col-md-6"><strong>Rental #:</strong> {{ $payment->rental->rental_number ?? '-' }}</div>
            <div class="col-md-6"><strong>Amount:</strong> ₱{{ number_format($payment->amount, 2) }}</div>
            <div class="col-md-6"><strong>Method:</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</div>
            <div class="col-md-6"><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</div>
            <div class="col-md-6"><strong>Status:</strong> {{ ucfirst($payment->status) }}</div>
            <div class="col-md-6"><strong>Paid At:</strong> {{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : '-' }}</div>
            <div class="col-md-6"><strong>Reference:</strong> {{ $payment->transaction_reference ?: '-' }}</div>
            <div class="col-12"><strong>Notes:</strong> {{ $payment->notes ?: '-' }}</div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
</div>
@endsection