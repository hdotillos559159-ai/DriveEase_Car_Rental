@extends('layouts.app')

@section('title', 'Edit Staff Profile')
@section('page-title', 'Edit Staff Profile')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="fw-bold mb-0">Edit Profile</h3>
                        <p class="text-muted mb-0">Update your personal and staff details.</p>
                    </div>
                    <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('staff.profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Employee ID</label>
                            <input type="text" name="employee_id" value="{{ old('employee_id', $staff->employee_id ?? '') }}" class="form-control" placeholder="EMP0001">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $staff->phone ?? '') }}" class="form-control" placeholder="Optional">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Department</label>
                            <input type="text" name="department" value="{{ old('department', $staff->department ?? '') }}" class="form-control" placeholder="Operations">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Hire Date</label>
                            <input type="date" name="hire_date" value="{{ old('hire_date', is_object($staff->hire_date) && method_exists($staff->hire_date, 'toDateString') ? $staff->hire_date->toDateString() : (isset($staff->hire_date) ? $staff->hire_date : '')) }}" class="form-control">

                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-save me-1"></i> Save Changes
                        </button>
                        <a href="{{ route('staff.profile.edit') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

