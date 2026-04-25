<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DietPlanResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DietPlanController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $patient = $request->user();

        $dietPlans = $patient->dietPlans()
            ->with(['recipes.mealCategory'])
            ->when($request->has('active'), function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('plan_date', 'desc')
            ->paginate(10);

        return DietPlanResource::collection($dietPlans);
    }

    public function show(Request $request, int $id): DietPlanResource
    {
        $patient = $request->user();

        $dietPlan = $patient->dietPlans()
            ->with(['recipes.mealCategory'])
            ->findOrFail($id);

        return new DietPlanResource($dietPlan);
    }

    public function active(Request $request): DietPlanResource
    {
        $patient = $request->user();

        $activePlan = $patient->dietPlans()
            ->with(['recipes.mealCategory'])
            ->where('is_active', true)
            ->latest('plan_date')
            ->firstOrFail();

        return new DietPlanResource($activePlan);
    }
}
