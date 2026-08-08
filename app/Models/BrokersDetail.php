<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrokersDetail extends Model
{
    protected $table = 'broker_details';
    
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'company_name',
        'license_number',
        'business_address',
        'city',
        'years_experience',
        'experience_type',
        'professional_description',
        'license_document_path',
        'insurance_certificate_path',
        'status'
    ];
    
    // Relationship with User model 
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //  Relationship to Image model
   public function profilePicture()
    {
        return $this->hasOne(Image::class, 'related_id', 'id')
                    ->where('type', 'profile_picture')
                    ->where('related_table', 'broker_details');
    }



}
