<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message_type',
        'offer_price',
        'message',
        'vehicle_id',
        'receiver_id',
        'sender_id',
        'parent_message_id',
        'status',
        'message_category',
        'is_read',
        'read_at',
        'deleted_at',
        'read_access_until',
        'conversation_status',
        
    ];
    
    protected $casts = [
        'offer_price' => 'decimal:2',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    protected $attributes = [
        'status' => 'pending',
        'message_type' => 'inquiry',
        'message_category' => 'inquiry',
        'is_read' => false,
    ];

    // Relationships
    public function vehicleAd()
    {
        return $this->belongsTo(VehicleAd::class, 'vehicle_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function parent()
    {
        return $this->belongsTo(ContactMessage::class, 'parent_message_id');
    }

    public function replies()
    {
        return $this->hasMany(ContactMessage::class, 'parent_message_id');
    }
}