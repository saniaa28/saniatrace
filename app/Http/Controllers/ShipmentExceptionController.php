<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentExceptionRequest;
use App\Http\Requests\UpdateShipmentExceptionRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\RedirectResponse;

class ShipmentExceptionController extends Controller
{
    public function __construct(protected ExceptionService $exceptionService) {}

    public function store(StoreShipmentExceptionRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('create', ShipmentException::class);

        $exception = $this->exceptionService->reportException(
            $shipment,
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Exception [{$exception->type}] reported with {$exception->severity} severity.");
    }

    public function update(
        UpdateShipmentExceptionRequest $request,
        Shipment $shipment,
        ShipmentException $exception
    ): RedirectResponse {
        $this->authorize('update', $exception);

        $updated = $this->exceptionService->updateExceptionStatus(
            $exception,
            $request->validated('status'),
            $request->validated('resolution_notes'),
            $request->user()
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Exception status updated to {$updated->status}.");
    }
}
