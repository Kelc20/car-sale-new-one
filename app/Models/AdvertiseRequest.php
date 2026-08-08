<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvertiseRequest extends Model
{
    use HasFactory, SoftDeletes;

       protected $fillable = [
    'user_id',
    'broker_package_id',
    'company_name',
    'email',
    'phone',
    'ad_type',
    'duration_days',
    'target_audience',
    'notes',
    'status',
    'payment_status',
    'amount',
    'payment_id',
    'price_id',
    'image_id',
    'approved_at',
    'rejected_at',
    'rejection_reason',
    'start_date',
    'end_date',
    'previous_end_date',
    'extended_days',
     'extension_status'
];

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'previous_end_date' => 'datetime' 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function brokerPackage()
    {
        return $this->belongsTo(BrokerPackageRequest::class, 'broker_package_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function price()
    {
        return $this->belongsTo(Price::class);
    }

    // ADD THIS RELATIONSHIP
    public function image()
    {
        return $this->belongsTo(Image::class, 'image_id');
    }

    // ADD THIS ACCESSOR FOR IMAGE URL
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image->path);
        }
        return null;
    }
}