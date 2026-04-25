<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DietPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'plan_name' => $this->plan_name,
            'plan_date' => $this->plan_date?->format('Y-m-d'),
            'language' => $this->language,
            'patient_weight' => $this->patient_weight ? (float) $this->patient_weight : null,
            'total_calories' => $this->total_calories,
            'notes' => $this->notes,
            'is_active' => $this->is_active,
            'recipes_by_category' => $this->when(
                $this->relationLoaded('recipes'),
                function() {
                    return $this->recipesByCategory()->map(function($recipes, $category) {
                        return [
                            'category' => $category,
                            'recipes' => RecipeResource::collection($recipes),
                        ];
                    })->values();
                }
            ),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
