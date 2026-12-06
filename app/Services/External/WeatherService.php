<?php

namespace App\Services\External;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WeatherService
{
    /**
     * WMO Weather interpretation codes (WW) mapping.
     */
    public const WMO_CONDITIONS = [
        0 => 'Clear sky',
        1 => 'Mainly clear',
        2 => 'Partly cloudy',
        3 => 'Overcast',
        45 => 'Foggy',
        48 => 'Depositing rime fog',
        51 => 'Light drizzle',
        53 => 'Moderate drizzle',
        55 => 'Dense drizzle',
        56 => 'Light freezing drizzle',
        57 => 'Dense freezing drizzle',
        61 => 'Slight rain',
        63 => 'Moderate rain',
        65 => 'Heavy rain',
        66 => 'Light freezing rain',
        67 => 'Heavy freezing rain',
        71 => 'Slight snow fall',
        73 => 'Moderate snow fall',
        75 => 'Heavy snow fall',
        77 => 'Snow grains',
        80 => 'Slight rain showers',
        81 => 'Moderate rain showers',
        82 => 'Violent rain showers',
        85 => 'Slight snow showers',
        86 => 'Heavy snow showers',
        95 => 'Thunderstorm',
        96 => 'Thunderstorm with slight hail',
        99 => 'Thunderstorm with heavy hail',
    ];

    /**
     * Fetch current live operational weather conditions at coordinates.
     *
     * @return array{temperature_c: float, wind_speed_kmh: float, weather_code: int, condition: string, observed_at: string}|null
     */
    public function getCurrentWeather(float $latitude, float $longitude): ?array
    {
        $cacheKey = sprintf('open_meteo.weather.%.4f.%.4f', $latitude, $longitude);
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $endpoint = config('cargotrace.weather_url', 'https://api.open-meteo.com/v1/forecast');

        try {
            $response = Http::connectTimeout(2)
                ->timeout(2)
                ->acceptJson()
                ->get($endpoint, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,wind_speed_10m,weather_code',
                ]);

            if (! $response->successful()) {
                Log::warning("Weather API responded with HTTP {$response->status()} for ({$latitude}, {$longitude})");
                return null;
            }

            $data = $response->json();
            $current = $data['current'] ?? null;

            if (! is_array($current)) {
                return null;
            }

            $weatherCode = isset($current['weather_code']) ? (int) $current['weather_code'] : 0;
            $condition = self::WMO_CONDITIONS[$weatherCode] ?? 'Variable conditions';

            $result = [
                'temperature_c' => isset($current['temperature_2m']) ? (float) $current['temperature_2m'] : 0.0,
                'wind_speed_kmh' => isset($current['wind_speed_10m']) ? (float) $current['wind_speed_10m'] : 0.0,
                'weather_code' => $weatherCode,
                'condition' => $condition,
                'observed_at' => (string) ($current['time'] ?? now()->toIso8601String()),
            ];

            Cache::put($cacheKey, $result, now()->addMinutes(15));

            return $result;
        } catch (Throwable $e) {
            Log::warning("WeatherService request failed for ({$latitude}, {$longitude}): " . $e->getMessage());
            return null;
        }
    }
}
