<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function subcategories()
    {
        return $this->hasMany(OtherSubCategory::class, 'other_category_id');
    }



    
    public function images()
{
    return $this->morphMany(Image::class, 'parent', 'related_table', 'related_id');
}

 public function shops()
    {
        return $this->hasMany(Shop::class, 'category_id');
    }

}