<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrackingEventRequest;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Services\TrackingService;
use Illuminate\Http\RedirectResponse;

class TrackingEventController extends Controller
{
    public function __construct(protected TrackingService $trackingService) {}

    public function store(StoreTrackingEventRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('create', TrackingEvent::class);

        $event = $this->trackingService->addTrackingEvent(
            $shipment,
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Milestone event '{$event->event_type}' recorded successfully at {$event->location_name}.");
    }
}
