@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="container-fluid">
    <div class="row g-4 h-100 align-items-stretch">
        <div class="col-md-3">
            <div class="card p-4 report-panel h-100 d-flex flex-column">
                <h4 class="fw-bold mb-3 flex-grow-1">Revenue Report</h4>
                <p class="text-muted mb-4 flex-grow-1">View all completed payments and revenue summary.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.reports.revenue') }}" class="btn btn-primary w-100">Open Revenue</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 report-panel h-100 d-flex flex-column">
                <h4 class="fw-bold mb-3 flex-grow-1">Rental Report</h4>
                <p class="text-muted mb-4 flex-grow-1">View all rentals, statuses, and rental activity.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.reports.rentals') }}" class="btn btn-primary w-100">Open Rentals</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 report-panel h-100 d-flex flex-column">
                <h4 class="fw-bold mb-3 flex-grow-1">Car Report</h4>
                <p class="text-muted mb-4 flex-grow-1">View most rented cars and total income per vehicle.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.reports.cars') }}" class="btn btn-primary w-100">Open Cars</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 report-panel h-100 d-flex flex-column">
                <h4 class="fw-bold mb-3 flex-grow-1">Customer Report</h4>
                <p class="text-muted mb-4 flex-grow-1">View customer rental activity and total paid amounts.</p>
                <div class="mt-auto">
                    <a href="{{ route('admin.reports.customers') }}" class="btn btn-primary w-100">Open Customers</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

