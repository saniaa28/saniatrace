<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    public const STATUSES = [
        'CREATED',
        'BOOKED',
        'PICKED_UP',
        'IN_TRANSIT',
        'DELIVERED',
        'CANCELLED',
    ];

    protected $fillable = [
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

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'volume_cbm' => 'decimal:2',
            'expected_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'is_delayed' => 'boolean',
            'delay_hours' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function originLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class);
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Determine the primary transport mode (OCEAN, AIR, LAND).
     */
    public function getTransportModeAttribute(): string
    {
        $carrierCode = strtoupper((string) ($this->carrier?->code ?? ''));
        $carrierName = strtolower((string) ($this->carrier?->name ?? ''));
        $originType = strtoupper((string) ($this->originLocation?->type ?? ''));
        $destType = strtoupper((string) ($this->destinationLocation?->type ?? ''));

        if ($originType === 'AIRPORT' || $destType === 'AIRPORT' || str_contains($carrierName, 'air') || str_contains($carrierName, 'dhl') || $carrierCode === 'DHLG') {
            return 'AIR';
        }

        if ($originType === 'PORT' || $destType === 'PORT' || in_array($carrierCode, ['MAEU', 'MSCU', 'CMDU', 'HLCU', 'EGLV'], true) || str_contains($carrierName, 'line') || str_contains($carrierName, 'shipping')) {
            return 'OCEAN';
        }

        if ($originType === 'WAREHOUSE' || $destType === 'WAREHOUSE' || $originType === 'CITY' || $destType === 'CITY') {
            return 'LAND';
        }

        return 'OCEAN';
    }

    /**
     * Get visual presentation details for the transport mode.
     *
     * @return array{mode: string, label: string, badge: string, icon: string, vehicle_type: string, class: string, accent: string}
     */
    public function getTransportModeDetailsAttribute(): array
    {
        return match ($this->transport_mode) {
            'AIR' => [
                'mode' => 'AIR',
                'label' => 'Air Freight (Udara)',
                'badge' => 'Udara / Air',
                'icon' => '✈️',
                'vehicle_type' => 'Cargo Aircraft / Flight',
                'class' => 'bg-sky-50 text-sky-700 border-sky-200 ring-sky-600/20',
                'accent' => 'text-sky-600',
            ],
            'LAND' => [
                'mode' => 'LAND',
                'label' => 'Road / Land Freight (Darat)',
                'badge' => 'Darat / Land',
                'icon' => '🚛',
                'vehicle_type' => 'Haulage Truck / Inland Transfer',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200 ring-amber-600/20',
                'accent' => 'text-amber-600',
            ],
            default => [
                'mode' => 'OCEAN',
                'label' => 'Ocean Freight (Laut)',
                'badge' => 'Laut / Sea',
                'icon' => '🚢',
                'vehicle_type' => 'Container Vessel',
                'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200 ring-indigo-600/20',
                'accent' => 'text-indigo-600',
            ],
        };
    }
}
