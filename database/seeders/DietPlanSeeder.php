<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DietPlan;
use App\Models\Patient;
use App\Models\Meeting;
use App\Models\Recipe;
use App\Models\MealCategory;

class DietPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first patient and meeting
        $patient = Patient::first();
        $meeting = Meeting::first();

        if (!$patient || !$meeting) {
            $this->command->error('No patient or meeting found. Please create a patient and meeting first.');
            return;
        }

        // Get meal categories
        $categories = MealCategory::all()->keyBy('slug');

        // Create a 7-day diet plan
        $dietPlan = DietPlan::create([
            'patient_id' => $patient->id,
            'meeting_id' => $meeting->id,
            'plan_name' => 'Weekly Balanced Diet Plan - ' . now()->format('M Y'),
            'plan_date' => now(),
            'patient_weight' => $patient->weight,
            'total_calories' => 0, // Will be calculated after adding recipes
            'notes' => 'Balanced diet plan focusing on nutrition and health goals',
            'is_active' => true,
        ]);

        // Define meal structure for a day (we'll repeat this for 7 days)
        $dailyMealPlan = [
            'early-morning-drink' => ['Warm Lemon Water'],
            'breakfast' => ['Oats Porridge with Fruits and Nuts', 'Vegetable Poha', 'Upma with Vegetables', 'Egg White Omelette with Toast'],
            'mid-breakfast' => ['Apple with Almond Butter', 'Greek Yogurt with Honey'],
            'lunch' => ['Dal Khichdi with Vegetables', 'Grilled Chicken Salad', 'Paneer Tikka with Roti', 'Quinoa Bowl with Chickpeas'],
            'evening-snack' => ['Mixed Nuts and Seeds', 'Green Tea with Biscuits', 'Sprouts Chaat'],
            'before-dinner' => ['Clear Vegetable Soup'],
            'dinner' => ['Roti with Dal and Vegetables', 'Fish Curry with Brown Rice', 'Grilled Chicken with Quinoa', 'Mixed Vegetable Curry with Rice'],
            'late-night' => ['Warm Milk with Turmeric', 'Chamomile Tea'],
        ];

        $sortOrder = 1;

        // Create meals for 7 days
        for ($day = 1; $day <= 7; $day++) {
            $this->command->info("Creating diet plan for Day $day...");

            foreach ($dailyMealPlan as $categorySlug => $recipeNames) {
                $category = $categories->get($categorySlug);

                if (!$category) {
                    $this->command->warn("Category '$categorySlug' not found, skipping...");
                    continue;
                }

                // Pick a random recipe from the available options for this meal
                $recipeName = $recipeNames[array_rand($recipeNames)];
                $recipe = Recipe::where('name', $recipeName)->first();

                if (!$recipe) {
                    $this->command->warn("Recipe '$recipeName' not found, skipping...");
                    continue;
                }

                // Attach recipe to diet plan with meal category and sort order
                $dietPlan->recipes()->attach($recipe->id, [
                    'meal_category_id' => $category->id,
                    'sort_order' => $sortOrder++,
                    'notes' => "Day $day - " . $category->name,
                ]);
            }
        }

        // Calculate and update total calories
        $totalCalories = $dietPlan->calculateTotalCalories();
        $dietPlan->update(['total_calories' => $totalCalories]);

        $this->command->info('Diet plan created successfully!');
        $this->command->info("Plan Name: {$dietPlan->plan_name}");
        $this->command->info("Patient: {$patient->name}");
        $this->command->info("Total Recipes: {$dietPlan->recipes()->count()}");
        $this->command->info("Total Calories: {$totalCalories}");
        $this->command->info("Average Daily Calories: " . round($totalCalories / 7));
    }
}
