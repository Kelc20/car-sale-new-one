<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    // 
    protected $table = 'testimonials';

    /**
     * 
     * 
     */
    protected $fillable = [
        'user_name',
        'rating',
        'comment',
        'status', // 0 = Pending, 1 = Approved
    ];

    /**
     * Default values 
     * 
     */
    protected $attributes = [
        'status' => 0,
    ];
}