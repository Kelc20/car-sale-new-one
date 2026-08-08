<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class VehicleAd extends Model
{
    use SoftDeletes;
    
    use HasFactory;

    protected $fillable = [
        'user_id',
        'make',
        'model',
        'year',
        'price',
        'mileage',
        'category_id',
        'subcategory_id',
        'fuel_type',
        'transmission',
        'condition',
        'engine_size',
        'exterior_color',
        'interior_color',
        'description',
        'contact_name',
        'contact_phone',
        'contact_email',
          'contact_province',
        'contact_district',
        'contact_location',
        'type', 
        'status', 
       'features',
        'no_of_seats',
        'buyer_requirements',
        'min_price',
        'max_price',
        'end_date',
        'start_date',
        'views',
      
        
         

   ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'mileage' => 'integer',
        'year' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

public function contactMessages()
{
    return $this->hasMany(ContactMessage::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

    /**
     * Get the category of the vehicle
     */
    public function category()
    {
        return $this->belongsTo(VehicleCategory::class, 'category_id');
    }

    /**
     * Get the subcategory of the vehicle
     */
    public function subcategory()
    {
        return $this->belongsTo(VehicleSubcategory::class, 'subcategory_id');
    }

  
    public function images()
    {
        return $this->hasMany(Image::class, 'related_id')
                    ->where('related_table', 'vehicle_ads')
                    ->where('type', 'vehicle_ad');
    }


    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include pending ads
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include rejected ads
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope a query to filter by type (sell/rent)
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

   
public function rentBookings()
{
    return $this->hasMany(RentBooking::class, 'vehicle_id');
}

public function submissions()
{
    
    return $this->hasMany(VehicleSubmission::class, 'vehicle_id');
}


public function payments()
{
    return $this->hasOne(Payment::class, 'vehicle_ad_id');
}

public function extensionRequests()
{
    return $this->hasMany(Payment::class, 'vehicle_ad_id')
                ->where('type', 'extend');
}

public function pendingExtensions()
{
    return $this->hasMany(Payment::class, 'vehicle_ad_id')
                ->where('type', 'extend')
                ->where('status', 'pending');
}

public function getFormattedViewsAttribute()
{
    if ($this->views >= 1000000) {
        return round($this->views / 1000000, 1) . 'M';
    } elseif ($this->views >= 1000) {
        return round($this->views / 1000, 1) . 'K';
    }
    return $this->views;
}
public function favorites()
{
    return $this->hasMany(UserFavorite::class);
}
}