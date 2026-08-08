<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentBooking extends Model
{
    protected $fillable = [
        'vehicle_id',
        'rented_by',
        'start_datetime',
        'end_datetime',
        'status' // Add this if not exists
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];

    public function vehicle()
    {
        return $this->belongsTo(VehicleAd::class, 'vehicle_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'rented_by');
    }
}