<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExceptionService
{
    /**
     * Explicit progression lifecycle for exceptions.
     */
    public const ALLOWED_STATUS_TRANSITIONS = [
        'OPEN' => ['INVESTIGATING', 'RESOLVED'],
        'INVESTIGATING' => ['RESOLVED'],
        'RESOLVED' => [],
    ];

    public function __construct(
        protected EtaService $etaService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Report and record an operational exception against a shipment.
     */
    public function reportException(Shipment $shipment, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor): ShipmentException {
            $detectedAt = ! empty($data['detected_at'])
                ? Carbon::parse($data['detected_at'])
                : now();

            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'type' => $data['type'],
                'severity' => $data['severity'],
                'status' => 'OPEN',
                'description' => $data['description'],
                'detected_at' => $detectedAt,
                'reported_by' => $actor->id,
            ]);

            // If ETA adjustment was specified alongside exception
            if (! empty($data['estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['estimated_arrival']);
                $shipment->save();
                $this->etaService->evaluateShipmentDelay($shipment);
            }

            // Append chronological exception event to tracking timeline
            $latestEvent = $shipment->trackingEvents()
                ->orderBy('event_timestamp', 'desc')
                ->orderBy('id', 'desc')
                ->first();

            $eventLocation = $data['location_name']
                ?? $latestEvent?->location_name
                ?? $shipment->originLocation->name;

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'EXCEPTION',
                'status' => $shipment->current_status,
                'event_timestamp' => $detectedAt,
                'location_name' => $eventLocation,
                'latitude' => $latestEvent?->latitude ?? $shipment->originLocation->latitude,
                'longitude' => $latestEvent?->longitude ?? $shipment->originLocation->longitude,
                'description' => "[{$exception->type} - {$exception->severity}] {$exception->description}",
                'created_by' => $actor->id,
            ]);

            $this->auditService->log(
                'exception.reported',
                $exception,
                null,
                $exception->toArray(),
                $actor
            );

            $this->notificationService->notifyUser(
                $shipment->customer_id,
                "Operational Exception Reported for {$shipment->shipment_number}",
                "A {$exception->severity} severity {$exception->type} was reported: {$exception->description}",
                $shipment->id
            );

            return $exception;
        });
    }

    /**
     * Update exception progression status with strict state machine validation.
     *
     * @throws ValidationException
     */
    public function updateExceptionStatus(
        ShipmentException $exception,
        string $newStatus,
        ?string $resolutionNotes,
        User $actor
    ): ShipmentException {
        return DB::transaction(function () use ($exception, $newStatus, $resolutionNotes, $actor): ShipmentException {
            $currentStatus = $exception->status;

            if ($currentStatus === $newStatus) {
                return $exception;
            }

            $allowed = self::ALLOWED_STATUS_TRANSITIONS[$currentStatus] ?? [];
            if (! in_array($newStatus, $allowed, true)) {
                $allowedList = $allowed !== [] ? implode(', ', $allowed) : 'None (Terminal)';

                throw ValidationException::withMessages([
                    'status' => "Invalid exception status transition from {$currentStatus} to {$newStatus}. Allowed next: {$allowedList}.",
                ]);
            }

            $oldValues = $exception->only(['status', 'resolved_at', 'description']);

            $exception->status = $newStatus;

            if ($newStatus === 'RESOLVED') {
                $exception->resolved_at = now();
            }

            if (! empty($resolutionNotes)) {
                $notePrefix = "\n[" . strtoupper($newStatus) . " Note (" . now()->format('Y-m-d H:i') . ")]: ";
                $exception->description .= $notePrefix . trim($resolutionNotes);
            }

            $exception->save();

            $this->auditService->log(
                $newStatus === 'RESOLVED' ? 'exception.resolved' : 'exception.status_updated',
                $exception,
                $oldValues,
                $exception->only(['status', 'resolved_at', 'description']),
                $actor
            );

            $shipment = $exception->shipment;
            $this->notificationService->notifyUser(
                $shipment->customer_id,
                "Exception Status Updated: {$exception->type}",
                "Exception on {$shipment->shipment_number} transitioned to {$newStatus}.",
                $shipment->id
            );

            return $exception;
        });
    }
}
