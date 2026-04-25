<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePatientQueryRequest;
use App\Http\Resources\PatientQueryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientQueryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $patient = $request->user();

        $queries = $patient->queries()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return PatientQueryResource::collection($queries);
    }

    public function store(StorePatientQueryRequest $request): PatientQueryResource
    {
        $patient = $request->user();

        $query = $patient->queries()->create([
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return new PatientQueryResource($query);
    }

    public function show(Request $request, int $id): PatientQueryResource
    {
        $patient = $request->user();

        $query = $patient->queries()->findOrFail($id);

        return new PatientQueryResource($query);
    }
}
