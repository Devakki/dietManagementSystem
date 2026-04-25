<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $patient = $request->user();

        $payments = $patient->payments()
            ->orderBy('payment_date', 'desc')
            ->paginate(15);

        return PaymentResource::collection($payments);
    }

    public function show(Request $request, int $id): PaymentResource
    {
        $patient = $request->user();

        $payment = $patient->payments()->findOrFail($id);

        return new PaymentResource($payment);
    }
}
