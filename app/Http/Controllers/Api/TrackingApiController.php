<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Resources\TrackingEventResource;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TrackingApiController extends Controller
{
    public function __construct(protected TrackingService $trackingService) {}

    /**
     * Retrieve chronological tracking milestones for a shipment.
     */
    public function index(Shipment $shipment): AnonymousResourceCollection
    {
        $this->authorize('view', $shipment);

        $events = $shipment->trackingEvents()
            ->orderBy('event_timestamp')
            ->orderBy('id')
            ->get();

        return TrackingEventResource::collection($events);
    }

    /**
     * Append a new chronological tracking event milestone to a shipment.
     */
    public function store(StoreTrackingEventRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('create', TrackingEvent::class);

        $event = $this->trackingService->addTrackingEvent(
            $shipment,
            $request->validated(),
            $request->user()
        );

        return (new TrackingEventResource($event))
            ->response()
            ->setStatusCode(201);
    }
}
