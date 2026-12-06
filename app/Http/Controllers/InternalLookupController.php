<?php

namespace App\Http\Controllers;

use App\Services\External\GeocodingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InternalLookupController extends Controller
{
    public function __construct(protected GeocodingService $geocodingService) {}

    /**
     * Geocode a maritime port or bonded warehouse location for form coordinate autocompletion.
     */
    public function geocode(Request $request): JsonResponse
    {
        $query = (string) $request->input('q', '');
        $results = $this->geocodingService->searchLocation($query);

        return response()->json([
            'query' => $query,
            'count' => count($results),
            'results' => $results,
        ]);
    }
}
