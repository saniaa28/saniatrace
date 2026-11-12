<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected EtaService $etaService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Add an append-only milestone tracking event to a shipment with chronological validation.
     *
     * @throws ValidationException
     */
    public function addTrackingEvent(Shipment $shipment, array $data, User $actor): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor): TrackingEvent {
            $eventTimestamp = Carbon::parse($data['event_timestamp'] ?? now());

            // Append-only chronological validation
            $latestEvent = $shipment->trackingEvents()
                ->orderBy('event_timestamp', 'desc')
                ->orderBy('id', 'desc')
                ->first();

            if ($latestEvent && $eventTimestamp->lt($latestEvent->event_timestamp)) {
                throw ValidationException::withMessages([
                    'event_timestamp' => 'Event timestamp (' . $eventTimestamp->format('Y-m-d H:i') . ') cannot be earlier than the latest recorded milestone event (' . $latestEvent->event_timestamp->format('Y-m-d H:i') . ').',
                ]);
            }

            // Status transition handling
            $newStatus = $data['status'] ?? null;
            if ($newStatus && $newStatus !== $shipment->current_status) {
                $this->shipmentService->validateStatusTransition(
                    $shipment->current_status,
                    $newStatus,
                    $actor->isAdmin(),
                    $actor
                );

                $shipment->current_status = $newStatus;
            }

            // ETA update handling
            if (! empty($data['estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['estimated_arrival']);
            }

            $shipment->save();
            $this->etaService->evaluateShipmentDelay($shipment);

            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $data['event_type'] ?? ($newStatus ? "STATUS_{$newStatus}" : 'MILESTONE_CHECKPOINT'),
                'status' => $newStatus ?? $shipment->current_status,
                'event_timestamp' => $eventTimestamp,
                'location_name' => $data['location_name'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'] ?? null,
                'created_by' => $actor->id,
            ]);

            $this->auditService->log(
                'tracking_event.created',
                $event,
                null,
                $event->toArray(),
                $actor
            );

            $statusText = $newStatus ? " (Status updated to {$newStatus})" : '';
            $this->notificationService->notifyUser(
                $shipment->customer_id,
                "New Tracking Milestone for {$shipment->shipment_number}",
                "Checkpoint at {$event->location_name} logged by {$actor->name}{$statusText}.",
                $shipment->id
            );

            return $event;
        });
    }
}
