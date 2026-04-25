<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'gender' => $this->gender,
            'mobile_number' => $this->mobile_number,
            'age' => $this->age,
            'weight' => $this->weight ? (float) $this->weight : null,
            'height' => $this->height ? (float) $this->height : null,
            'remaining_visits' => $this->remaining_visits,
            'goal' => [
                'type' => $this->goal_type,
                'target_weight' => $this->target_weight ? (float) $this->target_weight : null,
                'health_goal' => $this->health_goal,
                'start_date' => $this->goal_start_date?->format('Y-m-d'),
                'target_date' => $this->goal_target_date?->format('Y-m-d'),
            ],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
