<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public const CACHE_TTL_SECONDS = 60;

    /**
     * Invalidate all role/customer dashboard caches in O(1) via cache version bump.
     */
    public static function clearCache(): void
    {
        $next = ((int) Cache::get('dashboard.cache_version', 1)) + 1;
        Cache::forever('dashboard.cache_version', $next);
    }

    /**
     * Display the role-aware analytics dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $customerId = $user->role === User::ROLE_CUSTOMER ? (int) $user->id : null;
        $version = (int) Cache::get('dashboard.cache_version', 1);
        $cacheKey = $customerId !== null
            ? "dashboard.stats.v{$version}.customer.{$customerId}"
            : "dashboard.stats.v{$version}.global";

        $payload = Cache::remember($cacheKey, self::CACHE_TTL_SECONDS, function () use ($customerId): array {
            $shipmentAgg = Shipment::query()
                ->when($customerId !== null, fn ($q) => $q->where('customer_id', $customerId))
                ->selectRaw("
                    COUNT(*) as total_shipments,
                    SUM(CASE WHEN current_status IN ('IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED') THEN 1 ELSE 0 END) as in_transit_count,
                    SUM(CASE WHEN current_status = 'DELIVERED' THEN 1 ELSE 0 END) as delivered_count,
                    SUM(CASE WHEN is_delayed = 1 THEN 1 ELSE 0 END) as delayed_count,
                    SUM(CASE WHEN current_status = 'CREATED' THEN 1 ELSE 0 END) as status_created,
                    SUM(CASE WHEN current_status = 'BOOKED' THEN 1 ELSE 0 END) as status_booked,
                    SUM(CASE WHEN current_status = 'PICKED_UP' THEN 1 ELSE 0 END) as status_picked_up,
                    SUM(CASE WHEN current_status = 'IN_TRANSIT' THEN 1 ELSE 0 END) as status_in_transit,
                    SUM(CASE WHEN current_status = 'CANCELLED' THEN 1 ELSE 0 END) as status_cancelled
                ")
                ->first();

            $totalShipments = (int) ($shipmentAgg->total_shipments ?? 0);
            $inTransitCount = (int) ($shipmentAgg->in_transit_count ?? 0);
            $deliveredCount = (int) ($shipmentAgg->delivered_count ?? 0);
            $delayedCount = (int) ($shipmentAgg->delayed_count ?? 0);

            $excAgg = ShipmentException::query()
                ->join('shipments', 'shipment_exceptions.shipment_id', '=', 'shipments.id')
                ->when($customerId !== null, fn ($q) => $q->where('shipments.customer_id', $customerId))
                ->selectRaw("
                    SUM(CASE WHEN shipment_exceptions.status IN ('OPEN', 'INVESTIGATING') THEN 1 ELSE 0 END) as open_count,
                    COUNT(DISTINCT shipment_exceptions.shipment_id) as shipments_with_exceptions_count
                ")
                ->first();

            $openExceptionsCount = (int) ($excAgg->open_count ?? 0);
            $shipmentsWithExceptionsCount = (int) ($excAgg->shipments_with_exceptions_count ?? 0);

            $onTimeRate = $totalShipments > 0
                ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1)
                : 100.0;
            $delayRate = $totalShipments > 0
                ? round(($delayedCount / $totalShipments) * 100, 1)
                : 0.0;
            $exceptionRate = $totalShipments > 0
                ? round(($shipmentsWithExceptionsCount / $totalShipments) * 100, 1)
                : 0.0;

            $corridorAgg = Shipment::query()
                ->leftJoin('locations as orig', 'shipments.origin_location_id', '=', 'orig.id')
                ->leftJoin('locations as dest', 'shipments.destination_location_id', '=', 'dest.id')
                ->when($customerId !== null, fn ($q) => $q->where('shipments.customer_id', $customerId))
                ->selectRaw("SUM(CASE WHEN COALESCE(orig.country, '') <> COALESCE(dest.country, '') THEN 1 ELSE 0 END) as international_count")
                ->first();

            $oceanShipmentsCount = $totalShipments;
            $internationalOceanCount = (int) ($corridorAgg->international_count ?? 0);
            $domesticOceanCount = $oceanShipmentsCount - $internationalOceanCount;

            $statusLabels = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'];
            $statusCounts = [
                (int) ($shipmentAgg->status_created ?? 0),
                (int) ($shipmentAgg->status_booked ?? 0),
                (int) ($shipmentAgg->status_picked_up ?? 0),
                $inTransitCount > 0 ? (int) ($shipmentAgg->status_in_transit ?? 0) : 0,
                $deliveredCount,
                (int) ($shipmentAgg->status_cancelled ?? 0),
            ];

            $carrierRows = Carrier::query()
                ->leftJoin('shipments', function ($join) use ($customerId): void {
                    $join->on('shipments.carrier_id', '=', 'carriers.id');
                    if ($customerId !== null) {
                        $join->where('shipments.customer_id', '=', $customerId);
                    }
                })
                ->selectRaw('carriers.id, carriers.code, COUNT(shipments.id) as shipment_count')
                ->groupBy('carriers.id', 'carriers.code')
                ->orderBy('carriers.id')
                ->get();

            $carrierLabels = [];
            $carrierCounts = [];
            foreach ($carrierRows as $carrier) {
                $count = (int) $carrier->shipment_count;
                if ($count > 0 || $customerId === null) {
                    $carrierLabels[] = $carrier->code;
                    $carrierCounts[] = $count;
                }
            }

            $recentShipments = Shipment::with([
                'carrier:id,code',
                'originLocation:id,code,country',
                'destinationLocation:id,code,country',
            ])
                ->when($customerId !== null, fn ($q) => $q->where('customer_id', $customerId))
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            $recentExceptions = ShipmentException::query()
                ->whereIn('shipment_exceptions.status', ['OPEN', 'INVESTIGATING'])
                ->when($customerId !== null, fn ($q) => $q->whereHas('shipment', fn ($sq) => $sq->where('customer_id', $customerId)))
                ->orderByDesc('detected_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            return [
                'totalShipments' => $totalShipments,
                'inTransitCount' => $inTransitCount,
                'deliveredCount' => $deliveredCount,
                'delayedCount' => $delayedCount,
                'openExceptionsCount' => $openExceptionsCount,
                'onTimeRate' => $onTimeRate,
                'delayRate' => $delayRate,
                'exceptionRate' => $exceptionRate,
                'primaryKpi' => config('cargotrace.primary_kpi', 'On-Time Delivery Rate'),
                'statusLabels' => $statusLabels,
                'statusCounts' => $statusCounts,
                'carrierLabels' => $carrierLabels,
                'carrierCounts' => $carrierCounts,
                'oceanShipmentsCount' => $oceanShipmentsCount,
                'internationalOceanCount' => $internationalOceanCount,
                'domesticOceanCount' => $domesticOceanCount,
                'recentShipments' => $recentShipments,
                'recentExceptions' => $recentExceptions,
            ];
        });

        return view('dashboard', $payload);
    }
}
