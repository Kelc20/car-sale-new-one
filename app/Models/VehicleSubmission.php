<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\VehicleAd;

class VehicleSubmission extends Model
{
    use HasFactory;

    
    protected $table = 'vehicle_submissions';

    
    protected $fillable = [
        'vehicle_id',
        'owner_name',
        'phone',
        'email',
        'vehicle_make',
        'vehicle_model',
        'year',
        'price',
        'location',
        'description',
    ];

    /**
     * Relationships
     */

    
    public function vehicleAd()
    {
        return $this->belongsTo(VehicleAd::class, 'vehicle_id');
    }
}