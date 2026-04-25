<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeetingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'meeting_number' => $this->meeting_number,
            'meeting_date' => $this->meeting_date?->toISOString(),
            'status' => $this->status,
            'weight' => $this->weight ? (float) $this->weight : null,
            'height' => $this->height ? (float) $this->height : null,
            'notes' => [
                'difficulties' => $this->difficulties,
                'changes_needed' => $this->changes_needed,
                'weakness_notes' => $this->weakness_notes,
                'general_notes' => $this->general_notes,
            ],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
