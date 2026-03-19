<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FitnessClass extends Model
{
    protected $fillable = ['name', 'max_capacity', 'current_enrolled','start_time'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
