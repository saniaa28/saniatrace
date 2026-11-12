<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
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

        $query = Shipment::with(['customer', 'carrier', 'originLocation', 'destinationLocation'])
            ->latest();

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $shipments = $query->paginate(10);

        return view('shipments.index', compact('shipments'));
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

    public function show(Request $request, Shipment $shipment): View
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

        return view('shipments.show', compact('shipment', 'allowedNextStatuses', 'locations'));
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
