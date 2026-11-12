<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    /**
     * Explicit finite state machine transitions for shipment lifecycle.
     */
    public const ALLOWED_TRANSITIONS = [
        'CREATED' => ['BOOKED'],
        'BOOKED' => ['PICKED_UP'],
        'PICKED_UP' => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED'],
        'DELIVERED' => [],
        'CANCELLED' => [],
    ];

    public function __construct(
        protected AuditService $auditService,
        protected NotificationService $notificationService,
        protected EtaService $etaService
    ) {}

    /**
     * Validate whether transitioning from $currentStatus to $newStatus is permitted.
     *
     * @throws ValidationException
     */
    public function validateStatusTransition(
        string $currentStatus,
        string $newStatus,
        bool $adminOverride = false,
        ?User $actor = null
    ): void {
        if ($currentStatus === $newStatus) {
            return;
        }

        if (! in_array($newStatus, Shipment::STATUSES, true)) {
            throw ValidationException::withMessages([
                'current_status' => "Unknown shipment status: {$newStatus}.",
            ]);
        }

        if ($currentStatus === 'DELIVERED') {
            if ($adminOverride && $actor?->isAdmin()) {
                return;
            }

            throw ValidationException::withMessages([
                'current_status' => 'Cannot change terminal DELIVERED status without explicit Admin Override.',
            ]);
        }

        $allowed = self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];

        if (! in_array($newStatus, $allowed, true)) {
            $allowedText = $allowed !== [] ? implode(', ', $allowed) : 'none';

            throw ValidationException::withMessages([
                'current_status' => "Invalid status transition from {$currentStatus} to {$newStatus}. Allowed next status: {$allowedText}.",
            ]);
        }
    }

    /**
     * Return allowed next statuses for UI presentation.
     *
     * @return list<string>
     */
    public function getAllowedNextStatuses(Shipment $shipment, ?User $actor = null): array
    {
        if ($shipment->current_status === 'DELIVERED' && $actor?->isAdmin()) {
            return array_values(array_diff(Shipment::STATUSES, ['DELIVERED']));
        }

        return self::ALLOWED_TRANSITIONS[$shipment->current_status] ?? [];
    }

    /**
     * Create a new shipment, its cargo items, initial tracking event, audit log, and customer notification.
     */
    public function createShipment(array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($data, $actor): Shipment {
            $shipment = Shipment::create([
                'shipment_number' => $this->generateUniqueShipmentNumber(),
                'customer_id' => $data['customer_id'],
                'carrier_id' => $data['carrier_id'],
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'cargo_type' => $data['cargo_type'],
                'weight_kg' => $data['weight_kg'],
                'volume_cbm' => $data['volume_cbm'],
                'expected_departure' => $data['expected_departure'],
                'expected_arrival' => $data['expected_arrival'],
                'estimated_arrival' => $data['estimated_arrival'],
                'current_status' => 'CREATED',
                'is_delayed' => false,
                'delay_hours' => 0,
            ]);

            $this->syncItems($shipment, $data['items'] ?? []);

            $this->etaService->evaluateShipmentDelay($shipment);

            $origin = Location::findOrFail($shipment->origin_location_id);

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'ORDER_CREATED',
                'status' => 'CREATED',
                'event_timestamp' => now(),
                'location_name' => $origin->name,
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'description' => 'Shipment order registered in CargoTrace.',
                'created_by' => $actor->id,
            ]);

            $this->auditService->log(
                'shipment.created',
                $shipment,
                null,
                $shipment->fresh()->only($this->auditableFields()),
                $actor
            );

            $this->notificationService->notifyUser(
                $shipment->customer_id,
                "Shipment {$shipment->shipment_number} Created",
                "Your shipment {$shipment->shipment_number} has been created and is scheduled for departure from {$origin->name}.",
                $shipment->id
            );

            return $shipment->fresh([
                'customer',
                'carrier',
                'originLocation',
                'destinationLocation',
                'items',
                'trackingEvents.creator',
            ]);
        });
    }

    /**
     * Update shipment details, sync items, validate status transitions, append tracking events, and audit.
     */
    public function updateShipment(
        Shipment $shipment,
        array $data,
        User $actor,
        bool $adminOverride = false
    ): Shipment {
        return DB::transaction(function () use ($shipment, $data, $actor, $adminOverride): Shipment {
            $oldStatus = $shipment->current_status;
            $newStatus = $data['current_status'] ?? $oldStatus;

            if ($newStatus !== $oldStatus) {
                $this->validateStatusTransition($oldStatus, $newStatus, $adminOverride, $actor);
            }

            $oldValues = $shipment->only($this->auditableFields());

            $shipment->update([
                'customer_id' => $data['customer_id'],
                'carrier_id' => $data['carrier_id'],
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'cargo_type' => $data['cargo_type'],
                'weight_kg' => $data['weight_kg'],
                'volume_cbm' => $data['volume_cbm'],
                'expected_departure' => $data['expected_departure'],
                'expected_arrival' => $data['expected_arrival'],
                'estimated_arrival' => $data['estimated_arrival'],
                'current_status' => $newStatus,
                'is_delayed' => (bool) ($data['is_delayed'] ?? $shipment->is_delayed),
                'delay_hours' => $data['delay_hours'] ?? $shipment->delay_hours,
                'delay_severity' => $data['delay_severity'] ?? $shipment->delay_severity,
                'delay_reason' => $data['delay_reason'] ?? $shipment->delay_reason,
            ]);

            if (array_key_exists('items', $data)) {
                $this->syncItems($shipment, $data['items']);
            }

            $shipment->refresh();
            $this->etaService->evaluateShipmentDelay($shipment);

            if ($newStatus !== $oldStatus) {
                $eventLocation = $newStatus === 'DELIVERED'
                    ? $shipment->destinationLocation
                    : $shipment->originLocation;

                $statusNote = trim((string) ($data['status_description'] ?? ''));
                $description = $statusNote !== ''
                    ? $statusNote
                    : "Shipment status transitioned from {$oldStatus} to {$newStatus}.";

                if ($oldStatus === 'DELIVERED' && $adminOverride) {
                    $description = "[Admin Override] {$description}";
                }

                TrackingEvent::create([
                    'shipment_id' => $shipment->id,
                    'event_type' => "STATUS_{$newStatus}",
                    'status' => $newStatus,
                    'event_timestamp' => now(),
                    'location_name' => $eventLocation->name,
                    'latitude' => $eventLocation->latitude,
                    'longitude' => $eventLocation->longitude,
                    'description' => $description,
                    'created_by' => $actor->id,
                ]);

                $this->notificationService->notifyUser(
                    $shipment->customer_id,
                    "Shipment {$shipment->shipment_number} Status Updated",
                    "Your shipment {$shipment->shipment_number} status is now {$newStatus}.",
                    $shipment->id
                );
            } else {
                $this->notificationService->notifyUser(
                    $shipment->customer_id,
                    "Shipment {$shipment->shipment_number} Details Updated",
                    "Details for your shipment {$shipment->shipment_number} were updated by operations.",
                    $shipment->id
                );
            }

            $action = ($newStatus !== $oldStatus && $oldStatus === 'DELIVERED' && $adminOverride)
                ? 'shipment.admin_override'
                : 'shipment.updated';

            $this->auditService->log(
                $action,
                $shipment,
                $oldValues,
                $shipment->only($this->auditableFields()),
                $actor
            );

            return $shipment->fresh([
                'customer',
                'carrier',
                'originLocation',
                'destinationLocation',
                'items',
                'trackingEvents.creator',
            ]);
        });
    }

    /**
     * Delete a shipment and record an audit log entry.
     */
    public function deleteShipment(Shipment $shipment, User $actor): void
    {
        DB::transaction(function () use ($shipment, $actor): void {
            $snapshot = $shipment->only($this->auditableFields());
            $this->auditService->log('shipment.deleted', $shipment, $snapshot, null, $actor);
            $shipment->delete();
        });
    }

    protected function syncItems(Shipment $shipment, array $items): void
    {
        $shipment->items()->delete();

        foreach ($items as $item) {
            ShipmentItem::create([
                'shipment_id' => $shipment->id,
                'description' => $item['description'],
                'quantity' => (int) $item['quantity'],
                'unit' => $item['unit'],
                'weight_kg' => $item['weight_kg'],
            ]);
        }
    }

    protected function generateUniqueShipmentNumber(): string
    {
        $year = now()->format('Y');

        do {
            $suffix = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $number = "CT-{$year}-{$suffix}";
        } while (Shipment::where('shipment_number', $number)->exists());

        return $number;
    }

    /**
     * @return list<string>
     */
    protected function auditableFields(): array
    {
        return [
            'shipment_number',
            'customer_id',
            'carrier_id',
            'origin_location_id',
            'destination_location_id',
            'cargo_type',
            'weight_kg',
            'volume_cbm',
            'expected_departure',
            'expected_arrival',
            'estimated_arrival',
            'current_status',
            'is_delayed',
            'delay_hours',
            'delay_severity',
            'delay_reason',
        ];
    }
}
