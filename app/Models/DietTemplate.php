<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DietTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'language',
        'total_calories',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'total_calories' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the recipes for this template.
     */
    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class, 'diet_template_recipe')
            ->withPivot('meal_category_id', 'sort_order', 'is_alternate', 'notes', 'custom_description', 'custom_calories')
            ->withTimestamps()
            ->orderBy('diet_template_recipe.sort_order');
    }

    /**
     * Get recipes grouped by meal category.
     */
    public function recipesByCategory()
    {
        $recipes = $this->recipes()->get();

        $mealCategoryIds = $recipes->pluck('pivot.meal_category_id')->unique()->filter();
        $mealCategories = MealCategory::whereIn('id', $mealCategoryIds)->get()->keyBy('id');

        return $recipes->groupBy(function ($recipe) use ($mealCategories) {
            $categoryId = $recipe->pivot->meal_category_id;
            return $mealCategories->has($categoryId)
                ? $mealCategories[$categoryId]->name
                : 'Uncategorized';
        });
    }

    /**
     * Calculate total calories from all recipes (excluding alternates).
     */
    public function calculateTotalCalories(): int
    {
        return $this->recipes()
            ->wherePivot('is_alternate', false)
            ->get()
            ->sum(function ($recipe) {
                return $recipe->pivot->custom_calories ?? $recipe->calories ?? 0;
            });
    }

    /**
     * Convert template to array format suitable for CreateDietPlan form.
     * This is the key method for auto-population.
     */
    public function toFormData(): array
    {
        $meals = [];
        $recipesBySortOrder = $this->recipes->groupBy('pivot.sort_order');

        foreach ($recipesBySortOrder as $sortOrder => $recipes) {
            $mainRecipe = $recipes->where('pivot.is_alternate', false)->first();

            if ($mainRecipe) {
                $mealData = [
                    'meal_category_id' => $mainRecipe->pivot->meal_category_id,
                    'recipe_id' => $mainRecipe->id,
                    'recipe_description' => $mainRecipe->pivot->custom_description ??
                        ($this->language === 'gujarati'
                            ? ($mainRecipe->description_gujarati ?? $mainRecipe->description)
                            : $mainRecipe->description),
                    'recipe_calories' => $mainRecipe->pivot->custom_calories ?? $mainRecipe->calories,
                    'notes' => $mainRecipe->pivot->notes,
                    'alternates' => [],
                ];

                $alternates = $recipes->where('pivot.is_alternate', true);
                foreach ($alternates as $altRecipe) {
                    $mealData['alternates'][] = [
                        'alternate_recipe_id' => $altRecipe->id,
                        'alternate_calories' => $altRecipe->pivot->custom_calories ?? $altRecipe->calories,
                        'alternate_description' => $altRecipe->pivot->custom_description ??
                            ($this->language === 'gujarati'
                                ? ($altRecipe->description_gujarati ?? $altRecipe->description)
                                : $altRecipe->description),
                    ];
                }

                $meals[] = $mealData;
            }
        }

        return [
            'language' => $this->language,
            'notes' => $this->notes,
            'meals' => $meals,
        ];
    }

    /**
     * Create a template from an existing DietPlan.
     */
    public static function createFromDietPlan(DietPlan $dietPlan, string $templateName, ?string $description = null): self
    {
        $template = self::create([
            'name' => $templateName,
            'description' => $description,
            'language' => $dietPlan->language ?? 'english',
            'total_calories' => $dietPlan->total_calories,
            'notes' => $dietPlan->notes,
            'is_active' => true,
        ]);

        // Copy all recipes from diet plan to template
        foreach ($dietPlan->recipes as $recipe) {
            $template->recipes()->attach($recipe->id, [
                'meal_category_id' => $recipe->pivot->meal_category_id,
                'sort_order' => $recipe->pivot->sort_order,
                'is_alternate' => $recipe->pivot->is_alternate,
                'notes' => $recipe->pivot->notes,
                'custom_description' => $recipe->pivot->custom_description,
                'custom_calories' => $recipe->pivot->custom_calories,
            ]);
        }

        return $template;
    }
}
