<?php

namespace App\Filament\Resources\DietTemplateResource\Pages;

use App\Filament\Resources\DietTemplateResource;
use App\Models\Recipe;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDietTemplate extends EditRecord
{
    protected static string $resource = DietTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load meals from pivot table
        $template = $this->record;
        $meals = [];
        $recipesBySortOrder = $template->recipes->groupBy('pivot.sort_order');

        foreach ($recipesBySortOrder as $sortOrder => $recipes) {
            $mainRecipe = $recipes->where('pivot.is_alternate', false)->first();

            if ($mainRecipe) {
                $mealData = [
                    'meal_category_id' => $mainRecipe->pivot->meal_category_id,
                    'recipe_id' => $mainRecipe->id,
                    'recipe_description' => $mainRecipe->pivot->custom_description ?? $mainRecipe->description,
                    'recipe_calories' => $mainRecipe->pivot->custom_calories ?? $mainRecipe->calories,
                    'notes' => $mainRecipe->pivot->notes,
                    'alternates' => [],
                ];

                $alternates = $recipes->where('pivot.is_alternate', true);
                foreach ($alternates as $altRecipe) {
                    $mealData['alternates'][] = [
                        'alternate_recipe_id' => $altRecipe->id,
                        'alternate_calories' => $altRecipe->pivot->custom_calories ?? $altRecipe->calories,
                        'alternate_description' => $altRecipe->pivot->custom_description ?? $altRecipe->description,
                    ];
                }

                $meals[] = $mealData;
            }
        }

        $data['meals'] = $meals;
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $totalCalories = 0;
        foreach ($data['meals'] ?? [] as $meal) {
            if (isset($meal['recipe_calories'])) {
                $totalCalories += (int) $meal['recipe_calories'];
            }
        }
        $data['total_calories'] = $totalCalories;

        return $data;
    }

    protected function afterSave(): void
    {
        $template = $this->record;
        $data = $this->form->getState();

        // Detach all and re-attach
        $template->recipes()->detach();

        $sortOrder = 0;
        foreach ($data['meals'] ?? [] as $meal) {
            if (!empty($meal['recipe_id'])) {
                $template->recipes()->attach($meal['recipe_id'], [
                    'meal_category_id' => $meal['meal_category_id'],
                    'sort_order' => $sortOrder,
                    'is_alternate' => false,
                    'notes' => $meal['notes'] ?? null,
                    'custom_description' => $meal['recipe_description'] ?? null,
                    'custom_calories' => $meal['recipe_calories'] ?? null,
                ]);

                if (!empty($meal['alternates'])) {
                    foreach ($meal['alternates'] as $alternate) {
                        if (!empty($alternate['alternate_recipe_id'])) {
                            $template->recipes()->attach($alternate['alternate_recipe_id'], [
                                'meal_category_id' => $meal['meal_category_id'],
                                'sort_order' => $sortOrder,
                                'is_alternate' => true,
                                'notes' => 'Alternate option',
                                'custom_description' => $alternate['alternate_description'] ?? null,
                                'custom_calories' => $alternate['alternate_calories'] ?? null,
                            ]);
                        }
                    }
                }
                $sortOrder++;
            }
        }
    }
}
