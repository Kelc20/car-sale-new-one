<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'contact_number',
    'location',
    'status',
    'last_login_at',
    'payment_code',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'last_login_at' => 'datetime',
    'status' => 'string',
];

public function vehicleAds()
{
    return $this->hasMany(VehicleAd::class);
}

public function sentMessages()
{
    return $this->hasMany(ContactMessage::class, 'sender_id');
}

public function receivedMessages()
{
    return $this->hasMany(ContactMessage::class, 'receiver_id');
}

public function favorites()
{
    return $this->belongsToMany(Vehicle::class, 'user_favorites', 'user_id', 'vehicle_id')
                ->withTimestamps();
}
}
