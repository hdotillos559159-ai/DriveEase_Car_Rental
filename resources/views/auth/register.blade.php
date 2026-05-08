{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')
@section('title', 'Register - CarRent Pro')
@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5"
    style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
    <div class="card p-4 shadow-lg" style="width: 100%; max-width: 600px; border-radius: 16px;">
        <div class="text-center mb-4">
            <div style="font-size: 2.5rem; color: #e94560;"><i class="bi bi-car-front-fill"></i></div>
            <h4 class="fw-bold">Create Account</h4>
            <p class="text-muted">Register to start renting</p>
        </div>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Driver's License No.</label>
                    <input type="text" name="license_number" class="form-control" value="{{ old('license_number') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">License Expiry</label>
                    <input type="date" name="license_expiry" class="form-control" value="{{ old('license_expiry') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">ID Proof Type</label>
                    <select name="id_proof_type" class="form-select" required>
                        <option value="">Select type...</option>
                        <option value="passport">Passport</option>
                        <option value="national_id">National ID</option>
                        <option value="drivers_license">Driver's License</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">ID Proof Number</label>
                    <input type="text" name="id_proof_number" class="form-control" value="{{ old('id_proof_number') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Address</label>
                    <textarea name="address" class="form-control" rows="2" required>{{ old('address') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-accent w-100 py-2 mt-4 fw-medium">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>
        </form>
        <p class="text-center text-muted mt-3 mb-0">
            Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Sign in</a>
        </p>
    </div>
</div>
@endsection