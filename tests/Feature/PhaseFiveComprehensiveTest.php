<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseFiveComprehensiveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /*
    |--------------------------------------------------------------------------
    | 1. Sidebar Navigation Structure & Visual Pill Refinements
    |--------------------------------------------------------------------------
    */
    public function test_sidebar_navigation_renders_refined_sections_and_active_pills_for_admin(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        // Admin view contains Main Menu and Administration with Warehouses and Users
        $adminResponse = $this->actingAs($admin)->get('/dashboard');
        $adminResponse->assertOk();
        $adminResponse->assertSee('MAIN MENU (MENU UTAMA)');
        $adminResponse->assertSee('ADMINISTRATION (ADMINISTRASI)');
        $adminResponse->assertSee('Dashboard');
        $adminResponse->assertSee('Shipments');
        $adminResponse->assertSee('Global Map');
        $adminResponse->assertSee('Reports');
        $adminResponse->assertSee('Notifications');
        $adminResponse->assertSee('Carriers');
        $adminResponse->assertSee('Locations / Hubs');
        $adminResponse->assertSee('Warehouses');
        $adminResponse->assertSee('Users');
        $adminResponse->assertSee('Audit Logs');
    }

    public function test_sidebar_navigation_hides_administration_for_customer(): void
    {
        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();

        // Customer view does NOT see Administration or Users
        $customerResponse = $this->actingAs($customer)->get('/dashboard');
        $customerResponse->assertOk();
        $customerResponse->assertSee('MAIN MENU (MENU UTAMA)');
        $customerResponse->assertDontSee('ADMINISTRATION (ADMINISTRASI)');
        $customerResponse->assertDontSee('Warehouses');
        $customerResponse->assertDontSee('Users');
    }

    public function test_locations_and_warehouses_pages_filter_distinctly_by_type(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        Location::create([
            'name' => 'Gudang Berikat Uji Tanjung Priok',
            'code' => 'IDJKT-TSTWH',
            'type' => 'WAREHOUSE',
            'country' => 'Indonesia',
            'latitude' => -6.1085000,
            'longitude' => 106.8850000,
        ]);

        // 1. Locations / Hubs displays PORT entries only
        $portsResponse = $this->actingAs($admin)->get('/locations');
        $portsResponse->assertOk()
            ->assertSee('Maritime Ports & Hubs')
            ->assertSee('Port of Rotterdam')
            ->assertDontSee('Gudang Berikat Uji Tanjung Priok');

        // 2. Warehouses displays WAREHOUSE entries only
        $warehousesResponse = $this->actingAs($admin)->get('/locations?type=WAREHOUSE');
        $warehousesResponse->assertOk()
            ->assertSee('Bonded Port Warehouses')
            ->assertSee('Gudang Berikat Uji Tanjung Priok')
            ->assertDontSee('Port of Rotterdam');
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Role-Aware Analytics Dashboard (Chart.js & Live Metrics)
    |--------------------------------------------------------------------------
    */
    public function test_analytics_dashboard_computes_kpis_and_renders_charts(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $customer = User::where('email', 'customer@cargotrace.test')->firstOrFail();

        // Admin sees global metrics and charts
        $adminResponse = $this->actingAs($admin)->get('/dashboard');
        $adminResponse->assertOk();
        $adminResponse->assertViewHas('totalShipments', 6);
        $adminResponse->assertViewHas('onTimeRate');
        $adminResponse->assertViewHas('statusCounts');
        $adminResponse->assertViewHas('carrierCounts');
        $adminResponse->assertSee('id="statusChart"', false);
        $adminResponse->assertSee('id="carrierChart"', false);
        $adminResponse->assertSee('Operations Analytics Dashboard');

        // Customer sees metrics strictly scoped to own shipments
        $customerResponse = $this->actingAs($customer)->get('/dashboard');
        $customerResponse->assertOk();
        $customerResponse->assertViewHas('totalShipments', 3);
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Admin User Management CRUD & Self-Deletion Guard
    |--------------------------------------------------------------------------
    */
    public function test_user_management_crud_and_self_deletion_protection(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();

        // Operator cannot access /users (403)
        $this->actingAs($operator)->get('/users')->assertForbidden();
        $this->actingAs($operator)->post('/users', [])->assertForbidden();

        // Admin can list users
        $indexResponse = $this->actingAs($admin)->get('/users');
        $indexResponse->assertOk();
        $indexResponse->assertSee('User and Access Management');

        // Admin can create a new user
        $createResponse = $this->actingAs($admin)->post('/users', [
            'name' => 'New Regional Operator',
            'email' => 'new.op@saniatrace.test',
            'password' => 'password123',
            'role' => 'operator',
        ]);
        $createResponse->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'new.op@saniatrace.test', 'role' => 'operator']);

        $createdUser = User::where('email', 'new.op@saniatrace.test')->firstOrFail();

        // Admin can update the user
        $updateResponse = $this->actingAs($admin)->put("/users/{$createdUser->id}", [
            'name' => 'Updated Regional Operator',
            'email' => 'new.op@saniatrace.test',
            'role' => 'admin',
        ]);
        $updateResponse->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['id' => $createdUser->id, 'role' => 'admin']);

        // Admin CANNOT delete their own account
        $selfDeleteResponse = $this->actingAs($admin)->delete("/users/{$admin->id}");
        $selfDeleteResponse->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin CAN delete another user
        $deleteOtherResponse = $this->actingAs($admin)->delete("/users/{$createdUser->id}");
        $deleteOtherResponse->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | 4. Operational Reports & CSV Export
    |--------------------------------------------------------------------------
    */
    public function test_reports_page_renders_metrics_and_exports_csv(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        // 1. Report view loads with carrier performance and SLA metrics
        $response = $this->actingAs($admin)->get('/reports');
        $response->assertOk();
        $response->assertSee('Operational SLA and Exception Reports');
        $response->assertSee('Carrier Performance and Reliability Benchmark');
        $response->assertSee('Export CSV');
        $response->assertSee('Print Report');

        // 2. CSV Export stream returns valid CSV structure
        $exportResponse = $this->actingAs($admin)->get('/reports/export');
        $exportResponse->assertOk();
        $this->assertStringContainsString('text/csv', $exportResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('SANIATRACE OPERATIONAL SLA & EXCEPTION REPORT', $exportResponse->streamedContent());
        $this->assertStringContainsString('CARRIER PERFORMANCE BREAKDOWN', $exportResponse->streamedContent());
        $this->assertStringContainsString('Maersk Line', $exportResponse->streamedContent());
    }

    /*
    |--------------------------------------------------------------------------
    | 5. Server-Side Search, Multi-Criteria Filtering, and Sorting on Shipments
    |--------------------------------------------------------------------------
    */
    public function test_shipments_search_filtering_and_sorting(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        // Search by shipment number
        $searchResponse = $this->actingAs($admin)->get('/shipments?search=CT-2026-0001');
        $searchResponse->assertOk();
        $searchResponse->assertSee('CT-2026-0001');
        $searchResponse->assertDontSee('CT-2026-0002');

        // Filter by status DELIVERED
        $statusResponse = $this->actingAs($admin)->get('/shipments?status=DELIVERED');
        $statusResponse->assertOk();
        $statusResponse->assertSee('CT-2026-0003');
        $statusResponse->assertDontSee('CT-2026-0001');

        // Filter by delay_status delayed
        $delayResponse = $this->actingAs($admin)->get('/shipments?delay_status=delayed');
        $delayResponse->assertOk();
        $delayResponse->assertSee('CT-2026-0001');

        // Sort by expected_arrival
        $sortResponse = $this->actingAs($admin)->get('/shipments?sort=expected_arrival');
        $sortResponse->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | 6. Complete Laravel Sanctum REST API Endpoints
    |--------------------------------------------------------------------------
    */
    public function test_sanctum_rest_api_authentication_and_protected_resources(): void
    {
        // 1. Register via API
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'API Customer Test',
            'email' => 'api.customer@saniatrace.test',
            'password' => 'secret1234',
        ]);
        $registerResponse->assertStatus(201)
            ->assertJsonStructure(['message', 'user', 'access_token', 'token_type']);

        $token = $registerResponse->json('access_token');

        // 2. Access /api/user with Bearer token
        $userResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/user');
        $userResponse->assertOk()
            ->assertJsonPath('user.email', 'api.customer@saniatrace.test');

        // 3. Logout / revoke token
        $logoutResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout');
        $logoutResponse->assertOk()
            ->assertJsonPath('message', 'Successfully logged out and revoked access token.');

        $this->app['auth']->forgetGuards();

        // 4. Token is now invalid (401)
        $invalidResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/user');
        $invalidResponse->assertStatus(401);

        // 5. Login with seeded admin
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@saniatrace.test',
            'password' => 'password',
        ]);
        $loginResponse->assertOk()
            ->assertJsonStructure(['access_token']);

        $adminToken = $loginResponse->json('access_token');

        // 6. List shipments via API
        $shipmentsResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/shipments?status=IN_TRANSIT');
        $shipmentsResponse->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);

        // 7. Get specific shipment details
        $firstShipment = Shipment::firstOrFail();
        $detailResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson("/api/shipments/{$firstShipment->id}");
        $detailResponse->assertOk()
            ->assertJsonPath('data.shipment_number', $firstShipment->shipment_number);

        // 8. Create new shipment via API
        $carrier = Carrier::firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $destination = Location::where('code', 'NLRTM')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();

        $createShipmentResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson('/api/shipments', [
                'customer_id' => $customer->id,
                'carrier_id' => $carrier->id,
                'origin_location_id' => $origin->id,
                'destination_location_id' => $destination->id,
                'cargo_type' => 'Robotics Components',
                'weight_kg' => 5400.0,
                'volume_cbm' => 18.0,
                'expected_departure' => now()->addDays(2)->toIso8601String(),
                'expected_arrival' => now()->addDays(16)->toIso8601String(),
                'estimated_arrival' => now()->addDays(16)->toIso8601String(),
                'items' => [
                    [
                        'description' => 'Robotics Components',
                        'quantity' => 10,
                        'unit' => 'crates',
                        'weight_kg' => 5400.0,
                    ],
                ],
            ]);
        $createShipmentResponse->assertStatus(201)
            ->assertJsonPath('data.cargo_type', 'Robotics Components');

        $createdShipmentId = $createShipmentResponse->json('data.id');

        // 9. Append tracking event via API
        $trackingResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/shipments/{$createdShipmentId}/tracking", [
                'event_type' => 'BOOKING_CONFIRMED',
                'status' => 'BOOKED',
                'event_timestamp' => now()->toIso8601String(),
                'location_name' => 'Tanjung Priok Container Terminal',
                'latitude' => -6.1018,
                'longitude' => 106.8833,
                'description' => 'Vessel space confirmed and booked.',
            ]);
        $trackingResponse->assertStatus(201);

        // 10. Report exception via API
        $exceptionResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/shipments/{$createdShipmentId}/exceptions", [
                'type' => 'WEATHER_DELAY',
                'severity' => 'MEDIUM',
                'description' => 'Severe swell delaying harbor tug operation.',
                'detected_at' => now()->toIso8601String(),
            ]);
        $exceptionResponse->assertStatus(201);

        $exceptionId = $exceptionResponse->json('data.id');

        // 11. Update exception via API
        $resolveResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->patchJson("/api/exceptions/{$exceptionId}", [
                'status' => 'RESOLVED',
                'resolution_notes' => 'Sea conditions moderated; pilot boarded vessel.',
            ]);
        $resolveResponse->assertOk()
            ->assertJsonPath('data.status', 'RESOLVED');

        // 12. Master data API: Carriers & Locations
        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/carriers')
            ->assertOk()
            ->assertJsonStructure(['data']);

        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/locations?type=PORT')
            ->assertOk()
            ->assertJsonStructure(['data']);

        // 13. API Error handling (404 on missing resource, 422 on invalid payload)
        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/shipments/9999999')
            ->assertStatus(404)
            ->assertJsonPath('message', 'The requested resource was not found.');

        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson('/api/shipments', ['cargo_type' => 'Incomplete payload'])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors']);
    }

    /*
    |--------------------------------------------------------------------------
    | 7. Sanctum API Customer Scoping & RBAC Enforcement
    |--------------------------------------------------------------------------
    */
    public function test_sanctum_api_enforces_strict_customer_scoping_and_rbac(): void
    {
        $customer1 = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->firstOrFail();

        $c1Token = $customer1->createToken('c1_token')->plainTextToken;
        $c2Token = $customer2->createToken('c2_token')->plainTextToken;

        // Customer 1 only sees their 3 consignments
        $c1Shipments = $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->getJson('/api/shipments');
        $c1Shipments->assertOk();
        $this->assertCount(3, $c1Shipments->json('data'));

        $c1ShipmentNumbers = collect($c1Shipments->json('data'))->pluck('shipment_number')->all();
        $this->assertContains('CT-2026-0001', $c1ShipmentNumbers);
        $this->assertNotContains('CT-2026-0002', $c1ShipmentNumbers);

        // Customer 1 accessing Customer 2's shipment details receives 403 Forbidden
        $c2Shipment = Shipment::where('customer_id', $customer2->id)->firstOrFail();
        $forbiddenResponse = $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->getJson("/api/shipments/{$c2Shipment->id}");
        $forbiddenResponse->assertStatus(403);

        // Customer cannot create shipments or carriers (403)
        $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->postJson('/api/shipments', ['shipment_number' => 'ST-HACK'])
            ->assertStatus(403);

        $this->withHeader('Authorization', "Bearer {$c1Token}")
            ->postJson('/api/carriers', ['name' => 'Fake Carrier', 'code' => 'FAKE'])
            ->assertStatus(403);
    }

    public function test_dashboard_kpi_cards_are_clickable_and_shipments_exception_filter_works(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();

        $dashboard = $this->actingAs($admin)->get('/dashboard');
        $dashboard->assertOk()
            ->assertSee(route('shipments.index'), false)
            ->assertSee(route('shipments.index', ['status' => 'IN_TRANSIT']), false)
            ->assertSee(route('shipments.index', ['status' => 'DELIVERED']), false)
            ->assertSee(route('shipments.index', ['delay_status' => 'delayed']), false)
            ->assertSee(route('shipments.index', ['exception' => 'open']), false)
            ->assertSee(route('reports.index'), false);

        // Verify ?exception=open filters only shipments with OPEN or INVESTIGATING exceptions
        $openExcResponse = $this->actingAs($admin)->get('/shipments?exception=open');
        $openExcResponse->assertOk()
            ->assertSee('CT-2026-0001')
            ->assertSee('CT-2026-0002')
            ->assertDontSee('CT-2026-0004')
            ->assertDontSee('CT-2026-0005');

        // Verify ?delay_status=delayed filters delayed shipments
        $delayedResponse = $this->actingAs($admin)->get('/shipments?delay_status=delayed');
        $delayedResponse->assertOk()
            ->assertSee('CT-2026-0001')
            ->assertDontSee('CT-2026-0005');
    }
}
