<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the role-aware analytics dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
            'customer',
            'exceptions',
        ]);

        if ($user->role === User::ROLE_CUSTOMER) {
            $query->where('customer_id', $user->id);
        }

        $allShipments = $query->get();

        $totalShipments = $allShipments->count();
        $inTransitCount = $allShipments->whereIn('current_status', ['IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED'])->count();
        $deliveredCount = $allShipments->where('current_status', 'DELIVERED')->count();
        $delayedCount = $allShipments->where('is_delayed', true)->count();

        // Active incident exceptions
        $activeExceptions = $allShipments->flatMap->exceptions
            ->whereIn('status', ['OPEN', 'INVESTIGATING']);
        $openExceptionsCount = $activeExceptions->count();

        // Calculate Scenario KPIs
        $onTimeRate = $totalShipments > 0
            ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1)
            : 100.0;
        $delayRate = $totalShipments > 0
            ? round(($delayedCount / $totalShipments) * 100, 1)
            : 0.0;
        $shipmentsWithExceptionsCount = $allShipments->filter(fn ($s) => $s->exceptions->isNotEmpty())->count();
        $exceptionRate = $totalShipments > 0
            ? round(($shipmentsWithExceptionsCount / $totalShipments) * 100, 1)
            : 0.0;

        // Maritime Ocean Corridor Breakdown (International vs Domestic Sea Freight)
        $oceanShipmentsCount = $allShipments->count();
        $internationalOceanCount = $allShipments->filter(function ($s) {
            return $s->originLocation?->country !== $s->destinationLocation?->country;
        })->count();
        $domesticOceanCount = $oceanShipmentsCount - $internationalOceanCount;

        // Chart 1: Shipments by Status
        $statusLabels = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'];
        $statusCounts = [];
        foreach ($statusLabels as $status) {
            $statusCounts[] = $allShipments->where('current_status', $status)->count();
        }

        // Chart 2: Shipments by Carrier
        $carriers = Carrier::all();
        $carrierLabels = [];
        $carrierCounts = [];
        foreach ($carriers as $carrier) {
            $count = $allShipments->where('carrier_id', $carrier->id)->count();
            if ($count > 0 || $user->role !== User::ROLE_CUSTOMER) {
                $carrierLabels[] = $carrier->code;
                $carrierCounts[] = $count;
            }
        }

        // Recent activity
        $recentShipments = $allShipments->sortByDesc('updated_at')->take(5)->values();
        $recentExceptions = $activeExceptions->sortByDesc('detected_at')->take(5)->values();

        return view('dashboard', [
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
        ]);
    }
}
