<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreExerciseLogRequest;
use App\Http\Resources\ExerciseLogResource;
use App\Models\ExerciseLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class ExerciseLogController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $patient = $request->user();

        $logs = $patient->exerciseLogs()
            ->when($request->date, function ($query, $date) {
                $query->whereDate('exercise_date', $date);
            })
            ->orderBy('exercise_date', 'desc')
            ->orderBy('exercise_time', 'desc')
            ->paginate(20);

        return ExerciseLogResource::collection($logs);
    }

    public function store(StoreExerciseLogRequest $request): ExerciseLogResource
    {
        $patient = $request->user();

        $log = $patient->exerciseLogs()->create($request->validated());

        return new ExerciseLogResource($log);
    }

    public function show(Request $request, int $id): ExerciseLogResource
    {
        $patient = $request->user();

        $log = $patient->exerciseLogs()->findOrFail($id);

        return new ExerciseLogResource($log);
    }

    public function update(StoreExerciseLogRequest $request, int $id): ExerciseLogResource
    {
        $patient = $request->user();

        $log = $patient->exerciseLogs()->findOrFail($id);
        $log->update($request->validated());

        return new ExerciseLogResource($log);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $patient = $request->user();

        $log = $patient->exerciseLogs()->findOrFail($id);
        $log->delete();

        return response()->json([
            'message' => 'Exercise log deleted successfully',
        ]);
    }
}
