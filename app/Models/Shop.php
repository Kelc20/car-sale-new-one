<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Shop extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'shop_name',
        'category_id',
        'owner_name',
        'email',
        'phone',
        'years_in_business',
        'street_address',
        'city',
        'state',
        'zip_code',
        'website',
        'description',
        'status',
        'payment_id',
        'end_date',
        'start_date',
        
       
    ];
 protected $dates = ['deleted_at'];
    protected $casts = [
        'years_in_business' => 'integer',


       
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

   
   
public function category()
{
    return $this->belongsTo(OtherCategory::class, 'category_id');
}

 public function payment()
{
    return $this->belongsTo(Payment::class, 'payment_id', 'id');
}
public function images()
{
    return $this->hasMany(Image::class, 'related_id')
        ->where('related_table', 'shops');
}
}