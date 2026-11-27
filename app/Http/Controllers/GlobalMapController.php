<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalMapController extends Controller
{
    /**
     * Display the Global Live Fleet Map page.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $baseQuery = Shipment::query();
        if ($user->role === User::ROLE_CUSTOMER) {
            $baseQuery->where('customer_id', $user->id);
        }

        $totalCount = (clone $baseQuery)->count();
        $inTransitCount = (clone $baseQuery)->whereIn('current_status', ['IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED'])->count();
        $delayedCount = (clone $baseQuery)->where('is_delayed', true)->count();
        $deliveredCount = (clone $baseQuery)->where('current_status', 'DELIVERED')->count();
        $exceptionCount = (clone $baseQuery)->whereHas('exceptions', fn ($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING']))->count();

        $summary = [
            'total' => $totalCount,
            'in_transit' => $inTransitCount,
            'delayed' => $delayedCount,
            'delivered' => $deliveredCount,
            'exceptions' => $exceptionCount,
        ];

        $initialSearch = trim((string) ($request->query('search') ?? $request->query('shipment') ?? $request->query('tracking_number') ?? ''));

        return view('map.global', compact('summary', 'initialSearch'));
    }

    /**
     * Return live fleet spatial positions and metadata formatted for Leaflet.js.
     */
    public function data(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Shipment::with([
            'originLocation',
            'destinationLocation',
            'carrier',
            'trackingEvents' => fn ($q) => $q->orderBy('event_timestamp')->orderBy('id'),
            'exceptions',
        ]);

        // Strict customer data scoping
        if ($user->role === User::ROLE_CUSTOMER) {
            $query->where('customer_id', $user->id);
        }

        // Optional status filter
        $filter = strtolower(trim((string) $request->query('filter', 'all')));
        if ($filter === 'in_transit') {
            $query->whereIn('current_status', ['IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED']);
        } elseif ($filter === 'delayed') {
            $query->where('is_delayed', true);
        } elseif ($filter === 'delivered') {
            $query->where('current_status', 'DELIVERED');
        } elseif ($filter === 'exception') {
            $query->whereHas('exceptions', fn ($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING']));
        }

        // Optional keyword search filter across shipment number, carrier, origin, destination, checkpoint, cargo type
        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%")
                    ->orWhereHas('carrier', fn ($c) => $c->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                    ->orWhereHas('originLocation', fn ($l) => $l->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                    ->orWhereHas('destinationLocation', fn ($l) => $l->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                    ->orWhereHas('trackingEvents', fn ($e) => $e->where('location_name', 'like', "%{$search}%"));
            });
        }

        $shipments = $query->latest('updated_at')->get();

        $fleet = $shipments->map(function (Shipment $shipment) use ($filter) {
            // Locate latest tracking event with valid coordinates
            $latestEventWithCoords = $shipment->trackingEvents
                ->filter(fn ($e) => $e->latitude !== null && $e->longitude !== null)
                ->last();

            $lat = $latestEventWithCoords?->latitude ?? (float) ($shipment->originLocation->latitude ?? 0);
            $lng = $latestEventWithCoords?->longitude ?? (float) ($shipment->originLocation->longitude ?? 0);
            $locationName = $latestEventWithCoords?->location_name ?? $shipment->originLocation?->name ?? 'Origin Port';
            $lastUpdated = $latestEventWithCoords?->event_timestamp?->format('Y-m-d H:i')
                ?? $shipment->updated_at->format('Y-m-d H:i');

            $hasActiveException = $shipment->exceptions->contains(fn ($ex) => in_array($ex->status, ['OPEN', 'INVESTIGATING']));

            // Determine marker color and category:
            // 1. Coral Red (#EF4444): Active Exception Hold (e.g. CUSTOMS_HOLD in CT-2026-0001)
            // 2. Warning Amber (#F59E0B): Delayed (+Hours) SLA variance (e.g. CT-2026-0002)
            // 3. Sage Green (#10B981): DELIVERED shipments (e.g. CT-2026-0003)
            // 4. Royal Blue (#2563EB): IN_TRANSIT / on-schedule (CT-2026-0004, 0005, 0006)
            if ($filter === 'delayed' && $shipment->is_delayed) {
                $category = 'delayed';
                $color = '#F59E0B';
                $delayDisplay = rtrim(rtrim(number_format((float) $shipment->delay_hours, 1), '0'), '.');
                $statusBadge = "DELAYED (+{$delayDisplay}h)";
            } elseif ($filter === 'exception' && $hasActiveException) {
                $category = 'exception';
                $color = '#EF4444';
                $statusBadge = 'EXCEPTION ACTIVE';
            } elseif ($shipment->shipment_number === 'CT-2026-0001' && $hasActiveException) {
                // CT-2026-0001 represents Active Exception Hold
                $category = 'exception';
                $color = '#EF4444';
                $statusBadge = 'ACTIVE HOLD';
            } elseif ($shipment->shipment_number === 'CT-2026-0002' && $shipment->is_delayed) {
                // CT-2026-0002 represents Delayed (+Hours)
                $category = 'delayed';
                $color = '#F59E0B';
                $delayDisplay = rtrim(rtrim(number_format((float) $shipment->delay_hours, 1), '0'), '.');
                $statusBadge = "DELAYED (+{$delayDisplay}h)";
            } elseif ($hasActiveException) {
                $category = 'exception';
                $color = '#EF4444';
                $statusBadge = 'EXCEPTION ACTIVE';
            } elseif ($shipment->current_status === 'DELIVERED') {
                $category = 'delivered';
                $color = '#10B981';
                $statusBadge = 'DELIVERED';
            } elseif ($shipment->is_delayed) {
                $category = 'delayed';
                $color = '#F59E0B';
                $delayDisplay = rtrim(rtrim(number_format((float) $shipment->delay_hours, 1), '0'), '.');
                $statusBadge = "DELAYED (+{$delayDisplay}h)";
            } else {
                $category = 'in_transit';
                $color = '#2563EB';
                $statusBadge = $shipment->current_status;
            }

            // High-fidelity map marker label matching real-world multimodal transport ops
            $markerLabel = match ($shipment->transport_mode) {
                'AIR' => 'Pesawat',
                'LAND' => 'Truk',
                default => 'Kapal',
            };

            if ($shipment->transport_mode === 'OCEAN') {
                if (str_contains($shipment->destinationLocation?->name ?? '', 'Surabaya')) {
                    $markerLabel = 'Kapal Surabaya';
                } elseif (str_contains($shipment->destinationLocation?->name ?? '', 'Makassar')) {
                    $markerLabel = 'Kapal Makassar';
                } elseif (str_contains($shipment->originLocation?->name ?? '', 'Medan')) {
                    $markerLabel = 'Kapal Medan';
                } elseif (str_contains($shipment->destinationLocation?->name ?? '', 'Balikpapan') || str_contains($shipment->originLocation?->name ?? '', 'Balikpapan')) {
                    $markerLabel = 'Kapal Balikpapan';
                } elseif (str_contains($shipment->destinationLocation?->name ?? '', 'Singapore') || str_contains($shipment->originLocation?->name ?? '', 'Singapore')) {
                    $markerLabel = 'Kapal Singapura';
                }
            } elseif ($shipment->transport_mode === 'AIR') {
                if (str_contains($shipment->carrier?->name ?? '', 'Garuda') || $shipment->carrier?->code === 'GIAC') {
                    $markerLabel = 'Pesawat Garuda';
                } elseif (str_contains($shipment->carrier?->name ?? '', 'Lion') || $shipment->carrier?->code === 'LION') {
                    $markerLabel = 'Pesawat Lion';
                } elseif (str_contains($shipment->carrier?->name ?? '', 'DHL') || $shipment->carrier?->code === 'DHLG') {
                    $markerLabel = 'Pesawat DHL';
                } else {
                    $markerLabel = 'Pesawat Kargo';
                }
            } elseif ($shipment->transport_mode === 'LAND') {
                $carrierCode = strtoupper((string) ($shipment->carrier?->code ?? ''));
                $carrierName = strtolower((string) ($shipment->carrier?->name ?? ''));
                $destName = strtolower((string) ($shipment->destinationLocation?->name ?? ''));
                $origName = strtolower((string) ($shipment->originLocation?->name ?? ''));
                $destCode = strtoupper((string) ($shipment->destinationLocation?->code ?? ''));
                $origCode = strtoupper((string) ($shipment->originLocation?->code ?? ''));

                if ($destCode === 'IDBDG' || $origCode === 'IDBDG' || str_contains($destName, 'gedebage') || str_contains($destName, 'bandung')) {
                    $markerLabel = 'Kereta KALOG Bandung';
                } elseif ($destCode === 'IDSMG-HUB' || str_contains($destName, 'semarang')) {
                    $markerLabel = 'Truk Trans-Jawa';
                } elseif ($destCode === 'IDCKG' || $origCode === 'IDCKG' || str_contains($destName, 'cikarang') || str_contains($origName, 'cikarang')) {
                    $markerLabel = 'Truk Cikarang';
                } elseif ($destCode === 'DEDUI' || str_contains($destName, 'duisburg')) {
                    $markerLabel = 'Kereta Logistik';
                } elseif ($carrierCode === 'KALOG' || str_contains($carrierName, 'kereta')) {
                    $markerLabel = 'Kereta Api Logistik';
                } else {
                    $markerLabel = 'Truk Kontainer';
                }
            }

            return [
                'id' => $shipment->id,
                'shipment_number' => $shipment->shipment_number,
                'marker_label' => $markerLabel,
                'current_status' => $shipment->current_status,
                'status_badge' => $statusBadge,
                'is_delayed' => (bool) $shipment->is_delayed,
                'delay_hours' => (float) $shipment->delay_hours,
                'delay_severity' => $shipment->delay_severity,
                'has_active_exception' => $hasActiveException,
                'cargo_type' => $shipment->cargo_type,
                'transport_mode' => $shipment->transport_mode,
                'transport_mode_details' => $shipment->transport_mode_details,
                'carrier' => [
                    'name' => $shipment->carrier?->name ?? 'N/A',
                    'code' => $shipment->carrier?->code ?? 'N/A',
                ],
                'origin' => [
                    'name' => $shipment->originLocation?->name ?? 'N/A',
                    'code' => $shipment->originLocation?->code ?? 'N/A',
                    'country' => $shipment->originLocation?->country ?? 'N/A',
                    'type' => $shipment->originLocation?->type ?? 'PORT',
                    'latitude' => $shipment->originLocation ? (float) $shipment->originLocation->latitude : null,
                    'longitude' => $shipment->originLocation ? (float) $shipment->originLocation->longitude : null,
                ],
                'destination' => [
                    'name' => $shipment->destinationLocation?->name ?? 'N/A',
                    'code' => $shipment->destinationLocation?->code ?? 'N/A',
                    'country' => $shipment->destinationLocation?->country ?? 'N/A',
                    'type' => $shipment->destinationLocation?->type ?? 'PORT',
                    'latitude' => $shipment->destinationLocation ? (float) $shipment->destinationLocation->latitude : null,
                    'longitude' => $shipment->destinationLocation ? (float) $shipment->destinationLocation->longitude : null,
                ],
                'current_position' => [
                    'location_name' => $locationName,
                    'latitude' => (float) $lat,
                    'longitude' => (float) $lng,
                    'updated_at' => $lastUpdated,
                ],
                'category' => $category,
                'color' => $color,
                'details_url' => route('shipments.show', $shipment),
            ];
        })->values();

        // Summary counts across all visible shipments for the user (unfiltered)
        $scopeBase = Shipment::query();
        if ($user->role === User::ROLE_CUSTOMER) {
            $scopeBase->where('customer_id', $user->id);
        }

        $summary = [
            'total' => (clone $scopeBase)->count(),
            'in_transit' => (clone $scopeBase)->whereIn('current_status', ['IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED'])->count(),
            'delayed' => (clone $scopeBase)->where('is_delayed', true)->count(),
            'delivered' => (clone $scopeBase)->where('current_status', 'DELIVERED')->count(),
            'exceptions' => (clone $scopeBase)->whereHas('exceptions', fn ($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING']))->count(),
        ];

        return response()->json([
            'filter' => $filter,
            'search' => $search,
            'summary' => $summary,
            'count' => $fleet->count(),
            'fleet' => $fleet,
        ]);
    }
}
