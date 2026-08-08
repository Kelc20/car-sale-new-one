<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherSubCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'other_category_id',
        'name',
    ];

    public function category()
    {
        return $this->belongsTo(OtherCategory::class, 'other_category_id');
    }
}