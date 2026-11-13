<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentExceptionRequest;
use App\Http\Requests\UpdateShipmentExceptionRequest;
use App\Http\Resources\ShipmentExceptionResource;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExceptionApiController extends Controller
{
    public function __construct(protected ExceptionService $exceptionService) {}

    /**
     * List all exceptions for a given shipment.
     */
    public function index(Shipment $shipment): AnonymousResourceCollection
    {
        $this->authorize('view', $shipment);

        $exceptions = $shipment->exceptions()
            ->latest('detected_at')
            ->get();

        return ShipmentExceptionResource::collection($exceptions);
    }

    /**
     * Report an operational exception on a shipment.
     */
    public function store(StoreShipmentExceptionRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('create', ShipmentException::class);

        $exception = $this->exceptionService->reportException(
            $shipment,
            $request->validated(),
            $request->user()
        );

        return (new ShipmentExceptionResource($exception))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update/resolve an operational exception status.
     */
    public function update(UpdateShipmentExceptionRequest $request, ShipmentException $exception): ShipmentExceptionResource
    {
        $this->authorize('update', $exception);

        $validated = $request->validated();
        $updated = $this->exceptionService->updateExceptionStatus(
            $exception,
            $validated['status'],
            $validated['resolution_notes'] ?? null,
            $request->user()
        );

        return new ShipmentExceptionResource($updated);
    }
}
