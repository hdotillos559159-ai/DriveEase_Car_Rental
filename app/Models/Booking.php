<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Payment;
use App\Models\Rental;

class Booking extends Model
{
    protected $fillable = [
        'booking_number',
        'customer_id',
        'car_id',
        'pickup_date',
        'pickup_time',
        'return_date',
        'return_time',
        'pickup_location',
        'return_location',
        'payment_method',
        'promo_code',
        'total_amount',
        'notes',
        'status',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'return_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function payment()
    {
        return $this->hasOneThrough(
            Payment::class,
            Rental::class,
            'booking_id',
            'rental_id',
            'id',
            'id'
        );
    }

    public function rental()
    {
        return $this->hasOne(Rental::class);
    }

    public function payments()
    {
        return $this->hasManyThrough(
            Payment::class,
            Rental::class,
            'booking_id',
            'rental_id',
            'id',
            'id'
        );
    }

    public function getAmountDueForConfirmationAttribute(): float
    {
        return (float) ($this->rental?->total_amount ?? $this->total_amount ?? 0);
    }

    public function getCompletedPaymentsTotalAttribute(): float
    {
        // Always compute based on payments relation (through rentals)
        // to avoid mismatches when rental state is pending/active.
        if ($this->relationLoaded('payments')) {
            return (float) $this->payments
                ->where('status', 'completed')
                ->sum('amount');
        }

        return (float) $this->payments()
            ->where('payments.status', 'completed')
            ->sum('amount');
    }


    public function isFullyPaid(): bool
    {
        $amountDue = $this->amount_due_for_confirmation;

        return $amountDue > 0
            && $this->completed_payments_total >= $amountDue;
    }
}
