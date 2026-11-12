<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PhaseOneSchemaAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_cargotrace_config_exposes_scenario_parameters(): void
    {
        $this->assertSame(12, config('cargotrace.delay_threshold_hours'));
        $this->assertSame('Southeast Asia -> Europe', config('cargotrace.primary_route'));
        $this->assertSame('CUSTOMS_HOLD', config('cargotrace.primary_exception'));
        $this->assertSame('On-Time Delivery Rate', config('cargotrace.primary_kpi'));
    }

    public function test_database_seeder_populates_all_nine_tables_and_relationships(): void
    {
        $this->seed();

        $this->assertGreaterThanOrEqual(4, User::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@saniatrace.test']);
        $this->assertDatabaseHas('users', ['email' => 'admin@cargotrace.test']);
        $this->assertDatabaseCount('carriers', 4);
        $this->assertDatabaseCount('locations', 6);
        $this->assertDatabaseCount('shipments', 6);
        $this->assertGreaterThanOrEqual(10, ShipmentItem::count());
        $this->assertGreaterThanOrEqual(15, TrackingEvent::count());
        $this->assertGreaterThanOrEqual(3, ShipmentException::count());
        $this->assertGreaterThanOrEqual(4, Notification::count());
        $this->assertGreaterThanOrEqual(6, AuditLog::count());

        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $customer1 = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($operator->isOperator());
        $this->assertTrue($customer1->isCustomer());
        $this->assertTrue($customer2->isCustomer());

        $this->assertSame(3, $customer1->shipments()->count());
        $this->assertSame(3, $customer2->shipments()->count());

        $delayedCount = Shipment::where('is_delayed', true)->count();
        $this->assertGreaterThanOrEqual(2, $delayedCount);

        $firstShipment = Shipment::with([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'items',
            'trackingEvents.creator',
            'exceptions.reporter',
            'notifications',
        ])->where('shipment_number', 'CT-2026-0001')->firstOrFail();

        $this->assertInstanceOf(User::class, $firstShipment->customer);
        $this->assertInstanceOf(Carrier::class, $firstShipment->carrier);
        $this->assertInstanceOf(Location::class, $firstShipment->originLocation);
        $this->assertInstanceOf(Location::class, $firstShipment->destinationLocation);
        $this->assertNotEmpty($firstShipment->items);
        $this->assertNotEmpty($firstShipment->trackingEvents);
        $this->assertNotEmpty($firstShipment->exceptions);
        $this->assertNotEmpty($firstShipment->notifications);
    }

    public function test_role_middleware_enforces_server_side_authorization(): void
    {
        Route::middleware(['web', 'auth', 'role:admin,operator'])
            ->get('/_test-ops-only', fn () => response('OK'));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($admin)->get('/_test-ops-only')->assertOk();
        $this->actingAs($operator)->get('/_test-ops-only')->assertOk();
        $this->actingAs($customer)->get('/_test-ops-only')->assertForbidden();
    }

    public function test_dashboard_displays_user_identity_and_role_badge(): void
    {
        $operator = User::factory()->create([
            'name' => 'Ops Tester',
            'email' => 'ops-tester@cargotrace.test',
            'role' => User::ROLE_OPERATOR,
        ]);

        $response = $this->actingAs($operator)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Ops Tester');
        $response->assertSee('ops-tester@cargotrace.test');
        $response->assertSee('OPERATOR');
    }
}
