<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MeetingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MeetingController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $patient = $request->user();

        $meetings = $patient->meetings()
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('meeting_date', 'desc')
            ->paginate(15);

        return MeetingResource::collection($meetings);
    }

    public function upcoming(Request $request): AnonymousResourceCollection
    {
        $patient = $request->user();

        $upcomingMeetings = $patient->meetings()
            ->where('status', 'scheduled')
            ->where('meeting_date', '>=', now())
            ->orderBy('meeting_date', 'asc')
            ->get();

        return MeetingResource::collection($upcomingMeetings);
    }

    public function show(Request $request, int $id): MeetingResource
    {
        $patient = $request->user();

        $meeting = $patient->meetings()->findOrFail($id);

        return new MeetingResource($meeting);
    }
}
