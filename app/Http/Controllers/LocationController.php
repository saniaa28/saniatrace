<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Location::class);

        $requestedType = strtoupper(trim((string) $request->query('type', 'PORT')));
        $activeType = $requestedType === 'WAREHOUSE' ? 'WAREHOUSE' : 'PORT';

        $locations = Location::withCount(['originShipments', 'destinationShipments'])
            ->where('type', $activeType)
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('locations.index', compact('locations', 'activeType'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Location::class);

        $types = Location::TYPES;
        $defaultType = strtoupper(trim((string) $request->query('type', 'PORT'))) === 'WAREHOUSE'
            ? 'WAREHOUSE'
            : 'PORT';

        return view('locations.create', compact('types', 'defaultType'));
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        $location = Location::create($request->validated());

        $this->auditService->log('location.created', $location, null, $location->toArray(), $request->user());

        $params = $location->type === 'WAREHOUSE' ? ['type' => 'WAREHOUSE'] : [];

        return redirect()
            ->route('locations.index', $params)
            ->with('success', "Location {$location->name} ({$location->code}) created.");
    }

    public function edit(Location $location): View
    {
        $this->authorize('update', $location);

        $types = Location::TYPES;

        return view('locations.edit', compact('location', 'types'));
    }

    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        $oldValues = $location->only(['name', 'code', 'type', 'country', 'latitude', 'longitude']);
        $location->update($request->validated());

        $this->auditService->log(
            'location.updated',
            $location,
            $oldValues,
            $location->only(['name', 'code', 'type', 'country', 'latitude', 'longitude']),
            $request->user()
        );

        $params = $location->type === 'WAREHOUSE' ? ['type' => 'WAREHOUSE'] : [];

        return redirect()
            ->route('locations.index', $params)
            ->with('success', "Location {$location->name} updated.");
    }

    public function destroy(Location $location): RedirectResponse
    {
        $this->authorize('delete', $location);

        $params = $location->type === 'WAREHOUSE' ? ['type' => 'WAREHOUSE'] : [];

        if ($location->originShipments()->exists() || $location->destinationShipments()->exists()) {
            return redirect()
                ->route('locations.index', $params)
                ->with('error', "Cannot delete location {$location->name} because it is referenced by existing shipments.");
        }

        $oldValues = $location->toArray();
        $this->auditService->log('location.deleted', $location, $oldValues, null, request()->user());
        $location->delete();

        return redirect()
            ->route('locations.index', $params)
            ->with('success', "Location {$location->name} deleted.");
    }
}
