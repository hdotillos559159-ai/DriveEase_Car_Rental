<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Rental;
use App\Models\Booking;

class Car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'year',
        'plate_number',
        'color',
        'category',
        'daily_rate',
        'status',
        'stock',
        'seats',
        'fuel_type',
        'transmission',
        'mileage',
        'image',
        'description',
    ];

    protected $appends = ['available_stock'];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function activeRentalsCount(): int
    {
        return $this->rentals()
            ->whereIn('status', ['active', 'overdue'])
            ->count();
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, $this->stock - $this->activeRentalsCount());
    }

    public function hasAvailableStock(): bool
    {
        return $this->status === 'available' && $this->available_stock > 0;
    }

    public function isAvailable(): bool
    {
        return $this->hasAvailableStock();
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->year} {$this->brand} {$this->model}";
    }
}
