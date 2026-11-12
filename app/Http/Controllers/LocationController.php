<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    public function index(): View
    {
        $this->authorize('viewAny', Location::class);

        $locations = Location::withCount(['originShipments', 'destinationShipments'])
            ->orderBy('name')
            ->paginate(12);

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        $this->authorize('create', Location::class);

        $types = Location::TYPES;

        return view('locations.create', compact('types'));
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        $location = Location::create($request->validated());

        $this->auditService->log('location.created', $location, null, $location->toArray(), $request->user());

        return redirect()
            ->route('locations.index')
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

        return redirect()
            ->route('locations.index')
            ->with('success', "Location {$location->name} updated.");
    }

    public function destroy(Location $location): RedirectResponse
    {
        $this->authorize('delete', $location);

        if ($location->originShipments()->exists() || $location->destinationShipments()->exists()) {
            return redirect()
                ->route('locations.index')
                ->with('error', "Cannot delete location {$location->name} because it is referenced by existing shipments.");
        }

        $oldValues = $location->toArray();
        $this->auditService->log('location.deleted', $location, $oldValues, null, request()->user());
        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with('success', "Location {$location->name} deleted.");
    }
}
