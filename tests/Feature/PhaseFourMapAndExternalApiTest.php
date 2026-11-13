<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\External\GeocodingService;
use App\Services\External\WeatherService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PhaseFourMapAndExternalApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_geocoding_service_returns_standardized_data_on_success(): void
    {
        Http::fake([
            'https://geocoding-api.open-meteo.com/v1/search*' => Http::response([
                'results' => [
                    [
                        'name' => 'Rotterdam',
                        'country' => 'Netherlands',
                        'admin1' => 'South Holland',
                        'latitude' => 51.9225,
                        'longitude' => 4.47917,
                    ],
                    [
                        'name' => 'Rotterdam Junction',
                        'country' => 'United States',
                        'admin1' => 'New York',
                        'latitude' => 42.8806,
                        'longitude' => -74.0493,
                    ],
                ],
            ], 200),
        ]);

        /** @var GeocodingService $service */
        $service = app(GeocodingService::class);
        $results = $service->searchLocation('Rotterdam');

        $this->assertCount(2, $results);
        $this->assertSame('Rotterdam', $results[0]['name']);
        $this->assertSame('Netherlands', $results[0]['country']);
        $this->assertSame('South Holland', $results[0]['admin1']);
        $this->assertEqualsWithDelta(51.9225, $results[0]['latitude'], 0.0001);
        $this->assertEqualsWithDelta(4.47917, $results[0]['longitude'], 0.0001);
        $this->assertSame('Rotterdam, South Holland, Netherlands', $results[0]['display']);
    }

    public function test_geocoding_service_returns_empty_array_on_short_query_or_failure(): void
    {
        /** @var GeocodingService $service */
        $service = app(GeocodingService::class);

        // Query shorter than 2 chars returns empty without HTTP request
        $this->assertSame([], $service->searchLocation('R'));
        $this->assertSame([], $service->searchLocation(''));

        // External API 500 failure handled gracefully
        Http::fake([
            'https://geocoding-api.open-meteo.com/v1/search*' => Http::response(null, 500),
        ]);

        $resultsOn500 = $service->searchLocation('Singapore');
        $this->assertSame([], $resultsOn500);

        // External API network timeout/exception handled gracefully
        Http::fake([
            'https://geocoding-api.open-meteo.com/v1/search*' => function () {
                throw new \Exception('Connection timed out after 5000ms');
            },
        ]);

        $resultsOnTimeout = $service->searchLocation('Hamburg');
        $this->assertSame([], $resultsOnTimeout);
    }

    public function test_weather_service_returns_standardized_weather_and_maps_wmo_code(): void
    {
        Http::fake([
            'https://api.open-meteo.com/v1/forecast*' => Http::response([
                'current' => [
                    'time' => '2026-11-13T03:00:00Z',
                    'temperature_2m' => 18.5,
                    'wind_speed_10m' => 24.2,
                    'weather_code' => 63, // Moderate rain
                ],
            ], 200),
        ]);

        /** @var WeatherService $service */
        $service = app(WeatherService::class);
        $weather = $service->getCurrentWeather(51.9225, 4.4792);

        $this->assertNotNull($weather);
        $this->assertSame(18.5, $weather['temperature_c']);
        $this->assertSame(24.2, $weather['wind_speed_kmh']);
        $this->assertSame(63, $weather['weather_code']);
        $this->assertSame('Moderate rain', $weather['condition']);
        $this->assertSame('2026-11-13T03:00:00Z', $weather['observed_at']);
    }

    public function test_weather_service_returns_null_on_failure_or_timeout_safely(): void
    {
        /** @var WeatherService $service */
        $service = app(WeatherService::class);

        // External 500 error returns null
        Http::fake([
            'https://api.open-meteo.com/v1/forecast*' => Http::response(null, 500),
        ]);

        $this->assertNull($service->getCurrentWeather(1.290270, 103.851959));

        // External timeout/exception returns null
        Http::fake([
            'https://api.open-meteo.com/v1/forecast*' => function () {
                throw new \Exception('Connection timed out');
            },
        ]);

        $this->assertNull($service->getCurrentWeather(1.290270, 103.851959));
    }

    public function test_internal_geocoding_endpoint_is_accessible_to_admin_and_operator_but_forbidden_to_customer_and_guest(): void
    {
        Http::fake([
            'https://geocoding-api.open-meteo.com/v1/search*' => Http::response([
                'results' => [
                    [
                        'name' => 'Antwerp',
                        'country' => 'Belgium',
                        'admin1' => 'Flanders',
                        'latitude' => 51.2194,
                        'longitude' => 4.4025,
                    ],
                ],
            ], 200),
        ]);

        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();

        // Guest redirected to login
        $guestResponse = $this->getJson('/internal/geocode?q=Antwerp');
        $guestResponse->assertStatus(401);

        // Customer forbidden (403)
        $customerResponse = $this->actingAs($customer)->getJson('/internal/geocode?q=Antwerp');
        $customerResponse->assertStatus(403);

        // Operator allowed (200)
        $operatorResponse = $this->actingAs($operator)->getJson('/internal/geocode?q=Antwerp');
        $operatorResponse->assertOk()
            ->assertJsonPath('query', 'Antwerp')
            ->assertJsonPath('count', 1)
            ->assertJsonPath('results.0.name', 'Antwerp')
            ->assertJsonPath('results.0.country', 'Belgium');

        // Admin allowed (200)
        $adminResponse = $this->actingAs($admin)->getJson('/internal/geocode?q=Antwerp');
        $adminResponse->assertOk()
            ->assertJsonPath('count', 1);
    }

    public function test_shipment_map_data_endpoint_returns_json_payload_with_weather_and_events(): void
    {
        Http::fake([
            'https://api.open-meteo.com/v1/forecast*' => Http::response([
                'current' => [
                    'time' => '2026-11-13T03:00:00Z',
                    'temperature_2m' => 28.0,
                    'wind_speed_10m' => 15.0,
                    'weather_code' => 1,
                ],
            ], 200),
        ]);

        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $shipment = Shipment::firstOrFail();

        $response = $this->actingAs($admin)->getJson("/shipments/{$shipment->id}/map-data");

        $response->assertOk()
            ->assertJsonStructure([
                'shipment' => [
                    'id',
                    'shipment_number',
                    'current_status',
                    'is_delayed',
                    'delay_hours',
                    'delay_severity',
                    'delay_reason',
                    'expected_arrival',
                    'estimated_arrival',
                    'carrier' => ['name', 'code'],
                ],
                'origin' => ['name', 'code', 'country', 'latitude', 'longitude'],
                'destination' => ['name', 'code', 'country', 'latitude', 'longitude'],
                'latest_position' => ['location_name', 'latitude', 'longitude', 'updated_at'],
                'events',
                'weather' => ['temperature_c', 'wind_speed_kmh', 'weather_code', 'condition', 'observed_at'],
            ]);

        $this->assertSame($shipment->shipment_number, $response->json('shipment.shipment_number'));
        $this->assertEquals(28.0, $response->json('weather.temperature_c'));
        $this->assertSame('Mainly clear', $response->json('weather.condition'));
    }

    public function test_shipment_map_data_policy_authorizes_owner_admin_and_operator_but_forbids_other_customer(): void
    {
        Http::fake([
            'https://api.open-meteo.com/v1/forecast*' => Http::response([], 200),
        ]);

        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $owner = User::where('email', 'customer@saniatrace.test')->firstOrFail();
        $otherCustomer = User::where('email', 'customer2@saniatrace.test')->firstOrFail();

        // Create a shipment specifically owned by $owner
        $carrier = Carrier::firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $destination = Location::where('code', 'NLRTM')->firstOrFail();

        $shipment = Shipment::create([
            'shipment_number' => 'ST-TEST-AUTH-MAP',
            'customer_id' => $owner->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Electronics',
            'weight_kg' => 500,
            'volume_cbm' => 2.5,
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(12),
            'estimated_arrival' => now()->addDays(12),
            'current_status' => 'BOOKED',
        ]);

        // Unauthenticated guest -> 401
        $this->getJson("/shipments/{$shipment->id}/map-data")->assertStatus(401);

        // Other customer -> 403 Forbidden
        $this->actingAs($otherCustomer)->getJson("/shipments/{$shipment->id}/map-data")->assertStatus(403);

        // Owner customer -> 200 OK
        $this->actingAs($owner)->getJson("/shipments/{$shipment->id}/map-data")->assertOk();

        // Operator -> 200 OK
        $this->actingAs($operator)->getJson("/shipments/{$shipment->id}/map-data")->assertOk();

        // Admin -> 200 OK
        $this->actingAs($admin)->getJson("/shipments/{$shipment->id}/map-data")->assertOk();
    }

    public function test_shipment_show_page_renders_map_container_and_weather_context(): void
    {
        Http::fake([
            'https://api.open-meteo.com/v1/forecast*' => Http::response([
                'current' => [
                    'time' => '2026-11-13T03:00:00Z',
                    'temperature_2m' => 31.4,
                    'wind_speed_10m' => 12.0,
                    'weather_code' => 0, // Clear sky
                ],
            ], 200),
        ]);

        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $shipment = Shipment::firstOrFail();

        $response = $this->actingAs($admin)->get("/shipments/{$shipment->id}");

        $response->assertOk();
        $response->assertSee('id="shipment-route-map"', false);
        $response->assertSee('#AAD3DF', false);
        $response->assertSee('noWrap: true', false);
        $response->assertSee('minZoom: 2', false);
        $response->assertSee('maxBoundsViscosity: 1.0', false);
        $response->assertSee('Operational Weather Context (Live Observation)', false);
        $response->assertSee('Refresh Live Map', false);
        $response->assertSee('Auto (30s)', false);
        $response->assertSee('Clear sky', false);
        $response->assertSee('31.4&deg;C', false);
    }
}
