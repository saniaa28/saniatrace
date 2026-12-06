<?php

namespace App\Models;

use App\Http\Controllers\DashboardController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(fn () => DashboardController::clearCache());
        static::deleted(fn () => DashboardController::clearCache());
    }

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
     * Determine the primary transport mode (exclusively OCEAN / sea vessel freight).
     */
    public function getTransportModeAttribute(): string
    {
        return 'OCEAN';
    }

    /**
     * Get visual presentation details for ocean vessel transport.
     *
     * @return array{mode: string, label: string, badge: string, icon: string, vehicle_type: string, class: string, accent: string}
     */
    public function getTransportModeDetailsAttribute(): array
    {
        return [
            'mode' => 'OCEAN',
            'label' => 'Ocean Freight (Laut)',
            'badge' => 'Laut / Kapal',
            'icon' => '',
            'vehicle_type' => 'Container Vessel (Kapal Kontainer)',
            'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200 ring-indigo-600/20',
            'accent' => 'text-indigo-600',
        ];
    }
}
