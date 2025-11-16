<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class MealCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($mealCategory) {
            if (empty($mealCategory->slug)) {
                $mealCategory->slug = Str::slug($mealCategory->name);
            }
        });

        static::updating(function ($mealCategory) {
            if ($mealCategory->isDirty('name') && empty($mealCategory->slug)) {
                $mealCategory->slug = Str::slug($mealCategory->name);
            }
        });
    }
}
