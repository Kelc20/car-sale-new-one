<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'price',
        'duration_days',
        'allowed_categories',
        'category_limits', // New: category-specific limits
        'featured',
        'urgent',
        'highlighted',
        'description',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'allowed_categories' => 'array',
        'category_limits' => 'array', // New cast
        'featured' => 'boolean',
        'urgent' => 'boolean',
        'highlighted' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2'
    ];

    public function getMaxListingsForCategory($category)
    {
        if (empty($this->category_limits)) {
            return null; 
        }
        
        return $this->category_limits[$category] ?? null;
    }

    public function getTotalMaxListings()
    {
        if (empty($this->category_limits)) {
            return null;
        }
        
        return array_sum($this->category_limits);
    }

    public function hasReachedCategoryLimit($category, $usedCount)
    {
        $limit = $this->getMaxListingsForCategory($category);
        
        if ($limit === null) {
            return false; 
        }
        
        return $usedCount >= $limit;
    }
}