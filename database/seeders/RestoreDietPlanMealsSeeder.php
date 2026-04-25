<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DietPlan;
use App\Models\Recipe;
use App\Models\MealCategory;

class RestoreDietPlanMealsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all diet plans that need meals
        $dietPlans = DietPlan::all();

        if ($dietPlans->isEmpty()) {
            $this->command->info('No diet plans found to restore.');
            return;
        }

        foreach ($dietPlans as $dietPlan) {
            $this->command->info("Restoring meals for Diet Plan ID: {$dietPlan->id} - {$dietPlan->plan_name}");

            // Clear any existing meals (in case of re-run)
            $dietPlan->recipes()->detach();

            $sortOrder = 0;
            $totalCalories = 0;

            // Get all meal categories in order
            $categories = MealCategory::where('is_active', true)
                ->orderBy('display_order')
                ->get();

            foreach ($categories as $category) {
                // Get a random recipe from this category
                $recipe = Recipe::where('meal_category_id', $category->id)
                    ->where('is_active', true)
                    ->inRandomOrder()
                    ->first();

                if ($recipe) {
                    // Attach main recipe
                    $dietPlan->recipes()->attach($recipe->id, [
                        'meal_category_id' => $category->id,
                        'sort_order' => $sortOrder,
                        'is_alternate' => false,
                        'notes' => null,
                        'custom_description' => $recipe->description,
                        'custom_calories' => $recipe->calories,
                    ]);

                    $totalCalories += $recipe->calories;

                    // Optionally add an alternate recipe (50% chance)
                    if (rand(0, 1) == 1) {
                        $alternateRecipe = Recipe::where('meal_category_id', $category->id)
                            ->where('is_active', true)
                            ->where('id', '!=', $recipe->id)
                            ->inRandomOrder()
                            ->first();

                        if ($alternateRecipe) {
                            $dietPlan->recipes()->attach($alternateRecipe->id, [
                                'meal_category_id' => $category->id,
                                'sort_order' => $sortOrder,
                                'is_alternate' => true,
                                'notes' => 'Alternate option',
                                'custom_description' => $alternateRecipe->description,
                                'custom_calories' => $alternateRecipe->calories,
                            ]);

                            $this->command->info("  - Added {$category->name}: {$recipe->name} ({$recipe->calories} kcal) + Alternate: {$alternateRecipe->name}");
                        } else {
                            $this->command->info("  - Added {$category->name}: {$recipe->name} ({$recipe->calories} kcal)");
                        }
                    } else {
                        $this->command->info("  - Added {$category->name}: {$recipe->name} ({$recipe->calories} kcal)");
                    }

                    $sortOrder++;
                }
            }

            // Update total calories
            $dietPlan->update(['total_calories' => $totalCalories]);

            $this->command->info("✓ Diet Plan ID {$dietPlan->id} restored with {$sortOrder} meals. Total: {$totalCalories} kcal\n");
        }

        $this->command->info('All diet plans have been restored successfully!');
    }
}
