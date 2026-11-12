<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarrierRequest;
use App\Http\Requests\UpdateCarrierRequest;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    public function index(): View
    {
        $this->authorize('viewAny', Carrier::class);

        $carriers = Carrier::withCount('shipments')
            ->orderBy('name')
            ->paginate(12);

        return view('carriers.index', compact('carriers'));
    }

    public function create(): View
    {
        $this->authorize('create', Carrier::class);

        return view('carriers.create');
    }

    public function store(StoreCarrierRequest $request): RedirectResponse
    {
        $carrier = Carrier::create($request->validated());

        $this->auditService->log('carrier.created', $carrier, null, $carrier->toArray(), $request->user());

        return redirect()
            ->route('carriers.index')
            ->with('success', "Carrier {$carrier->name} ({$carrier->code}) created.");
    }

    public function edit(Carrier $carrier): View
    {
        $this->authorize('update', $carrier);

        return view('carriers.edit', compact('carrier'));
    }

    public function update(UpdateCarrierRequest $request, Carrier $carrier): RedirectResponse
    {
        $oldValues = $carrier->only(['name', 'code', 'contact_email', 'is_active']);
        $carrier->update($request->validated());

        $this->auditService->log(
            'carrier.updated',
            $carrier,
            $oldValues,
            $carrier->only(['name', 'code', 'contact_email', 'is_active']),
            $request->user()
        );

        return redirect()
            ->route('carriers.index')
            ->with('success', "Carrier {$carrier->name} updated.");
    }

    public function destroy(Carrier $carrier): RedirectResponse
    {
        $this->authorize('delete', $carrier);

        if ($carrier->shipments()->exists()) {
            return redirect()
                ->route('carriers.index')
                ->with('error', "Cannot delete carrier {$carrier->name} because it is linked to existing shipments.");
        }

        $oldValues = $carrier->toArray();
        $this->auditService->log('carrier.deleted', $carrier, $oldValues, null, request()->user());
        $carrier->delete();

        return redirect()
            ->route('carriers.index')
            ->with('success', "Carrier {$carrier->name} deleted.");
    }
}
