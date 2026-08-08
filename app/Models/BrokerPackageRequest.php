<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrokerPackageRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'price_id',
        'status',
        'admin_notes',
        'user_notes',
        'approved_at',
        'expires_at',
        'posts_used',
        'ads_used',
        'max_posts',
        'max_ads',
        'name',
        'email',
        'contact_number',
        'payment_receipt',
        'payment_code', 
        'is_paid',
        'amount_paid'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function price()
    {
        return $this->belongsTo(Price::class);
    }

    public function isActive()
    {
        return $this->status === 'approved' && 
               $this->expires_at && 
               $this->expires_at > now();
    }

    public function isExpired()
    {
        return $this->status === 'approved' && 
               $this->expires_at && 
               $this->expires_at <= now();
    }

    public function hasPostsAvailable()
    {
        return $this->posts_used < $this->max_posts;
    }

    public function hasAdsAvailable()
    {
        return $this->ads_used < $this->max_ads;
    }

    public function incrementPostsUsed()
    {
        $this->increment('posts_used');
    }

    public function incrementAdsUsed()
    {
        $this->increment('ads_used');
    }

    // In BrokerPackageRequest.php - Add these methods to the existing model:

public function canPost()
{
    // Check if package is active
    if ($this->status !== 'approved') {
        return false;
    }
    
    // Check if expired
    if ($this->expires_at && now()->greaterThan($this->expires_at)) {
        $this->update(['status' => 'expired']);
        return false;
    }
    
    // Check if has posts left
    return $this->posts_used < $this->max_posts;
}

public function canCreateAd()
{
    // Check if package is active
    if ($this->status !== 'approved') {
        return false;
    }
    
    // Check if expired
    if ($this->expires_at && now()->greaterThan($this->expires_at)) {
        $this->update(['status' => 'expired']);
        return false;
    }
    
    // Check if has ads left
    return $this->ads_used < $this->max_ads;
}

// Add this method to get active package for user
public static function getActivePackage($userId)
{
    return self::where('user_id', $userId)
        ->where('status', 'approved')
        ->where(function($query) {
            $query->where('expires_at', '>', now())
                  ->orWhereNull('expires_at');
        })
        ->first();
}
}