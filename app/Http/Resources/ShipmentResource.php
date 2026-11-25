<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_number' => $this->shipment_number,
            'customer_id' => $this->customer_id,
            'carrier_id' => $this->carrier_id,
            'origin_location_id' => $this->origin_location_id,
            'destination_location_id' => $this->destination_location_id,
            'cargo_type' => $this->cargo_type,
            'transport_mode' => $this->transport_mode,
            'transport_mode_details' => $this->transport_mode_details,
            'weight_kg' => (float) $this->weight_kg,
            'volume_cbm' => (float) $this->volume_cbm,
            'expected_departure' => $this->expected_departure?->toIso8601String(),
            'expected_arrival' => $this->expected_arrival?->toIso8601String(),
            'estimated_arrival' => $this->estimated_arrival?->toIso8601String(),
            'current_status' => $this->current_status,
            'is_delayed' => (bool) $this->is_delayed,
            'delay_hours' => (float) $this->delay_hours,
            'delay_severity' => $this->delay_severity,
            'delay_reason' => $this->delay_reason,
            'customer' => new UserResource($this->whenLoaded('customer')),
            'carrier' => new CarrierResource($this->whenLoaded('carrier')),
            'origin' => new LocationResource($this->whenLoaded('originLocation')),
            'destination' => new LocationResource($this->whenLoaded('destinationLocation')),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'weight_kg' => (float) $item->weight_kg,
            ])),
            'tracking_events' => TrackingEventResource::collection($this->whenLoaded('trackingEvents')),
            'exceptions' => ShipmentExceptionResource::collection($this->whenLoaded('exceptions')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
