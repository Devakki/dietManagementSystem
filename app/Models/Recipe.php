<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'meal_category_id',
        'description',
        'description_gujarati',
        'calories',
        'serving_size',
        'tags',
        'is_active',
    ];

    protected $casts = [
        'calories' => 'integer',
        'tags' => 'array',
        'is_active' => 'boolean',
    ];

    public function mealCategory(): BelongsTo
    {
        return $this->belongsTo(MealCategory::class);
    }
}
