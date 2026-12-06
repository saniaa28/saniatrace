<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LocationApiController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    /**
     * List all logistics hubs & locations, optionally filtered by type.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Location::class);

        $query = Location::query();

        if ($type = $request->query('type')) {
            $query->where('type', strtoupper($type));
        }

        return LocationResource::collection($query->orderBy('name')->get());
    }

    /**
     * Register a new maritime port or bonded port warehouse (Admin only).
     */
    public function store(StoreLocationRequest $request): JsonResponse
    {
        $location = Location::create($request->validated());

        $this->auditService->log('location.created', $location, null, $location->toArray(), $request->user());

        return (new LocationResource($location))
            ->response()
            ->setStatusCode(201);
    }
}
