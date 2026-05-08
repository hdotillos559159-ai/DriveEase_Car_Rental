<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Rental;

class Staff extends Model
{
    protected $fillable = [
        'user_id',
        'employee_id',
        'department',
        'phone',
        'hire_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}