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

        // 1. Air Freight Check
        if (
            $originType === 'AIRPORT' ||
            $destType === 'AIRPORT' ||
            in_array($carrierCode, ['DHLG', 'GIAC', 'LION'], true) ||
            str_contains($carrierName, 'air') ||
            str_contains($carrierName, 'flight') ||
            str_contains($carrierName, 'dhl')
        ) {
            return 'AIR';
        }

        // 2. Land / Road & Rail Freight Check
        // Explicit land/rail carrier codes or keywords, or inland trips to/from warehouse / dry port / rail hub
        if (
            in_array($carrierCode, ['DBSK', 'KALOG', 'POSI'], true) ||
            str_contains($carrierName, 'rail') ||
            str_contains($carrierName, 'truck') ||
            str_contains($carrierName, 'kereta') ||
            str_contains($carrierName, 'haulage') ||
            str_contains($carrierName, 'darat') ||
            str_contains($carrierName, 'schenker') ||
            ($originType === 'WAREHOUSE' && $destType === 'WAREHOUSE') ||
            (($originType === 'WAREHOUSE' || $destType === 'WAREHOUSE' || $originType === 'CITY' || $destType === 'CITY') &&
                !in_array($carrierCode, ['MAEU', 'MSCU', 'CMDU', 'HLCU', 'EGLV', 'PLNI', 'SMDR', 'SPIL'], true) &&
                !str_contains($carrierName, 'line') &&
                !str_contains($carrierName, 'shipping') &&
                !str_contains($carrierName, 'samudera') &&
                !str_contains($carrierName, 'pelni') &&
                !str_contains($carrierName, 'spil'))
        ) {
            return 'LAND';
        }

        // 3. Ocean Freight
        return 'OCEAN';
    }

    /**
     * Get visual presentation details for the transport mode.
     *
     * @return array{mode: string, label: string, badge: string, icon: string, vehicle_type: string, class: string, accent: string}
     */
    public function getTransportModeDetailsAttribute(): array
    {
        if ($this->transport_mode === 'AIR') {
            return [
                'mode' => 'AIR',
                'label' => 'Air Freight (Udara)',
                'badge' => 'Udara / Air',
                'icon' => '',
                'vehicle_type' => 'Cargo Aircraft / Flight',
                'class' => 'bg-sky-50 text-sky-700 border-sky-200 ring-sky-600/20',
                'accent' => 'text-sky-600',
            ];
        }

        if ($this->transport_mode === 'LAND') {
            $carrierCode = strtoupper((string) ($this->carrier?->code ?? ''));
            $carrierName = strtolower((string) ($this->carrier?->name ?? ''));
            $isRail = in_array($carrierCode, ['KALOG'], true)
                || str_contains($carrierName, 'rail')
                || str_contains($carrierName, 'kereta');

            return [
                'mode' => 'LAND',
                'label' => $isRail ? 'Rail Freight (Kereta Logistik)' : 'Road Freight (Truk Kontainer)',
                'badge' => $isRail ? 'Darat / Kereta' : 'Darat / Truk',
                'icon' => '',
                'vehicle_type' => $isRail ? 'Freight Train / Container Rail' : 'Prime Mover Container Truck',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200 ring-amber-600/20',
                'accent' => 'text-amber-600',
            ];
        }

        return [
            'mode' => 'OCEAN',
            'label' => 'Ocean Freight (Laut)',
            'badge' => 'Laut / Sea',
            'icon' => '',
            'vehicle_type' => 'Container Vessel',
            'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200 ring-indigo-600/20',
            'accent' => 'text-indigo-600',
        ];
    }
}
