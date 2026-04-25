<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Resources\PatientResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PatientController extends Controller
{
    public function profile(Request $request): PatientResource
    {
        return new PatientResource($request->user());
    }

    public function updateProfile(UpdateProfileRequest $request): PatientResource
    {
        $patient = $request->user();
        $patient->update($request->validated());

        return new PatientResource($patient->fresh());
    }

    public function progress(Request $request): JsonResponse
    {
        $patient = $request->user();

        return response()->json([
            'current' => [
                'weight' => $patient->weight ? (float) $patient->weight : null,
                'height' => $patient->height ? (float) $patient->height : null,
            ],
            'goal' => [
                'type' => $patient->goal_type,
                'target_weight' => $patient->target_weight ? (float) $patient->target_weight : null,
                'start_date' => $patient->goal_start_date?->format('Y-m-d'),
                'target_date' => $patient->goal_target_date?->format('Y-m-d'),
            ],
            'history' => $patient->getProgressData(),
        ]);
    }
}
