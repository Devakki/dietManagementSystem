<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DietPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'meeting_id',
        'plan_name',
        'plan_date',
        'language',
        'patient_weight',
        'total_calories',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'plan_date' => 'date',
        'patient_weight' => 'decimal:2',
        'total_calories' => 'integer',
        'is_active' => 'boolean',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class, 'diet_plan_recipe')
            ->withPivot('meal_category_id', 'sort_order', 'is_alternate', 'notes', 'custom_description', 'custom_calories')
            ->withTimestamps()
            ->orderBy('diet_plan_recipe.sort_order');
    }

    // Get recipes grouped by meal category
    public function recipesByCategory()
    {
        $recipes = $this->recipes()->get();

        // Load meal categories for the pivot meal_category_id
        $mealCategoryIds = $recipes->pluck('pivot.meal_category_id')->unique()->filter();
        $mealCategories = \App\Models\MealCategory::whereIn('id', $mealCategoryIds)->get()->keyBy('id');

        return $recipes->groupBy(function ($recipe) use ($mealCategories) {
            $categoryId = $recipe->pivot->meal_category_id;
            return $mealCategories->has($categoryId)
                ? $mealCategories[$categoryId]->name
                : 'Uncategorized';
        });
    }

    // Calculate total calories from all recipes (excluding alternates)
    public function calculateTotalCalories(): int
    {
        return $this->recipes()
            ->wherePivot('is_alternate', false)
            ->sum('calories') ?? 0;
    }
}
