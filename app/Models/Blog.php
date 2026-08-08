<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    // Specify the table name
    protected $table = 'blog'; 

    protected $fillable = [
        'title',
        'category', 
        'subcategory',
        'excerpt',
        'content',
        'status',
        'publish_date',
        'tags',
        'author_name',           
        'professional_title'
    ];

    // Relationship with images
    public function images()
    {
        return $this->hasMany(Image::class, 'related_id')->where('related_table', 'blog');
    }

    // Relationship with comments
    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_id');
    }
}