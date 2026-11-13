<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Http\Resources\CarrierResource;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CarrierApiController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    /**
     * List all freight carriers.
     */
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Carrier::class);

        return CarrierResource::collection(Carrier::orderBy('name')->get());
    }

    /**
     * Register a new carrier (Admin only).
     */
    public function store(StoreCarrierRequest $request): JsonResponse
    {
        $carrier = Carrier::create($request->validated());

        $this->auditService->log('carrier.created', $carrier, null, $carrier->toArray(), $request->user());

        return (new CarrierResource($carrier))
            ->response()
            ->setStatusCode(201);
    }
}
