<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'rental_number',
        'customer_id',
        'car_id',
        'staff_id',
        'booking_id',
        'start_date',
        'end_date',
        'actual_return_date',
        'start_mileage',
        'end_mileage',
        'daily_rate',
        'total_days',
        'base_amount',
        'extra_charges',
        'discount',
        'total_amount',
        'status',
        'remarks',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'actual_return_date' => 'datetime',
        'start_mileage' => 'integer',
        'end_mileage' => 'integer',
        'total_days' => 'integer',
        'daily_rate' => 'decimal:2',
        'base_amount' => 'decimal:2',
        'extra_charges' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function isOverdue(): bool
    {
        return $this->status === 'active'
            && is_null($this->actual_return_date)
            && now()->isAfter($this->end_date);
    }

    public function getOverdueDaysAttribute(): int
    {
        if (! $this->isOverdue()) {
            return 0;
        }

        return $this->end_date->diffInDays(now());
    }
}
