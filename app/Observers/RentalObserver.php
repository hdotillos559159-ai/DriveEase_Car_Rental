<?php

namespace App\Observers;

use App\Models\Rental;

class RentalObserver
{
    /**
     * Handle the Rental "created" event.
     */
    public function created(Rental $rental): void
    {
        // If rental is created with status 'active', decrement stock
        if ($rental->status === 'active') {
            $rental->car()->decrement('stock');
        }
    }

    /**
     * Handle the Rental "updated" event.
     */
    public function updated(Rental $rental): void
    {
        $original = $rental->getOriginal();

        // If status changed to 'active', decrement stock
        if ($original['status'] !== 'active' && $rental->status === 'active') {
            $rental->car()->decrement('stock');
        }

        // If status changed from 'active' to 'completed' or 'cancelled', increment stock
        if (in_array($original['status'], ['active', 'overdue']) && in_array($rental->status, ['completed', 'cancelled'])) {
            $rental->car()->increment('stock');
        }
    }

    /**
     * Handle the Rental "deleted" event.
     */
    public function deleted(Rental $rental): void
    {
        // If rental is deleted and was active, return the stock
        if (in_array($rental->status, ['active', 'overdue'])) {
            $rental->car()->increment('stock');
        }
    }
}
