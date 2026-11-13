<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\EtaService;
use App\Services\ShipmentService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinalShipmentLifecycleAndEtaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * 1. Shipment creation with nested shipment_items succeeds (201) and records initial event & audit log.
     */
    public function test_shipment_creation_with_nested_items_and_initial_tracking(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $adminToken = $admin->createToken('admin-test')->plainTextToken;

        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();
        $carrier = Carrier::firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $destination = Location::where('code', 'NLRTM')->firstOrFail();

        $departure = now()->addDays(1);
        $arrival = now()->addDays(14);

        $payload = [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Medical Equipment',
            'weight_kg' => 3200.50,
            'volume_cbm' => 14.20,
            'expected_departure' => $departure->toIso8601String(),
            'expected_arrival' => $arrival->toIso8601String(),
            'estimated_arrival' => $arrival->toIso8601String(),
            'items' => [
                [
                    'description' => 'Diagnostic Imaging Scanner Units',
                    'quantity' => 4,
                    'unit' => 'units',
                    'weight_kg' => 3200.50,
                ],
            ],
        ];

        $response = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson('/api/shipments', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.cargo_type', 'Medical Equipment')
            ->assertJsonPath('data.current_status', 'CREATED');

        $shipmentId = $response->json('data.id');
        $shipmentNumber = $response->json('data.shipment_number');

        $this->assertMatchesRegularExpression('/^CT-\d{4}-\d{6}$/', $shipmentNumber);

        // Verify database records
        $this->assertDatabaseHas('shipments', [
            'id' => $shipmentId,
            'shipment_number' => $shipmentNumber,
            'current_status' => 'CREATED',
        ]);

        $this->assertDatabaseHas('shipment_items', [
            'shipment_id' => $shipmentId,
            'description' => 'Diagnostic Imaging Scanner Units',
            'quantity' => 4,
        ]);

        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $shipmentId,
            'event_type' => 'ORDER_CREATED',
            'status' => 'CREATED',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => Shipment::class,
            'auditable_id' => $shipmentId,
            'action' => 'shipment.created',
        ]);
    }

    /**
     * 2. Invalid shipment payload returns 422 with clear validation field errors.
     */
    public function test_invalid_shipment_payload_returns_422(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $adminToken = $admin->createToken('admin-test')->plainTextToken;

        $origin = Location::firstOrFail();

        // Destination identical to origin, negative weight, missing items
        $response = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson('/api/shipments', [
                'origin_location_id' => $origin->id,
                'destination_location_id' => $origin->id,
                'weight_kg' => -50,
                'items' => [],
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'destination_location_id',
                'weight_kg',
                'items',
                'customer_id',
                'carrier_id',
                'cargo_type',
            ]);
    }

    /**
     * 3. Invalid status transitions are rejected by ShipmentService and API endpoints.
     */
    public function test_status_machine_transitions_and_admin_override(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $adminToken = $admin->createToken('admin-test')->plainTextToken;

        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $operatorToken = $operator->createToken('operator-test')->plainTextToken;

        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();
        $carrier = Carrier::firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $dest = Location::where('code', 'NLRTM')->firstOrFail();

        // Create initial shipment in CREATED status
        /** @var ShipmentService $shipmentService */
        $shipmentService = app(ShipmentService::class);
        $shipment = $shipmentService->createShipment([
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'cargo_type' => 'State Machine Test Cargo',
            'weight_kg' => 1000.0,
            'volume_cbm' => 5.0,
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
            'items' => [['description' => 'Test Item', 'quantity' => 1, 'unit' => 'box', 'weight_kg' => 1000.0]],
        ], $admin);

        $basePayload = [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'cargo_type' => 'State Machine Test Cargo',
            'weight_kg' => 1000.0,
            'volume_cbm' => 5.0,
            'expected_departure' => now()->addDay()->toIso8601String(),
            'expected_arrival' => now()->addDays(5)->toIso8601String(),
            'estimated_arrival' => now()->addDays(5)->toIso8601String(),
            'items' => [['description' => 'Test Item', 'quantity' => 1, 'unit' => 'box', 'weight_kg' => 1000.0]],
        ];

        // 3a. Jumping from CREATED directly to DELIVERED is rejected (422)
        $invalidJumpResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->putJson("/api/shipments/{$shipment->id}", array_merge($basePayload, [
                'current_status' => 'DELIVERED',
            ]));
        $invalidJumpResponse->assertStatus(422)
            ->assertJsonValidationErrors(['current_status']);

        // 3b. Step-by-step valid transitions: CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED
        foreach (['BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $validStatus) {
            $validTransition = $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->putJson("/api/shipments/{$shipment->id}", array_merge($basePayload, [
                    'current_status' => $validStatus,
                ]));
            $validTransition->assertOk()
                ->assertJsonPath('data.current_status', $validStatus);
        }

        $shipment->refresh();
        $this->assertEquals('DELIVERED', $shipment->current_status);

        // 3c. Reverting from DELIVERED -> IN_TRANSIT without admin override is rejected (422)
        $revertWithoutOverride = $this->withHeader('Authorization', "Bearer {$operatorToken}")
            ->putJson("/api/shipments/{$shipment->id}", array_merge($basePayload, [
                'current_status' => 'IN_TRANSIT',
                'admin_override' => false,
            ]));
        $revertWithoutOverride->assertStatus(422)
            ->assertJsonValidationErrors(['current_status']);

        // 3d. Admin can revert DELIVERED -> IN_TRANSIT with explicit admin_override: true
        $revertWithAdminOverride = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->putJson("/api/shipments/{$shipment->id}", array_merge($basePayload, [
                'current_status' => 'IN_TRANSIT',
                'admin_override' => true,
            ]));
        $revertWithAdminOverride->assertOk()
            ->assertJsonPath('data.current_status', 'IN_TRANSIT');
    }

    /**
     * 4. Adding chronological tracking events works; out-of-order past timestamps are rejected (422).
     */
    public function test_chronological_tracking_and_out_of_order_rejection(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $adminToken = $admin->createToken('admin-test')->plainTextToken;

        $shipment = Shipment::where('current_status', 'CREATED')->firstOrFail();
        $now = now();

        // 4a. Add valid first milestone
        $event1Response = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/shipments/{$shipment->id}/tracking", [
                'event_type' => 'BOOKING_CONFIRMED',
                'status' => 'BOOKED',
                'event_timestamp' => $now->toIso8601String(),
                'location_name' => 'Tanjung Priok Container Terminal',
                'latitude' => -6.1018,
                'longitude' => 106.8833,
                'description' => 'Vessel space booked.',
            ]);
        $event1Response->assertStatus(201);

        // 4b. Add second milestone later in time (chronological) -> succeeds
        $event2Response = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/shipments/{$shipment->id}/tracking", [
                'event_type' => 'CARGO_PICKED_UP',
                'status' => 'PICKED_UP',
                'event_timestamp' => $now->copy()->addHours(6)->toIso8601String(),
                'location_name' => 'Tanjung Priok Gate 3',
                'latitude' => -6.1025,
                'longitude' => 106.8845,
                'description' => 'Container sealed.',
            ]);
        $event2Response->assertStatus(201);

        // 4c. Attempt to add out-of-order past milestone earlier than the latest event -> rejected (422)
        $pastEventResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/shipments/{$shipment->id}/tracking", [
                'event_type' => 'CHECKPOINT_ANOMALY',
                'event_timestamp' => $now->copy()->subHours(2)->toIso8601String(),
                'location_name' => 'Tanjung Priok Pre-Gate',
                'description' => 'Out of order timestamp.',
            ]);
        $pastEventResponse->assertStatus(422)
            ->assertJsonValidationErrors(['event_timestamp']);
    }

    /**
     * 5. Deterministic ETA & Delay classification rules (LOW, MEDIUM, HIGH) & threshold behavior.
     */
    public function test_deterministic_eta_delay_engine_classifications_and_threshold(): void
    {
        /** @var EtaService $etaService */
        $etaService = app(EtaService::class);
        $shipment = Shipment::firstOrFail();

        $baseExpected = Carbon::parse('2026-06-01 12:00:00');
        $shipment->expected_arrival = $baseExpected;

        // 5a. On-time consignment: estimated <= expected
        $shipment->estimated_arrival = $baseExpected->copy();
        $etaService->evaluateShipmentDelay($shipment);
        $this->assertFalse($shipment->is_delayed);
        $this->assertEquals(0.00, (float) $shipment->delay_hours);
        $this->assertNull($shipment->delay_severity);

        // 5b. LOW delay: <= 6.00 hours variance
        $shipment->estimated_arrival = $baseExpected->copy()->addHours(4);
        $etaService->evaluateShipmentDelay($shipment);
        $this->assertTrue($shipment->is_delayed);
        $this->assertEquals(4.00, (float) $shipment->delay_hours);
        $this->assertEquals('LOW', $shipment->delay_severity);
        $this->assertStringContainsString('tolerance threshold of 12h', $shipment->delay_reason);

        // 5c. MEDIUM delay: > 6.00 and <= 24.00 hours variance
        $shipment->estimated_arrival = $baseExpected->copy()->addHours(18);
        $etaService->evaluateShipmentDelay($shipment);
        $this->assertTrue($shipment->is_delayed);
        $this->assertEquals(18.00, (float) $shipment->delay_hours);
        $this->assertEquals('MEDIUM', $shipment->delay_severity);
        $this->assertStringContainsString('Exceeds platform threshold of 12h', $shipment->delay_reason);

        // 5d. HIGH delay: > 24.00 hours variance
        $shipment->estimated_arrival = $baseExpected->copy()->addHours(36);
        $etaService->evaluateShipmentDelay($shipment);
        $this->assertTrue($shipment->is_delayed);
        $this->assertEquals(36.00, (float) $shipment->delay_hours);
        $this->assertEquals('HIGH', $shipment->delay_severity);

        // 5e. Configurable threshold test
        config(['cargotrace.delay_threshold_hours' => 48]);
        $etaService->evaluateShipmentDelay($shipment);
        $this->assertStringContainsString('tolerance threshold of 48h', $shipment->delay_reason);
    }

    /**
     * 6. Exception workflow (OPEN -> INVESTIGATING -> RESOLVED) and setting resolved_at.
     */
    public function test_exception_lifecycle_workflow_sets_resolved_at(): void
    {
        $admin = User::where('email', 'admin@saniatrace.test')->firstOrFail();
        $adminToken = $admin->createToken('admin-test')->plainTextToken;

        $shipment = Shipment::firstOrFail();

        // 6a. Report new exception -> OPEN
        $reportResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/shipments/{$shipment->id}/exceptions", [
                'type' => 'CUSTOMS_HOLD',
                'severity' => 'HIGH',
                'description' => 'Container flagged for secondary customs scan at destination terminal.',
                'detected_at' => now()->toIso8601String(),
            ]);
        $reportResponse->assertStatus(201)
            ->assertJsonPath('data.status', 'OPEN')
            ->assertJsonPath('data.type', 'CUSTOMS_HOLD');

        $exceptionId = $reportResponse->json('data.id');

        $exception = ShipmentException::findOrFail($exceptionId);
        $this->assertEquals('OPEN', $exception->status);
        $this->assertNull($exception->resolved_at);

        // 6b. Transition OPEN -> INVESTIGATING
        $investigateResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->patchJson("/api/exceptions/{$exceptionId}", [
                'status' => 'INVESTIGATING',
                'resolution_notes' => 'Customs liaison contacted; documentation uploaded.',
            ]);
        $investigateResponse->assertOk()
            ->assertJsonPath('data.status', 'INVESTIGATING');

        $exception->refresh();
        $this->assertEquals('INVESTIGATING', $exception->status);
        $this->assertNull($exception->resolved_at);

        // 6c. Transition INVESTIGATING -> RESOLVED -> sets resolved_at
        $resolveResponse = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->patchJson("/api/exceptions/{$exceptionId}", [
                'status' => 'RESOLVED',
                'resolution_notes' => 'Customs clearance greenlight granted. Container released.',
            ]);
        $resolveResponse->assertOk()
            ->assertJsonPath('data.status', 'RESOLVED');

        $exception->refresh();
        $this->assertEquals('RESOLVED', $exception->status);
        $this->assertNotNull($exception->resolved_at);
        $this->assertStringContainsString('Customs clearance greenlight granted', $exception->description);

        // 6d. Terminal RESOLVED cannot be transitioned back to OPEN (422)
        $invalidReopen = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->patchJson("/api/exceptions/{$exceptionId}", [
                'status' => 'OPEN',
            ]);
        $invalidReopen->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }
}
