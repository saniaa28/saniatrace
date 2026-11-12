<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PhaseTwoServiceAndPoliciesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_shipment_service_enforces_status_transition_state_machine(): void
    {
        /** @var ShipmentService $service */
        $service = app(ShipmentService::class);

        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();

        // Valid linear sequence does not throw
        $service->validateStatusTransition('CREATED', 'BOOKED');
        $service->validateStatusTransition('BOOKED', 'PICKED_UP');
        $service->validateStatusTransition('PICKED_UP', 'IN_TRANSIT');
        $service->validateStatusTransition('IN_TRANSIT', 'DELIVERED');

        // Invalid jump CREATED -> IN_TRANSIT throws ValidationException
        try {
            $service->validateStatusTransition('CREATED', 'IN_TRANSIT');
            $this->fail('Expected ValidationException for invalid status jump.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('current_status', $e->errors());
        }

        // Terminal DELIVERED cannot revert without admin override
        try {
            $service->validateStatusTransition('DELIVERED', 'IN_TRANSIT', false, $admin);
            $this->fail('Expected ValidationException when reverting DELIVERED without override.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('current_status', $e->errors());
        }

        // Operator cannot override terminal DELIVERED even if flag is true
        try {
            $service->validateStatusTransition('DELIVERED', 'IN_TRANSIT', true, $operator);
            $this->fail('Expected ValidationException when operator attempts terminal override.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('current_status', $e->errors());
        }

        // Admin WITH override can revert terminal DELIVERED
        $service->validateStatusTransition('DELIVERED', 'IN_TRANSIT', true, $admin);
        $this->assertTrue(true);
    }

    public function test_shipment_service_creates_and_updates_shipment_with_events_notifications_and_audit_logs(): void
    {
        /** @var ShipmentService $service */
        $service = app(ShipmentService::class);

        $operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $customer = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $carrier = Carrier::firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $destination = Location::where('code', 'NLRTM')->firstOrFail();

        $shipment = $service->createShipment([
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Solar Panels',
            'weight_kg' => 5000,
            'volume_cbm' => 20,
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(15),
            'estimated_arrival' => now()->addDays(15),
            'items' => [
                ['description' => 'PV Module Crate', 'quantity' => 20, 'unit' => 'crates', 'weight_kg' => 5000],
            ],
        ], $operator);

        $this->assertMatchesRegularExpression('/^CT-\d{4}-\d{6}$/', $shipment->shipment_number);
        $this->assertSame('CREATED', $shipment->current_status);
        $this->assertCount(1, $shipment->items);
        $this->assertCount(1, $shipment->trackingEvents);
        $this->assertSame('CREATED', $shipment->trackingEvents->first()->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'shipment.created',
            'auditable_type' => Shipment::class,
            'auditable_id' => $shipment->id,
            'user_id' => $operator->id,
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'shipment_id' => $shipment->id,
            'title' => "Shipment {$shipment->shipment_number} Created",
        ]);

        // Update shipment status to BOOKED and replace items
        $updated = $service->updateShipment($shipment, [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Solar Panels',
            'weight_kg' => 5200,
            'volume_cbm' => 21,
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(15),
            'estimated_arrival' => now()->addDays(15),
            'current_status' => 'BOOKED',
            'status_description' => 'Booked onto vessel Maersk Surabaya.',
            'items' => [
                ['description' => 'PV Module Crate A', 'quantity' => 10, 'unit' => 'crates', 'weight_kg' => 2600],
                ['description' => 'PV Module Crate B', 'quantity' => 10, 'unit' => 'crates', 'weight_kg' => 2600],
            ],
        ], $operator);

        $this->assertSame('BOOKED', $updated->current_status);
        $this->assertCount(2, $updated->items);
        $this->assertCount(2, $updated->trackingEvents);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'shipment.updated',
            'auditable_type' => Shipment::class,
            'auditable_id' => $shipment->id,
        ]);
    }

    public function test_customer_rbac_and_data_scoping(): void
    {
        $customer1 = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->firstOrFail();

        $ownShipment = Shipment::where('customer_id', $customer1->id)->firstOrFail();
        $otherShipment = Shipment::where('customer_id', $customer2->id)->firstOrFail();

        // Customer cannot access Admin-only or Operator routes
        $this->actingAs($customer1)->get('/carriers')->assertForbidden();
        $this->actingAs($customer1)->get('/locations')->assertForbidden();
        $this->actingAs($customer1)->get('/audit-logs')->assertForbidden();
        $this->actingAs($customer1)->get('/shipments/create')->assertForbidden();
        $this->actingAs($customer1)->get("/shipments/{$ownShipment->id}/edit")->assertForbidden();
        $this->actingAs($customer1)->delete("/shipments/{$ownShipment->id}")->assertForbidden();

        // Customer sees own shipment in index and show, but gets 403 for other customer's shipment
        $indexResponse = $this->actingAs($customer1)->get('/shipments');
        $indexResponse->assertOk();
        $indexResponse->assertSee($ownShipment->shipment_number);
        $indexResponse->assertDontSee($otherShipment->shipment_number);

        $this->actingAs($customer1)->get("/shipments/{$ownShipment->id}")->assertOk();
        $this->actingAs($customer1)->get("/shipments/{$otherShipment->id}")->assertForbidden();
    }

    public function test_operator_rbac_enforcement(): void
    {
        $operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $shipment = Shipment::firstOrFail();

        // Operator cannot access Admin-only routes
        $this->actingAs($operator)->get('/carriers')->assertForbidden();
        $this->actingAs($operator)->get('/locations')->assertForbidden();
        $this->actingAs($operator)->get('/audit-logs')->assertForbidden();
        $this->actingAs($operator)->delete("/shipments/{$shipment->id}")->assertForbidden();

        // Operator CAN access shipment index, create, show, edit
        $this->actingAs($operator)->get('/shipments')->assertOk();
        $this->actingAs($operator)->get('/shipments/create')->assertOk();
        $this->actingAs($operator)->get("/shipments/{$shipment->id}")->assertOk();
        $this->actingAs($operator)->get("/shipments/{$shipment->id}/edit")->assertOk();
    }

    public function test_admin_can_manage_carriers_locations_audit_logs_and_override_delivered_shipment(): void
    {
        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $deliveredShipment = Shipment::where('current_status', 'DELIVERED')->firstOrFail();
        $deliveredShipment->load('items');

        $this->actingAs($admin)->get('/carriers')->assertOk();
        $this->actingAs($admin)->get('/carriers/create')->assertOk();
        $this->actingAs($admin)->get('/locations')->assertOk();
        $this->actingAs($admin)->get('/locations/create')->assertOk();
        $this->actingAs($admin)->get('/audit-logs')->assertOk();

        // Create carrier
        $this->actingAs($admin)->post('/carriers', [
            'name' => 'Hapag-Lloyd',
            'code' => 'HLCU',
            'contact_email' => 'ops@hlcu.cargotrace.test',
            'is_active' => true,
        ])->assertRedirect('/carriers');

        $this->assertDatabaseHas('carriers', ['code' => 'HLCU']);

        // Create location
        $this->actingAs($admin)->post('/locations', [
            'name' => 'Port of Surabaya',
            'code' => 'IDSUB',
            'type' => 'PORT',
            'country' => 'Indonesia',
            'latitude' => -7.2000,
            'longitude' => 112.7333,
        ])->assertRedirect('/locations');

        $this->assertDatabaseHas('locations', ['code' => 'IDSUB']);

        // Override terminal DELIVERED shipment status back to IN_TRANSIT
        $this->actingAs($admin)->put("/shipments/{$deliveredShipment->id}", [
            'customer_id' => $deliveredShipment->customer_id,
            'carrier_id' => $deliveredShipment->carrier_id,
            'origin_location_id' => $deliveredShipment->origin_location_id,
            'destination_location_id' => $deliveredShipment->destination_location_id,
            'cargo_type' => $deliveredShipment->cargo_type,
            'weight_kg' => $deliveredShipment->weight_kg,
            'volume_cbm' => $deliveredShipment->volume_cbm,
            'expected_departure' => $deliveredShipment->expected_departure->format('Y-m-d H:i:s'),
            'expected_arrival' => $deliveredShipment->expected_arrival->format('Y-m-d H:i:s'),
            'estimated_arrival' => $deliveredShipment->estimated_arrival->format('Y-m-d H:i:s'),
            'current_status' => 'IN_TRANSIT',
            'admin_override' => '1',
            'status_description' => 'Reopened for customs audit adjustment.',
            'items' => $deliveredShipment->items->map(fn ($i) => [
                'description' => $i->description,
                'quantity' => $i->quantity,
                'unit' => $i->unit,
                'weight_kg' => $i->weight_kg,
            ])->toArray(),
        ])->assertRedirect("/shipments/{$deliveredShipment->id}");

        $this->assertSame('IN_TRANSIT', $deliveredShipment->fresh()->current_status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'shipment.admin_override',
            'auditable_id' => $deliveredShipment->id,
        ]);
    }

    public function test_notifications_are_scoped_to_authenticated_user(): void
    {
        $customer1 = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->firstOrFail();

        $c1Notification = Notification::where('user_id', $customer1->id)->whereNull('read_at')->firstOrFail();
        $c2Notification = Notification::where('user_id', $customer2->id)->firstOrFail();

        $this->actingAs($customer1)->get('/notifications')->assertOk();

        // Cannot mark another user's notification as read
        $this->actingAs($customer1)
            ->patch("/notifications/{$c2Notification->id}/read")
            ->assertForbidden();

        // Can mark own notification as read
        $this->actingAs($customer1)
            ->patch("/notifications/{$c1Notification->id}/read")
            ->assertRedirect();

        $this->assertNotNull($c1Notification->fresh()->read_at);
    }
}
