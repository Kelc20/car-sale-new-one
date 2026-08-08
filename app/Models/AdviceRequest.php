<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdviceRequest extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'advice_type',
        'vehicle_category',
        'consultation_format',
        'urgency_level',
        'preferred_date',
        'preferred_time',
        'vehicle_information',
        'specific_question',
        'name',
        'phone',
        'email',
        'status',
        'assigned_to',
        'admin_notes'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'preferred_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pending',
        'urgency_level' => 'normal',
    ];

    
    // Relationship to the assigned user (admin/broker).
    
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    
    // Scope a query to only include pending requests.
    
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }


    // Scope a query to only include urgent requests.

    public function scopeUrgent($query)
    {
        return $query->whereIn('urgency_level', ['high', 'urgent', 'critical']);
    }

    
    // Scope a query to only include completed requests.
     
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    
    // Scope a query to only include in-progress requests.
    
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    
    // Get the formatted created date.
    
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }

    
    // Get the formatted preferred date.
     
    public function getFormattedPreferredDateAttribute()
    {
        return $this->preferred_date ? $this->preferred_date->format('M d, Y') : 'Not specified';
    }

   
    // Get urgency level with color class.
    
    public function getUrgencyColorAttribute()
    {
        $colors = [
            'routine' => 'secondary',
            'low' => 'info',
            'normal' => 'primary',
            'medium' => 'warning',
            'high' => 'orange',
            'urgent' => 'danger',
            'critical' => 'dark',
        ];

        return $colors[$this->urgency_level] ?? 'secondary';
    }

    
    // Get status with color class.
    
    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'in_progress' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    
    // Check if request is assigned to someone.
     
    public function isAssigned()
    {
        return !is_null($this->assigned_to);
    }

    
     // Get short preview of the question.
    
    public function getQuestionPreviewAttribute()
    {
        return strlen($this->specific_question) > 100 
            ? substr($this->specific_question, 0, 100) . '...' 
            : $this->specific_question;
    }

}