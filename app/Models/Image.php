<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;


use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'path', 'type', 'related_id', 'related_table'
    ];

   
    public function parent()
    {
        return $this->morphTo(null, 'related_table', 'related_id');
    }
    
}
