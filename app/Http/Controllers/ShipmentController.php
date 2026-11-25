<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\External\WeatherService;
use App\Services\ShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function __construct(protected ShipmentService $shipmentService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Shipment::class);

        $user = $request->user();

        $query = Shipment::with(['customer', 'carrier', 'originLocation', 'destinationLocation']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // 1. Text Search (Shipment Number or Cargo Type)
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        // 2. Status Filter
        if ($status = trim((string) $request->input('status'))) {
            if (in_array($status, Shipment::STATUSES, true)) {
                $query->where('current_status', $status);
            }
        }

        // 3. Carrier Filter
        if ($carrierId = $request->input('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }

        // 4. Origin & Destination Locations
        if ($originId = $request->input('origin_location_id')) {
            $query->where('origin_location_id', $originId);
        }
        if ($destId = $request->input('destination_location_id')) {
            $query->where('destination_location_id', $destId);
        }

        // 5. Delay Status
        $delayStatus = $request->input('delay_status');
        if ($delayStatus === 'delayed') {
            $query->where('is_delayed', true);
        } elseif ($delayStatus === 'on_time') {
            $query->where('is_delayed', false);
        }

        // 6. Date Range on Expected Departure
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('expected_departure', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('expected_departure', '<=', $dateTo);
        }

        // 7. Transport Mode Filter (ocean, air, land)
        if ($mode = strtolower(trim((string) $request->input('mode')))) {
            if ($mode === 'air') {
                $query->where(function ($q) {
                    $q->whereHas('originLocation', fn ($l) => $l->where('type', 'AIRPORT'))
                      ->orWhereHas('destinationLocation', fn ($l) => $l->where('type', 'AIRPORT'))
                      ->orWhereHas('carrier', fn ($c) => $c->where('code', 'DHLG')->orWhere('name', 'like', '%Air%')->orWhere('name', 'like', '%DHL%'));
                });
            } elseif ($mode === 'ocean') {
                $query->where(function ($q) {
                    $q->whereHas('originLocation', fn ($l) => $l->where('type', 'PORT'))
                      ->orWhereHas('destinationLocation', fn ($l) => $l->where('type', 'PORT'))
                      ->orWhereHas('carrier', fn ($c) => $c->whereIn('code', ['MAEU', 'MSCU', 'CMDU', 'HLCU', 'EGLV'])->orWhere('name', 'like', '%Line%')->orWhere('name', 'like', '%Shipping%'));
                });
            } elseif ($mode === 'land') {
                $query->where(function ($q) {
                    $q->whereHas('originLocation', fn ($l) => $l->whereIn('type', ['WAREHOUSE', 'CITY']))
                      ->orWhereHas('destinationLocation', fn ($l) => $l->whereIn('type', ['WAREHOUSE', 'CITY']));
                });
            }
        }

        // 8. Server-Side Sorting
        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'oldest' => $query->oldest('created_at'),
            'expected_arrival' => $query->orderBy('expected_arrival', 'asc'),
            'delay_hours' => $query->orderByDesc('delay_hours'),
            default => $query->latest('created_at'),
        };

        $shipments = $query->paginate(10)->withQueryString();

        // Mode breakdown metrics for quick tabs
        $baseCountQuery = Shipment::query();
        if ($user->isCustomer()) {
            $baseCountQuery->where('customer_id', $user->id);
        }
        $allCount = (clone $baseCountQuery)->count();
        $airCount = (clone $baseCountQuery)->where(function ($q) {
            $q->whereHas('originLocation', fn ($l) => $l->where('type', 'AIRPORT'))
              ->orWhereHas('destinationLocation', fn ($l) => $l->where('type', 'AIRPORT'))
              ->orWhereHas('carrier', fn ($c) => $c->where('code', 'DHLG')->orWhere('name', 'like', '%Air%')->orWhere('name', 'like', '%DHL%'));
        })->count();
        $oceanCount = (clone $baseCountQuery)->where(function ($q) {
            $q->whereHas('originLocation', fn ($l) => $l->where('type', 'PORT'))
              ->orWhereHas('destinationLocation', fn ($l) => $l->where('type', 'PORT'))
              ->orWhereHas('carrier', fn ($c) => $c->whereIn('code', ['MAEU', 'MSCU', 'CMDU', 'HLCU', 'EGLV'])->orWhere('name', 'like', '%Line%')->orWhere('name', 'like', '%Shipping%'));
        })->count();
        $landCount = max(0, $allCount - $oceanCount - $airCount);

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $statuses = Shipment::STATUSES;

        return view('shipments.index', compact(
            'shipments',
            'carriers',
            'locations',
            'statuses',
            'allCount',
            'oceanCount',
            'airCount',
            'landCount'
        ));
    }

    public function create(): View
    {
        $this->authorize('create', Shipment::class);

        $customers = User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get();
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.create', compact('customers', 'carriers', 'locations'));
    }

    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Shipment {$shipment->shipment_number} created successfully.");
    }

    public function show(Request $request, Shipment $shipment, WeatherService $weatherService): View
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'items',
            'trackingEvents' => fn ($q) => $q->orderBy('event_timestamp')->orderBy('id'),
            'trackingEvents.creator',
            'exceptions' => fn ($q) => $q->latest('detected_at'),
            'exceptions.reporter',
        ]);

        $allowedNextStatuses = $this->shipmentService->getAllowedNextStatuses($shipment, $request->user());
        $locations = Location::orderBy('name')->get();

        $latestEvent = $shipment->trackingEvents->last();
        $latestLat = $latestEvent?->latitude ?? (float) $shipment->originLocation->latitude;
        $latestLng = $latestEvent?->longitude ?? (float) $shipment->originLocation->longitude;

        $weather = ($latestLat !== null && $latestLng !== null)
            ? $weatherService->getCurrentWeather((float) $latestLat, (float) $latestLng)
            : null;

        return view('shipments.show', compact('shipment', 'allowedNextStatuses', 'locations', 'weather'));
    }

    public function mapData(Request $request, Shipment $shipment, WeatherService $weatherService): JsonResponse
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'originLocation',
            'destinationLocation',
            'carrier',
            'trackingEvents' => fn ($q) => $q->orderBy('event_timestamp')->orderBy('id'),
        ]);

        $latestEvent = $shipment->trackingEvents->last();
        $latestLat = $latestEvent?->latitude ?? (float) $shipment->originLocation->latitude;
        $latestLng = $latestEvent?->longitude ?? (float) $shipment->originLocation->longitude;
        $latestLocationName = $latestEvent?->location_name ?? $shipment->originLocation->name;

        $weather = ($latestLat !== null && $latestLng !== null)
            ? $weatherService->getCurrentWeather((float) $latestLat, (float) $latestLng)
            : null;

        $eventsData = $shipment->trackingEvents->map(function ($event) {
            return [
                'id' => $event->id,
                'event_type' => $event->event_type,
                'status' => $event->status,
                'location_name' => $event->location_name,
                'latitude' => $event->latitude !== null ? (float) $event->latitude : null,
                'longitude' => $event->longitude !== null ? (float) $event->longitude : null,
                'event_timestamp' => $event->event_timestamp->format('Y-m-d H:i'),
                'description' => $event->description,
                'is_exception' => $event->event_type === 'EXCEPTION',
            ];
        })->values();

        return response()->json([
            'shipment' => [
                'id' => $shipment->id,
                'shipment_number' => $shipment->shipment_number,
                'current_status' => $shipment->current_status,
                'is_delayed' => (bool) $shipment->is_delayed,
                'delay_hours' => (float) $shipment->delay_hours,
                'delay_severity' => $shipment->delay_severity,
                'delay_reason' => $shipment->delay_reason,
                'expected_arrival' => $shipment->expected_arrival->format('Y-m-d H:i'),
                'estimated_arrival' => $shipment->estimated_arrival->format('Y-m-d H:i'),
                'carrier' => [
                    'name' => $shipment->carrier->name,
                    'code' => $shipment->carrier->code,
                ],
            ],
            'origin' => [
                'name' => $shipment->originLocation->name,
                'code' => $shipment->originLocation->code,
                'country' => $shipment->originLocation->country,
                'latitude' => (float) $shipment->originLocation->latitude,
                'longitude' => (float) $shipment->originLocation->longitude,
            ],
            'destination' => [
                'name' => $shipment->destinationLocation->name,
                'code' => $shipment->destinationLocation->code,
                'country' => $shipment->destinationLocation->country,
                'latitude' => (float) $shipment->destinationLocation->latitude,
                'longitude' => (float) $shipment->destinationLocation->longitude,
            ],
            'latest_position' => [
                'location_name' => $latestLocationName,
                'latitude' => (float) $latestLat,
                'longitude' => (float) $latestLng,
                'updated_at' => $latestEvent?->event_timestamp->format('Y-m-d H:i') ?? $shipment->updated_at->format('Y-m-d H:i'),
            ],
            'events' => $eventsData,
            'weather' => $weather,
        ]);
    }

    public function edit(Request $request, Shipment $shipment): View
    {
        $this->authorize('update', $shipment);

        $shipment->load('items');

        $customers = User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get();
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $allowedNextStatuses = $this->shipmentService->getAllowedNextStatuses($shipment, $request->user());

        return view('shipments.edit', compact(
            'shipment',
            'customers',
            'carriers',
            'locations',
            'allowedNextStatuses'
        ));
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): RedirectResponse
    {
        $updated = $this->shipmentService->updateShipment(
            $shipment,
            $request->validated(),
            $request->user(),
            $request->boolean('admin_override')
        );

        return redirect()
            ->route('shipments.show', $updated)
            ->with('success', "Shipment {$updated->shipment_number} updated successfully.");
    }

    public function destroy(Request $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('delete', $shipment);

        $number = $shipment->shipment_number;
        $this->shipmentService->deleteShipment($shipment, $request->user());

        return redirect()
            ->route('shipments.index')
            ->with('success', "Shipment {$number} deleted.");
    }
}
