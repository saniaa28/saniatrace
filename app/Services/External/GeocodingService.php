<?php

namespace App\Services\External;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeocodingService
{
    /**
     * Search global locations/ports and return standardized coordinates.
     *
     * @return list<array{name: string, country: string, admin1: ?string, latitude: float, longitude: float, display: string}>
     */
    public function searchLocation(string $query): array
    {
        $trimmed = trim($query);

        if (strlen($trimmed) < 2) {
            return [];
        }

        $cacheKey = 'open_meteo.geocode.' . md5(strtolower($trimmed));
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $endpoint = config('cargotrace.geocoding_url', 'https://geocoding-api.open-meteo.com/v1/search');

        try {
            $response = Http::connectTimeout(2)
                ->timeout(2)
                ->acceptJson()
                ->get($endpoint, [
                    'name' => $trimmed,
                    'count' => 6,
                    'language' => 'en',
                    'format' => 'json',
                ]);

            if (! $response->successful()) {
                Log::warning('Geocoding API responded with error status: ' . $response->status());
                return [];
            }

            $data = $response->json();
            $results = $data['results'] ?? [];

            if (! is_array($results)) {
                return [];
            }

            $mapped = array_values(array_map(function (array $item): array {
                $name = (string) ($item['name'] ?? '');
                $country = (string) ($item['country'] ?? '');
                $admin1 = isset($item['admin1']) ? (string) $item['admin1'] : null;

                $parts = array_filter([$name, $admin1, $country]);

                return [
                    'name' => $name,
                    'country' => $country,
                    'admin1' => $admin1,
                    'latitude' => isset($item['latitude']) ? (float) $item['latitude'] : 0.0,
                    'longitude' => isset($item['longitude']) ? (float) $item['longitude'] : 0.0,
                    'display' => implode(', ', $parts),
                ];
            }, $results));

            Cache::put($cacheKey, $mapped, now()->addMinutes(15));

            return $mapped;
        } catch (Throwable $e) {
            Log::warning('GeocodingService request failed: ' . $e->getMessage());
            return [];
        }
    }
}
