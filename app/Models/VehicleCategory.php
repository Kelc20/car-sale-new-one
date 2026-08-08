<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleCategory extends Model
{
    protected $fillable = ['name',  'description'];

 

//     public function create()
// {
//     $categories = VehicleCategory::all(); // fetch all categories
//     return view('frontend.post-ad1', compact('categories')); // pass to view
// }
    public function subcategories()
    {
        return $this->hasMany(VehicleSubcategory::class,'vehicle_category_id');
    }

    public function vehicleAds()
    {
        return $this->hasMany(VehicleAd::class, 'category_id');
    }


    public function images()
{
    return $this->morphMany(Image::class, 'parent', 'related_table', 'related_id');
}


   
}
