<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'description_gujarati' => $this->description_gujarati,
            'calories' => $this->calories,
            'serving_size' => $this->serving_size,
            'meal_category' => [
                'id' => $this->mealCategory?->id,
                'name' => $this->mealCategory?->name,
            ],
            'pivot_data' => $this->when(isset($this->pivot), [
                'is_alternate' => $this->pivot?->is_alternate,
                'sort_order' => $this->pivot?->sort_order,
                'custom_description' => $this->pivot?->custom_description,
                'custom_calories' => $this->pivot?->custom_calories,
                'notes' => $this->pivot?->notes,
            ]),
        ];
    }
}
