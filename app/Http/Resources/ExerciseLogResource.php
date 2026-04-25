<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExerciseLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'exercise_type' => $this->exercise_type,
            'duration_minutes' => $this->duration_minutes,
            'calories_burned' => $this->calories_burned,
            'exercise_date' => $this->exercise_date?->format('Y-m-d'),
            'exercise_time' => $this->exercise_time?->format('H:i'),
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
