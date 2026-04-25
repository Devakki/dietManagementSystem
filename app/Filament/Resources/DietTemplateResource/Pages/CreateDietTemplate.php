<?php

namespace App\Filament\Resources\DietTemplateResource\Pages;

use App\Filament\Resources\DietTemplateResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDietTemplate extends CreateRecord
{
    protected static string $resource = DietTemplateResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Calculate total calories
        $totalCalories = 0;
        foreach ($data['meals'] ?? [] as $meal) {
            if (isset($meal['recipe_calories'])) {
                $totalCalories += (int) $meal['recipe_calories'];
            }
        }
        $data['total_calories'] = $totalCalories;

        return $data;
    }

    protected function afterCreate(): void
    {
        $template = $this->record;
        $data = $this->form->getState();

        // Attach recipes to template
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
