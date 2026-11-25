<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ShipmentApiController extends Controller
{
    public function __construct(protected ShipmentService $shipmentService) {}

    /**
     * List shipments with server-side filtering, sorting, customer scoping, and pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Shipment::class);

        $user = $request->user();

        $query = Shipment::with(['customer', 'carrier', 'originLocation', 'destinationLocation']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Text search
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($status = trim((string) $request->input('status'))) {
            if (in_array($status, Shipment::STATUSES, true)) {
                $query->where('current_status', $status);
            }
        }

        // Carrier filter
        if ($carrierId = $request->input('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }

        // Location filters
        if ($originId = $request->input('origin_location_id')) {
            $query->where('origin_location_id', $originId);
        }
        if ($destId = $request->input('destination_location_id')) {
            $query->where('destination_location_id', $destId);
        }

        // Delay status
        $delayStatus = $request->input('delay_status');
        if ($delayStatus === 'delayed') {
            $query->where('is_delayed', true);
        } elseif ($delayStatus === 'on_time') {
            $query->where('is_delayed', false);
        }

        // Transport Mode Filter (ocean, air, land)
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

        // Date range
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('expected_departure', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('expected_departure', '<=', $dateTo);
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'oldest' => $query->oldest('created_at'),
            'expected_arrival' => $query->orderBy('expected_arrival', 'asc'),
            'delay_hours' => $query->orderByDesc('delay_hours'),
            default => $query->latest('created_at'),
        };

        $perPage = min(100, max(1, (int) $request->input('per_page', 15)));
        $shipments = $query->paginate($perPage);

        return ShipmentResource::collection($shipments);
    }

    /**
     * Create a new shipment consignment.
     */
    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());
        $shipment->load(['customer', 'carrier', 'originLocation', 'destinationLocation', 'items']);

        return (new ShipmentResource($shipment))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Retrieve single shipment details.
     */
    public function show(Shipment $shipment): ShipmentResource
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'items',
            'trackingEvents' => fn ($q) => $q->orderBy('event_timestamp')->orderBy('id'),
            'exceptions' => fn ($q) => $q->latest('detected_at'),
        ]);

        return new ShipmentResource($shipment);
    }

    /**
     * Update an existing shipment.
     */
    public function update(UpdateShipmentRequest $request, Shipment $shipment): ShipmentResource
    {
        $updated = $this->shipmentService->updateShipment(
            $shipment,
            $request->validated(),
            $request->user(),
            $request->boolean('admin_override')
        );
        $updated->load(['customer', 'carrier', 'originLocation', 'destinationLocation', 'items']);

        return new ShipmentResource($updated);
    }

    /**
     * Permanently delete a shipment consignment (Admin only).
     */
    public function destroy(Shipment $shipment, Request $request): JsonResponse
    {
        $this->authorize('delete', $shipment);

        $number = $shipment->shipment_number;
        $this->shipmentService->deleteShipment($shipment, $request->user());

        return response()->json([
            'message' => "Shipment {$number} deleted successfully.",
        ]);
    }
}
