@extends('layouts.app')

@section('title', 'Add Car')
@section('page-title', 'Add New Car')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4" style="max-width: 900px;">
        <div class="card-body p-4">
            <div class="mb-4">
                <h2 class="fw-bold mb-1">Add New Car</h2>
                <p class="text-muted mb-0">
                    Fill in the car details below. New cars will automatically be marked as
                    <span class="fw-semibold text-success">available</span>.
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

<form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Brand <span class="text-danger">*</span></label>
                        <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" required autocomplete="off">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Model <span class="text-danger">*</span></label>
                        <input type="text" name="model" class="form-control" value="{{ old('model') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Year <span class="text-danger">*</span></label>
                        <input type="number" name="year" class="form-control" value="" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Plate Number</label>
                        <input type="text" name="plate_number" class="form-control" value="{{ old('plate_number') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Color <span class="text-danger">*</span></label>
                        <input type="text" name="color" class="form-control" value="{{ old('color') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Category <span class="text-danger">*</span></label>

                        <select name="category" class="form-select" required>
                            <option value="">Select...</option>
                            @foreach(['economy','sedan','suv','luxury','van','truck'] as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                    {{ ucfirst($cat) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Daily Rate (₱) <span class="text-danger">*</span></label>
                        <input type="number" name="daily_rate" class="form-control" value="{{ old('daily_rate') }}" step="0.01" min="0" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Stock <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" value="" min="1" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Seats <span class="text-danger">*</span></label>
                        <input type="number" name="seats" class="form-control" value="" min="1" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Fuel Type <span class="text-danger">*</span></label>
                        <select name="fuel_type" class="form-select" required>
                            <option value="">Select...</option>
                            <option value="gasoline" {{ old('fuel_type') == 'gasoline' ? 'selected' : '' }}>Gasoline</option>
                            <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                            <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Transmission <span class="text-danger">*</span></label>
                        <select name="transmission" class="form-select" required>
                            <option value="">Select...</option>
                            <option value="automatic" {{ old('transmission') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                            <option value="manual" {{ old('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Mileage (km)</label>
                        <input type="number" name="mileage" class="form-control" value="" min="0">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Car Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Enter car description...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-plus-lg me-1"></i>Add Car
                    </button>
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary px-4">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection