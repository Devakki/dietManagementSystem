<?php

namespace App\Console\Commands;

use App\Models\DietPlan;
use App\Models\MealCategory;
use App\Models\Patient;
use App\Models\Recipe;
use Illuminate\Console\Command;

class CreateSampleDietPlan extends Command
{
    protected $signature = 'diet-plan:create-sample';
    protected $description = 'Create a comprehensive sample diet plan with recipes';

    public function handle()
    {
        $this->info('Creating sample data...');

        // Get or create meal categories
        $breakfast = MealCategory::firstOrCreate(
            ['name' => 'Breakfast'],
            ['display_order' => 1, 'is_active' => true]
        );

        $lunch = MealCategory::firstOrCreate(
            ['name' => 'Lunch'],
            ['display_order' => 2, 'is_active' => true]
        );

        $snack = MealCategory::firstOrCreate(
            ['name' => 'Snack'],
            ['display_order' => 4, 'is_active' => true]
        );

        $dinner = MealCategory::firstOrCreate(
            ['name' => 'Dinner'],
            ['display_order' => 3, 'is_active' => true]
        );

        $this->info('Meal categories created/verified');

        // Create sample recipes
        $recipes = [
            [
                'name' => 'Oatmeal with Berries',
                'meal_category_id' => $breakfast->id,
                'cuisine_type' => 'International',
                'description' => 'Wholesome oatmeal topped with fresh berries and honey. Rich in fiber and antioxidants.',
                'calories' => 350,
                'serving_size' => '1 bowl (250g)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Weight Loss',
                'tags' => ['high-fiber', 'breakfast', 'quick'],
                'is_active' => true,
            ],
            [
                'name' => 'Scrambled Eggs with Toast',
                'meal_category_id' => $breakfast->id,
                'cuisine_type' => 'Western',
                'description' => 'Fluffy scrambled eggs served with whole wheat toast and avocado.',
                'calories' => 380,
                'serving_size' => '2 eggs + 2 slices toast',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['protein', 'breakfast', 'eggs'],
                'is_active' => true,
            ],
            [
                'name' => 'Grilled Chicken Salad',
                'meal_category_id' => $lunch->id,
                'cuisine_type' => 'Mediterranean',
                'description' => 'Fresh mixed greens with grilled chicken breast, cherry tomatoes, cucumber, and balsamic vinaigrette.',
                'calories' => 420,
                'serving_size' => '1 large bowl (300g)',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Muscle Gain',
                'tags' => ['protein-rich', 'low-carb', 'lunch'],
                'is_active' => true,
            ],
            [
                'name' => 'Quinoa Buddha Bowl',
                'meal_category_id' => $lunch->id,
                'cuisine_type' => 'Vegan',
                'description' => 'Nutritious bowl with quinoa, roasted vegetables, chickpeas, and tahini dressing.',
                'calories' => 450,
                'serving_size' => '1 large bowl (350g)',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Weight Loss',
                'tags' => ['vegan', 'plant-based', 'wholesome'],
                'is_active' => true,
            ],
            [
                'name' => 'Greek Yogurt with Almonds',
                'meal_category_id' => $snack->id,
                'cuisine_type' => 'Greek',
                'description' => 'Creamy Greek yogurt topped with sliced almonds and a drizzle of honey.',
                'calories' => 180,
                'serving_size' => '1 cup (200g)',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['protein', 'snack', 'quick'],
                'is_active' => true,
            ],
            [
                'name' => 'Apple with Peanut Butter',
                'meal_category_id' => $snack->id,
                'cuisine_type' => 'American',
                'description' => 'Sliced apple served with natural peanut butter.',
                'calories' => 200,
                'serving_size' => '1 medium apple + 2 tbsp peanut butter',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Energy Boost',
                'tags' => ['snack', 'quick', 'energy'],
                'is_active' => true,
            ],
            [
                'name' => 'Grilled Salmon with Vegetables',
                'meal_category_id' => $dinner->id,
                'cuisine_type' => 'International',
                'description' => 'Fresh grilled salmon fillet served with steamed broccoli, carrots, and brown rice.',
                'calories' => 520,
                'serving_size' => '1 fillet (200g) + 1 cup vegetables',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Muscle Gain',
                'tags' => ['omega-3', 'protein', 'healthy-fats'],
                'is_active' => true,
            ],
            [
                'name' => 'Lentil Soup with Whole Grain Bread',
                'meal_category_id' => $dinner->id,
                'cuisine_type' => 'Mediterranean',
                'description' => 'Hearty lentil soup with vegetables, herbs, and a slice of whole grain bread.',
                'calories' => 380,
                'serving_size' => '1 large bowl + 1 slice bread',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Weight Loss',
                'tags' => ['vegan', 'fiber-rich', 'comfort-food'],
                'is_active' => true,
            ],
        ];

        $createdRecipes = [];
        foreach ($recipes as $recipeData) {
            $recipe = Recipe::firstOrCreate(
                ['name' => $recipeData['name']],
                $recipeData
            );
            $createdRecipes[] = $recipe;
            $this->info("✓ {$recipe->name} ({$recipe->calories} kcal)");
        }

        // Get first patient or create one
        $patient = Patient::first();
        if (!$patient) {
            $patient = Patient::create([
                'name' => 'Sample Patient',
                'gender' => 'male',
                'age' => 35,
                'weight' => 75,
                'height' => 175,
                'mobile_number' => '1234567890',
                'goal_type' => 'weight_loss',
                'target_weight' => 70,
                'goal_start_date' => now(),
                'goal_target_date' => now()->addMonths(3),
                'remaining_visits' => 10,
            ]);
            $this->info("\n✓ Created sample patient: {$patient->name}");
        } else {
            $this->info("\n✓ Using existing patient: {$patient->name}");
        }

        // Create a comprehensive diet plan
        $dietPlan = DietPlan::create([
            'patient_id' => $patient->id,
            'plan_name' => 'Comprehensive Daily Meal Plan - ' . now()->format('M d, Y'),
            'plan_date' => now(),
            'patient_weight' => $patient->weight,
            'notes' => "This is a balanced meal plan designed to help you achieve your weight loss goals. Please follow these guidelines:\n\n" .
                "• Drink at least 8 glasses of water throughout the day\n" .
                "• Eat meals at regular intervals\n" .
                "• Avoid processed foods and sugary drinks\n" .
                "• Include light exercise like 30-minute walks\n" .
                "• Get adequate sleep (7-8 hours)\n\n" .
                "Feel free to swap recipes within the same meal category based on your preferences. Contact your dietitian if you have any questions.",
            'is_active' => true,
        ]);

        // Attach recipes to the diet plan
        $sortOrder = 0;
        foreach ($createdRecipes as $recipe) {
            $notes = null;

            // Add some specific notes for certain recipes
            if (str_contains($recipe->name, 'Oatmeal')) {
                $notes = 'Use steel-cut oats for better texture. Add cinnamon for extra flavor.';
            } elseif (str_contains($recipe->name, 'Salmon')) {
                $notes = 'Ensure salmon is cooked to 145°F internal temperature. Season with lemon and herbs.';
            } elseif (str_contains($recipe->name, 'Buddha Bowl')) {
                $notes = 'Prepare quinoa the night before to save time. Feel free to swap vegetables based on availability.';
            }

            $dietPlan->recipes()->attach($recipe->id, [
                'meal_category_id' => $recipe->meal_category_id,
                'sort_order' => $sortOrder++,
                'notes' => $notes,
            ]);
        }

        // Calculate and update total calories
        $totalCalories = $dietPlan->calculateTotalCalories();
        $dietPlan->update(['total_calories' => $totalCalories]);

        $this->info("\n✓ Created diet plan: {$dietPlan->plan_name}");
        $this->info("✓ Total recipes: " . count($createdRecipes));
        $this->info("✓ Total calories: {$totalCalories} kcal");
        $this->info("✓ Diet Plan ID: {$dietPlan->id}");

        $this->info("\n🎉 Sample diet plan created successfully!");
        $this->info("\nYou can now test the report with:");
        $this->info("  php artisan diet-plan:test-report {$dietPlan->id}");

        return 0;
    }
}
