<?php

namespace App\Filament\Widgets;

use App\Models\DietPlan;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DietPlanCaloriesChart extends ChartWidget
{
    protected static ?string $heading = 'Calorie Distribution by Meal Category';

    protected static ?int $sort = 2;

    protected static bool $isDiscoverable = false;

    public ?int $dietPlanId = null;

    protected function getData(): array
    {
        if (!$this->dietPlanId) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $dietPlan = DietPlan::find($this->dietPlanId);

        if (!$dietPlan) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        // Get calorie data grouped by meal category
        $caloriesByCategory = DB::table('diet_plan_recipe')
            ->join('recipes', 'diet_plan_recipe.recipe_id', '=', 'recipes.id')
            ->join('meal_categories', 'diet_plan_recipe.meal_category_id', '=', 'meal_categories.id')
            ->where('diet_plan_recipe.diet_plan_id', $this->dietPlanId)
            ->select(
                'meal_categories.name as category',
                DB::raw('SUM(recipes.calories) as total_calories')
            )
            ->groupBy('meal_categories.name', 'meal_categories.display_order')
            ->orderBy('meal_categories.display_order')
            ->get();

        $labels = $caloriesByCategory->pluck('category')->toArray();
        $data = $caloriesByCategory->pluck('total_calories')->toArray();

        // Define colors for different meal categories
        $colors = [
            'rgba(255, 99, 132, 0.7)',   // Red
            'rgba(54, 162, 235, 0.7)',   // Blue
            'rgba(255, 206, 86, 0.7)',   // Yellow
            'rgba(75, 192, 192, 0.7)',   // Green
            'rgba(153, 102, 255, 0.7)',  // Purple
            'rgba(255, 159, 64, 0.7)',   // Orange
            'rgba(199, 199, 199, 0.7)',  // Grey
            'rgba(83, 102, 255, 0.7)',   // Indigo
        ];

        $borderColors = [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(199, 199, 199, 1)',
            'rgba(83, 102, 255, 1)',
        ];

        return [
            'datasets' => [
                [
                    'label' => 'Calories',
                    'data' => $data,
                    'backgroundColor' => array_slice($colors, 0, count($data)),
                    'borderColor' => array_slice($borderColors, 0, count($data)),
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => 'function(value) { return value + " kcal"; }',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) { return context.parsed.y + " kcal"; }',
                    ],
                ],
            ],
        ];
    }
}
