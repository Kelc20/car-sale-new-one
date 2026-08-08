<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{

    use SoftDeletes;

      protected $fillable = [
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'max_people',
    ];

    public function images()
    {
        return $this->morphMany(Image::class, 'parent', 'related_table', 'related_id');
    }
    public function applications()
    {
        return $this->hasMany(EventApplication::class);
    }

}
