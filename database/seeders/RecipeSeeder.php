<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;
use App\Models\MealCategory;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get meal categories
        $categories = MealCategory::all();

        $recipes = [
            // Early Morning Drinks
            [
                'name' => 'Warm Lemon Water',
                'meal_category_id' => $categories->where('slug', 'early-morning-drink')->first()->id,
                'cuisine_type' => 'Universal',
                'description' => 'Warm water with fresh lemon juice to kickstart metabolism',
                'calories' => 10,
                'serving_size' => '1 glass (200ml)',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['detox', 'morning', 'beverage', 'metabolism'],
                'is_active' => true,
            ],
            [
                'name' => 'Turmeric Golden Milk',
                'meal_category_id' => $categories->where('slug', 'early-morning-drink')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Warm milk with turmeric, black pepper and honey',
                'calories' => 120,
                'serving_size' => '1 glass (200ml)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['healthy', 'anti-inflammatory', 'immunity'],
                'is_active' => true,
            ],

            // Breakfast
            [
                'name' => 'Oats Porridge with Fruits and Nuts',
                'meal_category_id' => $categories->where('slug', 'breakfast')->first()->id,
                'cuisine_type' => 'Continental',
                'description' => 'Creamy oats cooked with milk, topped with banana, berries, and mixed nuts',
                'calories' => 350,
                'serving_size' => '1 bowl (250g)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['healthy', 'high-fiber', 'breakfast', 'protein'],
                'is_active' => true,
            ],
            [
                'name' => 'Vegetable Poha',
                'meal_category_id' => $categories->where('slug', 'breakfast')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Flattened rice with onions, peas, carrots and peanuts',
                'calories' => 280,
                'serving_size' => '1 plate (200g)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['indian', 'light', 'breakfast', 'carbs'],
                'is_active' => true,
            ],
            [
                'name' => 'Egg White Omelette with Toast',
                'meal_category_id' => $categories->where('slug', 'breakfast')->first()->id,
                'cuisine_type' => 'Continental',
                'description' => 'Protein-rich egg white omelette with vegetables and whole wheat toast',
                'calories' => 320,
                'serving_size' => '2 eggs + 2 slices toast',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['protein', 'low-fat', 'eggs'],
                'is_active' => true,
            ],
            [
                'name' => 'Upma with Vegetables',
                'meal_category_id' => $categories->where('slug', 'breakfast')->first()->id,
                'cuisine_type' => 'South Indian',
                'description' => 'Semolina cooked with mustard seeds, curry leaves and mixed vegetables',
                'calories' => 300,
                'serving_size' => '1 plate (200g)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['south-indian', 'breakfast', 'vegetables'],
                'is_active' => true,
            ],

            // Mid Breakfast
            [
                'name' => 'Apple with Almond Butter',
                'meal_category_id' => $categories->where('slug', 'mid-breakfast')->first()->id,
                'cuisine_type' => 'Universal',
                'description' => 'Fresh apple slices with natural almond butter',
                'calories' => 180,
                'serving_size' => '1 apple + 2 tbsp butter',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['snack', 'healthy', 'nuts', 'fiber'],
                'is_active' => true,
            ],
            [
                'name' => 'Greek Yogurt with Honey',
                'meal_category_id' => $categories->where('slug', 'mid-breakfast')->first()->id,
                'cuisine_type' => 'Continental',
                'description' => 'Thick Greek yogurt drizzled with honey and chia seeds',
                'calories' => 150,
                'serving_size' => '1 bowl (150g)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['protein', 'probiotics', 'healthy'],
                'is_active' => true,
            ],

            // Lunch
            [
                'name' => 'Dal Khichdi with Vegetables',
                'meal_category_id' => $categories->where('slug', 'lunch')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Nutritious one-pot meal of rice, moong dal and seasonal vegetables',
                'calories' => 420,
                'serving_size' => '1 plate (300g)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['indian', 'lunch', 'protein-rich', 'comfort-food'],
                'is_active' => true,
            ],
            [
                'name' => 'Grilled Chicken Salad',
                'meal_category_id' => $categories->where('slug', 'lunch')->first()->id,
                'cuisine_type' => 'Continental',
                'description' => 'Fresh mixed greens with grilled chicken breast, cherry tomatoes and vinaigrette',
                'calories' => 380,
                'serving_size' => '1 bowl (350g)',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['salad', 'lunch', 'high-protein', 'low-carb', 'chicken'],
                'is_active' => true,
            ],
            [
                'name' => 'Paneer Tikka with Roti',
                'meal_category_id' => $categories->where('slug', 'lunch')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Marinated cottage cheese grilled with vegetables, served with whole wheat roti',
                'calories' => 450,
                'serving_size' => '150g paneer + 2 rotis',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['indian', 'lunch', 'paneer', 'protein'],
                'is_active' => true,
            ],
            [
                'name' => 'Quinoa Bowl with Chickpeas',
                'meal_category_id' => $categories->where('slug', 'lunch')->first()->id,
                'cuisine_type' => 'Continental',
                'description' => 'Protein-rich quinoa with roasted chickpeas, avocado and vegetables',
                'calories' => 410,
                'serving_size' => '1 bowl (300g)',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['vegan', 'lunch', 'quinoa', 'protein', 'healthy'],
                'is_active' => true,
            ],

            // Evening Snack
            [
                'name' => 'Mixed Nuts and Seeds',
                'meal_category_id' => $categories->where('slug', 'evening-snack')->first()->id,
                'cuisine_type' => 'Universal',
                'description' => 'Healthy mix of almonds, walnuts, pumpkin seeds and dried cranberries',
                'calories' => 200,
                'serving_size' => '30g (1 handful)',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['snack', 'healthy', 'nuts', 'protein'],
                'is_active' => true,
            ],
            [
                'name' => 'Green Tea with Biscuits',
                'meal_category_id' => $categories->where('slug', 'evening-snack')->first()->id,
                'cuisine_type' => 'Universal',
                'description' => 'Antioxidant rich green tea with 2 digestive biscuits',
                'calories' => 85,
                'serving_size' => '1 cup + 2 biscuits',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['beverage', 'healthy', 'antioxidant', 'tea'],
                'is_active' => true,
            ],
            [
                'name' => 'Sprouts Chaat',
                'meal_category_id' => $categories->where('slug', 'evening-snack')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Mixed sprouts with onions, tomatoes, lemon and spices',
                'calories' => 150,
                'serving_size' => '1 bowl (100g)',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['snack', 'protein', 'healthy', 'sprouts'],
                'is_active' => true,
            ],

            // Before Dinner
            [
                'name' => 'Clear Vegetable Soup',
                'meal_category_id' => $categories->where('slug', 'before-dinner')->first()->id,
                'cuisine_type' => 'Universal',
                'description' => 'Light soup with mixed vegetables and herbs',
                'calories' => 80,
                'serving_size' => '1 bowl (200ml)',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['soup', 'light', 'vegetables'],
                'is_active' => true,
            ],

            // Dinner
            [
                'name' => 'Roti with Dal and Vegetables',
                'meal_category_id' => $categories->where('slug', 'dinner')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Whole wheat roti with yellow dal and sauteed seasonal vegetables',
                'calories' => 400,
                'serving_size' => '2 roti + 1 bowl dal + vegetables',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['indian', 'dinner', 'balanced', 'dal'],
                'is_active' => true,
            ],
            [
                'name' => 'Fish Curry with Brown Rice',
                'meal_category_id' => $categories->where('slug', 'dinner')->first()->id,
                'cuisine_type' => 'Bengali',
                'description' => 'Bengali style fish curry with brown rice',
                'calories' => 450,
                'serving_size' => '1 bowl rice + 2 pieces fish',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Hard',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['indian', 'dinner', 'fish', 'omega-3', 'bengali'],
                'is_active' => true,
            ],
            [
                'name' => 'Grilled Chicken with Quinoa',
                'meal_category_id' => $categories->where('slug', 'dinner')->first()->id,
                'cuisine_type' => 'Continental',
                'description' => 'Herb marinated grilled chicken with quinoa and steamed broccoli',
                'calories' => 480,
                'serving_size' => '150g chicken + 1 cup quinoa',
                'diet_type' => 'High-Protein',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['dinner', 'protein', 'chicken', 'healthy'],
                'is_active' => true,
            ],
            [
                'name' => 'Mixed Vegetable Curry with Rice',
                'meal_category_id' => $categories->where('slug', 'dinner')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Assorted vegetables in mild curry gravy with steamed rice',
                'calories' => 390,
                'serving_size' => '1 bowl curry + 1 cup rice',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Medium',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['vegan', 'dinner', 'vegetables', 'curry'],
                'is_active' => true,
            ],

            // Late Night
            [
                'name' => 'Warm Milk with Turmeric',
                'meal_category_id' => $categories->where('slug', 'late-night')->first()->id,
                'cuisine_type' => 'Indian',
                'description' => 'Warm milk with a pinch of turmeric for better sleep',
                'calories' => 120,
                'serving_size' => '1 glass (200ml)',
                'diet_type' => 'Vegetarian',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['beverage', 'sleep', 'turmeric'],
                'is_active' => true,
            ],
            [
                'name' => 'Chamomile Tea',
                'meal_category_id' => $categories->where('slug', 'late-night')->first()->id,
                'cuisine_type' => 'Universal',
                'description' => 'Soothing herbal tea to promote relaxation',
                'calories' => 5,
                'serving_size' => '1 cup',
                'diet_type' => 'Vegan',
                'difficulty_level' => 'Easy',
                'meal_goal' => 'Balanced Diet',
                'tags' => ['beverage', 'herbal', 'sleep'],
                'is_active' => true,
            ],
        ];

        foreach ($recipes as $recipe) {
            Recipe::updateOrCreate(
                ['name' => $recipe['name']],
                $recipe
            );
        }

        $this->command->info('Recipe seeding completed!');
        $this->command->info('Total recipes created: ' . Recipe::count());
    }
}
