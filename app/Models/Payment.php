<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'price_id',
        'vehicle_ad_id',
        'user_id',
        'payment_slip_id',
        'name',
        'address',
        'contact_no',
        'email',
        'description',
        'amount',
        'duration_days',
        'status',
        'approved_at',
        'rejected_at',
        'suspended_at',
        'type',
        'payment_code_used',
        'start_date',
        'end_date',
        'is_active',
        'shop_id',
    ];

    protected $casts = [
        'type' => 'string', 
        'amount' => 'decimal:2',
        'duration_days' => 'integer',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'suspended_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_SUSPENDED = 'suspended';

    public function price(): BelongsTo
    {
        return $this->belongsTo(Price::class);
    }

    public function vehicleAd(): BelongsTo
    {
        return $this->belongsTo(VehicleAd::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentSlip(): BelongsTo
    {
        return $this->belongsTo(Image::class, 'payment_slip_id');
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rs ' . number_format($this->amount, 2);
    }
public function shop()
{
    return $this->belongsTo(Shop::class, 'shop_id');
}
    
}