<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MealCategory;

class MealCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Early Morning Drink',
                'slug' => 'early-morning-drink',
                'description' => 'First thing in the morning beverage',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Breakfast',
                'slug' => 'breakfast',
                'description' => 'Morning meal',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Mid Breakfast',
                'slug' => 'mid-breakfast',
                'description' => 'Snack between breakfast and lunch',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Lunch',
                'slug' => 'lunch',
                'description' => 'Afternoon meal',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Evening Snack',
                'slug' => 'evening-snack',
                'description' => 'Light meal in the evening',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Before Dinner',
                'slug' => 'before-dinner',
                'description' => 'Pre-dinner snack or drink',
                'display_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Dinner',
                'slug' => 'dinner',
                'description' => 'Evening meal',
                'display_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Late Night',
                'slug' => 'late-night',
                'description' => 'Late night snack or drink',
                'display_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            MealCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
