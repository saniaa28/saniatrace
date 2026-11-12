<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\TrackingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PhaseThreeTrackingAndEtaEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_eta_service_classifies_delays_and_severities_deterministically(): void
    {
        /** @var EtaService $etaService */
        $etaService = app(EtaService::class);

        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();
        $carrier = Carrier::firstOrFail();
        $origin = Location::where('code', 'IDJKT')->firstOrFail();
        $destination = Location::where('code', 'NLRTM')->firstOrFail();

        $baseDeparture = now()->addDay();
        $expectedArrival = $baseDeparture->copy()->addDays(10);

        // Scenario 1: On-time (Estimated Arrival == Expected Arrival)
        $shipmentOnTime = Shipment::create([
            'shipment_number' => 'ST-TEST-ONTIME',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Raw Materials',
            'weight_kg' => 1000,
            'volume_cbm' => 5,
            'expected_departure' => $baseDeparture,
            'expected_arrival' => $expectedArrival,
            'estimated_arrival' => $expectedArrival,
            'current_status' => 'CREATED',
        ]);
        $etaService->evaluateShipmentDelay($shipmentOnTime);
        $this->assertFalse($shipmentOnTime->is_delayed);
        $this->assertEquals(0, $shipmentOnTime->delay_hours);
        $this->assertNull($shipmentOnTime->delay_severity);

        // Scenario 2: LOW severity delay (4 hours variance)
        $shipmentLow = Shipment::create([
            'shipment_number' => 'ST-TEST-LOW',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Raw Materials',
            'weight_kg' => 1000,
            'volume_cbm' => 5,
            'expected_departure' => $baseDeparture,
            'expected_arrival' => $expectedArrival,
            'estimated_arrival' => $expectedArrival->copy()->addHours(4),
            'current_status' => 'CREATED',
        ]);
        $etaService->evaluateShipmentDelay($shipmentLow);
        $this->assertTrue($shipmentLow->is_delayed);
        $this->assertEquals(4.00, $shipmentLow->delay_hours);
        $this->assertSame('LOW', $shipmentLow->delay_severity);

        // Scenario 3: MEDIUM severity delay (16 hours variance)
        $shipmentMedium = Shipment::create([
            'shipment_number' => 'ST-TEST-MEDIUM',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Raw Materials',
            'weight_kg' => 1000,
            'volume_cbm' => 5,
            'expected_departure' => $baseDeparture,
            'expected_arrival' => $expectedArrival,
            'estimated_arrival' => $expectedArrival->copy()->addHours(16),
            'current_status' => 'CREATED',
        ]);
        $etaService->evaluateShipmentDelay($shipmentMedium);
        $this->assertTrue($shipmentMedium->is_delayed);
        $this->assertEquals(16.00, $shipmentMedium->delay_hours);
        $this->assertSame('MEDIUM', $shipmentMedium->delay_severity);

        // Scenario 4: HIGH severity delay (36 hours variance)
        $shipmentHigh = Shipment::create([
            'shipment_number' => 'ST-TEST-HIGH',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Raw Materials',
            'weight_kg' => 1000,
            'volume_cbm' => 5,
            'expected_departure' => $baseDeparture,
            'expected_arrival' => $expectedArrival,
            'estimated_arrival' => $expectedArrival->copy()->addHours(36),
            'current_status' => 'CREATED',
        ]);
        $etaService->evaluateShipmentDelay($shipmentHigh);
        $this->assertTrue($shipmentHigh->is_delayed);
        $this->assertEquals(36.00, $shipmentHigh->delay_hours);
        $this->assertSame('HIGH', $shipmentHigh->delay_severity);
        $this->assertStringContainsString('36h', $shipmentHigh->delay_reason);
    }

    public function test_tracking_service_enforces_chronological_ordering_and_append_only(): void
    {
        /** @var TrackingService $trackingService */
        $trackingService = app(TrackingService::class);

        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $shipment = Shipment::where('current_status', 'CREATED')->firstOrFail();

        $initialEventCount = $shipment->trackingEvents()->count();
        $latestEventTime = $shipment->trackingEvents()->latest('event_timestamp')->first()->event_timestamp;

        // Valid future chronological event
        $newEventTime = $latestEventTime->copy()->addHours(2);
        $event = $trackingService->addTrackingEvent($shipment, [
            'event_type' => 'CARRIER_BOOKED',
            'status' => 'BOOKED',
            'event_timestamp' => $newEventTime->format('Y-m-d H:i:s'),
            'location_name' => 'Port of Tanjung Priok',
            'description' => 'Container booking space secured aboard vessel.',
        ], $operator);

        $this->assertInstanceOf(TrackingEvent::class, $event);
        $this->assertSame($initialEventCount + 1, $shipment->trackingEvents()->count());
        $this->assertSame('BOOKED', $shipment->fresh()->current_status);

        // Reject event with timestamp earlier than the latest event
        $pastTimestamp = $newEventTime->copy()->subHours(5);
        $this->expectException(ValidationException::class);

        $trackingService->addTrackingEvent($shipment, [
            'event_type' => 'ILLEGAL_PAST_CHECKPOINT',
            'event_timestamp' => $pastTimestamp->format('Y-m-d H:i:s'),
            'location_name' => 'Port of Tanjung Priok',
        ], $operator);
    }

    public function test_exception_service_manages_lifecycle_and_appends_tracking_event(): void
    {
        /** @var ExceptionService $exceptionService */
        $exceptionService = app(ExceptionService::class);

        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $shipment = Shipment::firstOrFail();

        $initialEventsCount = $shipment->trackingEvents()->count();

        // 1. Report Exception
        $exception = $exceptionService->reportException($shipment, [
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'description' => 'Harmonized customs code dispute requiring chemical assay verification.',
            'location_name' => 'Port of Rotterdam',
        ], $operator);

        $this->assertInstanceOf(ShipmentException::class, $exception);
        $this->assertSame('OPEN', $exception->status);
        $this->assertNull($exception->resolved_at);

        // An EXCEPTION tracking event must be appended
        $this->assertSame($initialEventsCount + 1, $shipment->trackingEvents()->count());
        $latestEvent = $shipment->trackingEvents()->latest('id')->first();
        $this->assertSame('EXCEPTION', $latestEvent->event_type);
        $this->assertStringContainsString('CUSTOMS_HOLD', $latestEvent->description);

        // 2. Advance to INVESTIGATING
        $investigating = $exceptionService->updateExceptionStatus(
            $exception,
            'INVESTIGATING',
            'Broker engaged with Rotterdam customs inspector.',
            $operator
        );
        $this->assertSame('INVESTIGATING', $investigating->status);
        $this->assertNull($investigating->resolved_at);

        // 3. Reject invalid backward jump (INVESTIGATING -> OPEN)
        try {
            $exceptionService->updateExceptionStatus($exception, 'OPEN', null, $operator);
            $this->fail('Expected ValidationException when transitioning backward to OPEN.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('status', $e->errors());
        }

        // 4. Resolve exception
        $resolved = $exceptionService->updateExceptionStatus(
            $exception,
            'RESOLVED',
            'Inspection certificate validated, cargo cleared for onward discharge.',
            $operator
        );
        $this->assertSame('RESOLVED', $resolved->status);
        $this->assertNotNull($resolved->resolved_at);
        $this->assertStringContainsString('Inspection certificate validated', $resolved->description);
    }

    public function test_controllers_and_policies_protect_tracking_and_exceptions(): void
    {
        $operator = User::where('email', 'operator@saniatrace.test')->firstOrFail();
        $customer = User::where('email', 'customer@saniatrace.test')->firstOrFail();
        $shipment = Shipment::where('current_status', 'CREATED')->firstOrFail();

        // Customer cannot post tracking events or exceptions
        $this->actingAs($customer)->post("/shipments/{$shipment->id}/tracking-events", [
            'event_type' => 'UNAUTHORIZED_CHECKPOINT',
            'event_timestamp' => now()->addHour()->format('Y-m-d H:i:s'),
            'location_name' => 'Port of Tanjung Priok',
        ])->assertForbidden();

        $this->actingAs($customer)->post("/shipments/{$shipment->id}/exceptions", [
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'LOW',
            'description' => 'Unauthorized submission',
        ])->assertForbidden();

        // Operator CAN post tracking event
        $latestTime = $shipment->trackingEvents()->latest('event_timestamp')->first()->event_timestamp;
        $this->actingAs($operator)->post("/shipments/{$shipment->id}/tracking-events", [
            'event_type' => 'CARRIER_BOOKED',
            'status' => 'BOOKED',
            'event_timestamp' => $latestTime->copy()->addMinutes(30)->format('Y-m-d H:i:s'),
            'location_name' => 'Port of Tanjung Priok',
            'description' => 'Booking space verified by operator.',
        ])->assertRedirect("/shipments/{$shipment->id}");

        $this->assertSame('BOOKED', $shipment->fresh()->current_status);

        // Operator CAN report exception
        $this->actingAs($operator)->post("/shipments/{$shipment->id}/exceptions", [
            'type' => 'WEATHER_DELAY',
            'severity' => 'MEDIUM',
            'description' => 'Monsoon storm warning delayed channel entry.',
            'location_name' => 'Sunda Strait Corridor',
        ])->assertRedirect("/shipments/{$shipment->id}");

        $this->assertDatabaseHas('shipment_exceptions', [
            'shipment_id' => $shipment->id,
            'type' => 'WEATHER_DELAY',
            'severity' => 'MEDIUM',
            'status' => 'OPEN',
        ]);
    }
}
