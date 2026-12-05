<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalFleetMapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_cannot_access_global_map_or_data(): void
    {
        $this->get('/global-map')->assertRedirect('/login');
        $this->getJson('/global-map/data')->assertStatus(401);
    }

    public function test_admin_and_operator_see_all_shipments_on_global_map(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();

        // 1. Blade view renders map container and controls
        $viewResponse = $this->actingAs($admin)->get('/global-map');
        $viewResponse->assertOk();
        $viewResponse->assertSee('id="global-fleet-map"', false);
        $viewResponse->assertSee('#AAD3DF', false);
        $viewResponse->assertSee('noWrap: true', false);
        $viewResponse->assertSee('minZoom: 2', false);
        $viewResponse->assertSee('maxBoundsViscosity: 1.0', false);
        $viewResponse->assertSee('worldCopyJump: false', false);
        $viewResponse->assertSee('Global Fleet Visibility Map');
        $viewResponse->assertSee('Refresh Fleet Positions');
        $viewResponse->assertSee('Filter Fleet:');
        $viewResponse->assertSee('Auto-refresh (30s)');
        $viewResponse->assertSee('OpenStreetMap');

        // 2. Admin JSON endpoint returns all 6 seeded shipments
        $adminData = $this->actingAs($admin)->getJson('/global-map/data');
        $adminData->assertOk()
            ->assertJsonPath('count', 6)
            ->assertJsonPath('summary.total', 6)
            ->assertJsonStructure([
                'filter',
                'summary' => ['total', 'in_transit', 'delayed', 'delivered', 'exceptions'],
                'count',
                'fleet' => [
                    '*' => [
                        'id',
                        'shipment_number',
                        'current_status',
                        'status_badge',
                        'is_delayed',
                        'delay_hours',
                        'delay_severity',
                        'has_active_exception',
                        'cargo_type',
                        'carrier' => ['name', 'code'],
                        'origin' => ['name', 'code', 'country'],
                        'destination' => ['name', 'code', 'country'],
                        'current_position' => ['location_name', 'latitude', 'longitude', 'updated_at'],
                        'category',
                        'color',
                        'details_url',
                    ],
                ],
            ]);

        // 3. Operator also sees all shipments
        $operatorData = $this->actingAs($operator)->getJson('/global-map/data');
        $operatorData->assertOk()->assertJsonPath('count', 6);
    }

    public function test_customer_data_scoping_on_global_map(): void
    {
        $customer1 = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->firstOrFail();

        // Customer 1 owns CT-2026-0001, CT-2026-0003, CT-2026-0005
        $c1Data = $this->actingAs($customer1)->getJson('/global-map/data');
        $c1Data->assertOk()
            ->assertJsonPath('count', 3)
            ->assertJsonPath('summary.total', 3);

        $c1Numbers = collect($c1Data->json('fleet'))->pluck('shipment_number')->all();
        $this->assertContains('CT-2026-0001', $c1Numbers);
        $this->assertContains('CT-2026-0003', $c1Numbers);
        $this->assertContains('CT-2026-0005', $c1Numbers);
        $this->assertNotContains('CT-2026-0002', $c1Numbers);
        $this->assertNotContains('CT-2026-0004', $c1Numbers);
        $this->assertNotContains('CT-2026-0006', $c1Numbers);

        // Customer 2 owns CT-2026-0002, CT-2026-0004, CT-2026-0006
        $c2Data = $this->actingAs($customer2)->getJson('/global-map/data');
        $c2Data->assertOk()
            ->assertJsonPath('count', 3)
            ->assertJsonPath('summary.total', 3);

        $c2Numbers = collect($c2Data->json('fleet'))->pluck('shipment_number')->all();
        $this->assertContains('CT-2026-0002', $c2Numbers);
        $this->assertContains('CT-2026-0004', $c2Numbers);
        $this->assertContains('CT-2026-0006', $c2Numbers);
        $this->assertNotContains('CT-2026-0001', $c2Numbers);
    }

    public function test_marker_categorization_and_colors(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $response = $this->actingAs($admin)->getJson('/global-map/data');

        $fleet = collect($response->json('fleet'))->keyBy('shipment_number');

        // CT-2026-0001 has active CUSTOMS_HOLD (OPEN) -> Coral Red (#EF4444)
        $this->assertSame('exception', $fleet['CT-2026-0001']['category']);
        $this->assertSame('#EF4444', $fleet['CT-2026-0001']['color']);
        $this->assertTrue($fleet['CT-2026-0001']['has_active_exception']);

        // CT-2026-0003 is DELIVERED -> Sage Green (#10B981)
        $this->assertSame('delivered', $fleet['CT-2026-0003']['category']);
        $this->assertSame('#10B981', $fleet['CT-2026-0003']['color']);

        // CT-2026-0005 is BOOKED / on-schedule -> Royal Blue (#2563EB)
        $this->assertSame('in_transit', $fleet['CT-2026-0005']['category']);
        $this->assertSame('#2563EB', $fleet['CT-2026-0005']['color']);

        // Create a standalone delayed shipment without active exceptions -> Warning Amber (#F59E0B)
        $carrier = Carrier::firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $destination = Location::where('code', 'NLRTM')->firstOrFail();

        $delayedShipment = Shipment::create([
            'shipment_number' => 'ST-TEST-DELAYED-ONLY',
            'customer_id' => $admin->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Industrial Equipment',
            'weight_kg' => 2000,
            'volume_cbm' => 5,
            'expected_departure' => now()->subDays(5),
            'expected_arrival' => now()->subDay(),
            'estimated_arrival' => now()->addHours(15),
            'current_status' => 'IN_TRANSIT',
            'is_delayed' => true,
            'delay_hours' => 39.0,
            'delay_severity' => 'HIGH',
            'delay_reason' => 'Vessel engine maintenance delay',
        ]);

        $freshResponse = $this->actingAs($admin)->getJson('/global-map/data');
        $freshFleet = collect($freshResponse->json('fleet'))->keyBy('shipment_number');

        $this->assertSame('delayed', $freshFleet['ST-TEST-DELAYED-ONLY']['category']);
        $this->assertSame('#F59E0B', $freshFleet['ST-TEST-DELAYED-ONLY']['color']);
    }

    public function test_global_map_status_filter_parameter(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        // 1. Delivered filter
        $deliveredResponse = $this->actingAs($admin)->getJson('/global-map/data?filter=delivered');
        $deliveredResponse->assertOk();
        $this->assertSame(1, $deliveredResponse->json('count'));
        $this->assertSame('CT-2026-0003', $deliveredResponse->json('fleet.0.shipment_number'));

        // 2. Exception filter
        $exceptionResponse = $this->actingAs($admin)->getJson('/global-map/data?filter=exception');
        $exceptionResponse->assertOk();
        $this->assertSame(2, $exceptionResponse->json('count')); // CT-2026-0001 and CT-2026-0002

        // 3. Delayed filter
        $delayedResponse = $this->actingAs($admin)->getJson('/global-map/data?filter=delayed');
        $delayedResponse->assertOk();
        $this->assertSame(2, $delayedResponse->json('count'));
    }

    public function test_sidebar_navigation_contains_global_map_link_for_all_roles(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();

        // All three roles see the Global Map navigation item
        $this->actingAs($admin)->get('/dashboard')->assertSee('Global Map');
        $this->actingAs($operator)->get('/dashboard')->assertSee('Global Map');
        $this->actingAs($customer)->get('/dashboard')->assertSee('Global Map');
    }

    public function test_global_map_blade_renders_search_feature_and_controls(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        $response = $this->actingAs($admin)->get('/global-map');
        $response->assertOk();
        $response->assertSee('id="map-search-input"', false);
        $response->assertSee('id="map-search-dropdown"', false);
        $response->assertSee('id="active-search-indicator"', false);
        $response->assertSee('id="map-search-clear-btn"', false);
        $response->assertSee('Ctrl K', false);
    }

    public function test_global_map_data_endpoint_supports_search_filter(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        // 1. Search by exact shipment number
        $searchResponse = $this->actingAs($admin)->getJson('/global-map/data?search=CT-2026-0001');
        $searchResponse->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('fleet.0.shipment_number', 'CT-2026-0001');

        // 2. Search by location code or name
        $rotterdamResponse = $this->actingAs($admin)->getJson('/global-map/data?search=NLRTM');
        $rotterdamResponse->assertOk();
        $rotterdamNumbers = collect($rotterdamResponse->json('fleet'))->pluck('shipment_number')->all();
        $this->assertContains('CT-2026-0001', $rotterdamNumbers);

        // 3. Customer scoping remains strictly enforced during search
        $customer1 = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customerUnauthorizedSearch = $this->actingAs($customer1)->getJson('/global-map/data?search=CT-2026-0002');
        $customerUnauthorizedSearch->assertOk()
            ->assertJsonPath('count', 0); // Customer 1 does NOT own CT-2026-0002
    }

    public function test_platform_enforces_sea_only_ocean_vessel_tracking(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        // 1. Location types exclude AIRPORT and CITY
        $this->assertSame(['PORT', 'WAREHOUSE'], Location::TYPES);

        // 2. All seeded shipments default exclusively to OCEAN mode
        foreach (Shipment::with(['carrier', 'originLocation', 'destinationLocation'])->get() as $shipment) {
            $this->assertSame('OCEAN', $shipment->transport_mode);
            $this->assertSame('Ocean Freight (Laut)', $shipment->transport_mode_details['label']);
        }

        // 3. Global map JSON emits Kapal vessel labels and OCEAN mode
        $mapData = $this->actingAs($admin)->getJson('/global-map/data');
        $mapData->assertOk();
        foreach ($mapData->json('fleet') as $vessel) {
            $this->assertSame('OCEAN', $vessel['transport_mode']);
            $this->assertStringStartsWith('Kapal', $vessel['marker_label']);
        }

        // 4. Dashboard and Shipments pages do not expose Air or Land filters
        $dashboard = $this->actingAs($admin)->get('/dashboard');
        $dashboard->assertOk()
            ->assertSee('Laut / Ocean Freight')
            ->assertDontSee('Udara / Air Freight')
            ->assertDontSee('Darat / Land & Rail');

        $shipments = $this->actingAs($admin)->get('/shipments');
        $shipments->assertOk()
            ->assertSee('Ocean Freight')
            ->assertDontSee('Udara / Air Freight')
            ->assertDontSee('Darat / Land & Rail');
    }
}
