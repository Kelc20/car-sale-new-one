<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleSubcategory extends Model
{
    protected $fillable = ['name', 'vehicle_category_id'];

    public function category()
    {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }

    public function images()
{
    return $this->morphMany(Image::class, 'parent', 'related_table', 'related_id');
}

}
