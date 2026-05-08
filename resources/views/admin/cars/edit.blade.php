@extends('layouts.app')

@section('title', 'Edit Car')
@section('page-title', 'Edit Car')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4" style="max-width: 900px;">
        <div class="card-body p-4">

            <div class="mb-4">
                <h2 class="fw-bold">Edit Car</h2>
                <p class="text-muted">Update car details</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Brand <span class="text-danger">*</span></label>
                        <input type="text" name="brand" class="form-control" autocomplete="off"
                               value="{{ old('brand', $car->brand) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Model <span class="text-danger">*</span></label>
                        <input type="text" name="model" class="form-control" autocomplete="off"
                               value="{{ old('model', $car->model) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Year <span class="text-danger">*</span></label>
                        <input type="number" name="year" class="form-control"
                               value="{{ old('year', $car->year) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Plate Number</label>
                        <input type="text" name="plate_number" class="form-control"
                               value="{{ old('plate_number', $car->plate_number) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Color <span class="text-danger">*</span></label>
                        <input type="text" name="color" class="form-control"
                               value="{{ old('color', $car->color) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Category <span class="text-danger">*</span></label>
                        <input type="text" name="category" class="form-control"
                               value="{{ old('category', $car->category) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Daily Rate</label>
                        <input type="number" step="0.01" name="daily_rate" class="form-control"
                               value="{{ old('daily_rate', $car->daily_rate) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Stock <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control"
                               value="{{ old('stock', $car->stock) }}" min="1" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Seats <span class="text-danger">*</span></label>
                        <input type="number" name="seats" class="form-control"
                               value="{{ old('seats', $car->seats) }}" min="1" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Fuel Type</label>
                        <input type="text" name="fuel_type" class="form-control"
                               value="{{ old('fuel_type', $car->fuel_type) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Transmission</label>
                        <input type="text" name="transmission" class="form-control"
                               value="{{ old('transmission', $car->transmission) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Mileage</label>
                        <input type="number" name="mileage" class="form-control"
                               value="{{ old('mileage', $car->mileage) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $car->description) }}</textarea>
                    </div>

                @if($car->image)
                    <div class="mt-4">
                        <p class="fw-semibold">Current Image:</p>
                        <img src="{{ asset('storage/' . $car->image) }}"
                             style="width:200px; height:130px; object-fit:cover; border-radius:10px;">
                    </div>
                @endif

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Update Car</button>
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>

            </form>

        </div>
</div>
@endsection
