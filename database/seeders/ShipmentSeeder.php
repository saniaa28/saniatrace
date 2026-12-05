<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    /**
     * Seed realistic shipments, items, tracking events, exceptions, notifications, and audit logs.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();
        $operator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $customer1 = User::where('email', 'customer@cargotrace.test')->firstOrFail();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->firstOrFail();

        $carriers = Carrier::all()->keyBy('code');
        $locations = Location::all()->keyBy('code');

        $now = now();

        $shipmentsData = [
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0001',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['MAEU']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['NLRTM']->id,
                    'cargo_type' => 'Electronics & Semiconductors',
                    'weight_kg' => 12450.00,
                    'volume_cbm' => 38.50,
                    'expected_departure' => $now->copy()->subDays(18),
                    'expected_arrival' => $now->copy()->addDays(1),
                    'estimated_arrival' => $now->copy()->addDays(1)->addHours(36),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => true,
                    'delay_hours' => 36.00,
                    'delay_severity' => 'HIGH',
                    'delay_reason' => 'Customs inspection hold at Rotterdam transshipment clearance.',
                ],
                'items' => [
                    ['description' => 'Industrial PCB Assemblies', 'quantity' => 120, 'unit' => 'crates', 'weight_kg' => 7200.00],
                    ['description' => 'Power Inverter Modules', 'quantity' => 85, 'unit' => 'pallets', 'weight_kg' => 5250.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 456, 'location' => $locations['IDJKT'], 'description' => 'Shipment order registered by customer.'],
                    ['event_type' => 'CARRIER_BOOKED', 'status' => 'BOOKED', 'hours_ago' => 444, 'location' => $locations['IDJKT'], 'description' => 'Vessel space confirmed with Maersk Line.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 432, 'location' => $locations['IDJKT'], 'description' => 'Container gated in at Port of Tanjung Priok.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 280, 'location' => $locations['SGSIN'], 'description' => 'Transshipped at Port of Singapore en route to Rotterdam.'],
                    ['event_type' => 'CUSTOMS_HOLD', 'status' => 'IN_TRANSIT', 'hours_ago' => 12, 'location' => $locations['NLRTM'], 'description' => 'Flagged for secondary customs inspection upon European entry.'],
                ],
                'exceptions' => [
                    [
                        'type' => 'CUSTOMS_HOLD',
                        'severity' => 'HIGH',
                        'status' => 'OPEN',
                        'description' => 'Secondary customs verification required for harmonized tariff classification on semiconductor units.',
                        'detected_at' => $now->copy()->subHours(12),
                        'resolved_at' => null,
                        'reported_by' => $operator->id,
                    ],
                ],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0001 Delayed (Customs Hold)',
                        'message' => 'Your shipment CT-2026-0001 is experiencing a 36-hour delay due to a HIGH severity CUSTOMS_HOLD exception.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.exception_reported', 'old_values' => ['is_delayed' => false], 'new_values' => ['is_delayed' => true, 'delay_hours' => 36]],
                ],
            ],
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0002',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['MSCU']->id,
                    'origin_location_id' => $locations['SGSIN']->id,
                    'destination_location_id' => $locations['DEHAM']->id,
                    'cargo_type' => 'Automotive Spare Parts',
                    'weight_kg' => 18200.00,
                    'volume_cbm' => 54.00,
                    'expected_departure' => $now->copy()->subDays(14),
                    'expected_arrival' => $now->copy()->addDays(2),
                    'estimated_arrival' => $now->copy()->addDays(2)->addHours(18)->addMinutes(30),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => true,
                    'delay_hours' => 18.50,
                    'delay_severity' => 'MEDIUM',
                    'delay_reason' => 'Berth congestion at Port of Hamburg Container Terminal.',
                ],
                'items' => [
                    ['description' => 'Transmission Gearboxes', 'quantity' => 60, 'unit' => 'crates', 'weight_kg' => 11400.00],
                    ['description' => 'Brake Caliper Kits', 'quantity' => 140, 'unit' => 'boxes', 'weight_kg' => 6800.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 360, 'location' => $locations['SGSIN'], 'description' => 'Shipment booking initiated.'],
                    ['event_type' => 'CARRIER_BOOKED', 'status' => 'BOOKED', 'hours_ago' => 348, 'location' => $locations['SGSIN'], 'description' => 'Allocated on MSC vessel departure from Singapore.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 336, 'location' => $locations['SGSIN'], 'description' => 'Loaded aboard vessel at Pasir Panjang Terminal.'],
                    ['event_type' => 'PORT_CONGESTION', 'status' => 'IN_TRANSIT', 'hours_ago' => 8, 'location' => $locations['DEHAM'], 'description' => 'Vessel waiting in Elbe anchorage queue due to berth congestion.'],
                ],
                'exceptions' => [
                    [
                        'type' => 'PORT_CONGESTION',
                        'severity' => 'MEDIUM',
                        'status' => 'INVESTIGATING',
                        'description' => 'Terminal berth backlog delaying vessel unloading slot by approximately 18.5 hours.',
                        'detected_at' => $now->copy()->subHours(8),
                        'resolved_at' => null,
                        'reported_by' => $operator->id,
                    ],
                ],
                'notifications' => [
                    [
                        'user_id' => $customer2->id,
                        'title' => 'Shipment CT-2026-0002 Delayed (Port Congestion)',
                        'message' => 'Your shipment CT-2026-0002 has an estimated 18.5-hour berth delay approaching Port of Hamburg.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.eta_updated', 'old_values' => ['delay_hours' => 0], 'new_values' => ['delay_hours' => 18.5]],
                ],
            ],
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0003',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['CMDU']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['BEANR']->id,
                    'cargo_type' => 'Specialty Coffee & Cocoa',
                    'weight_kg' => 16000.00,
                    'volume_cbm' => 42.00,
                    'expected_departure' => $now->copy()->subDays(28),
                    'expected_arrival' => $now->copy()->subDays(2),
                    'estimated_arrival' => $now->copy()->subDays(2),
                    'current_status' => 'DELIVERED',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Arabica Green Coffee Beans (Gayo)', 'quantity' => 200, 'unit' => 'sacks', 'weight_kg' => 12000.00],
                    ['description' => 'Fermented Cocoa Beans', 'quantity' => 80, 'unit' => 'sacks', 'weight_kg' => 4000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 700, 'location' => $locations['IDJKT'], 'description' => 'Export consignment created.'],
                    ['event_type' => 'CARRIER_BOOKED', 'status' => 'BOOKED', 'hours_ago' => 685, 'location' => $locations['IDJKT'], 'description' => 'CMA CGM booking confirmed.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 672, 'location' => $locations['IDJKT'], 'description' => 'Departed Port of Tanjung Priok.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 540, 'location' => $locations['SGSIN'], 'description' => 'Cleared Singapore hub on schedule.'],
                    ['event_type' => 'POD_DELIVERED', 'status' => 'DELIVERED', 'hours_ago' => 48, 'location' => $locations['BEANR'], 'description' => 'Discharged and released to consignee at Port of Antwerp.'],
                ],
                'exceptions' => [
                    [
                        'type' => 'DOCUMENTATION_ISSUE',
                        'severity' => 'LOW',
                        'status' => 'RESOLVED',
                        'description' => 'Phytosanitary certificate re-uploaded prior to Antwerp clearance; no schedule impact.',
                        'detected_at' => $now->copy()->subDays(5),
                        'resolved_at' => $now->copy()->subDays(4),
                        'reported_by' => $operator->id,
                    ],
                ],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0003 Delivered',
                        'message' => 'Shipment CT-2026-0003 arrived on time at Port of Antwerp.',
                        'read_at' => $now->copy()->subDay(),
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.delivered', 'old_values' => ['current_status' => 'IN_TRANSIT'], 'new_values' => ['current_status' => 'DELIVERED']],
                ],
            ],
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0004',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['EGLV']->id,
                    'origin_location_id' => $locations['IDSRG']->id,
                    'destination_location_id' => $locations['NLRTM']->id,
                    'cargo_type' => 'Medical Diagnostic Equipment',
                    'weight_kg' => 1850.00,
                    'volume_cbm' => 8.40,
                    'expected_departure' => $now->copy()->subHours(18),
                    'expected_arrival' => $now->copy()->addDays(24),
                    'estimated_arrival' => $now->copy()->addDays(24),
                    'current_status' => 'PICKED_UP',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Portable Ultrasound Units', 'quantity' => 15, 'unit' => 'cases', 'weight_kg' => 1100.00],
                    ['description' => 'Cold-Chain Reagent Packs', 'quantity' => 30, 'unit' => 'boxes', 'weight_kg' => 750.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 36, 'location' => $locations['IDSRG'], 'description' => 'Ocean container export order logged.'],
                    ['event_type' => 'CARRIER_BOOKED', 'status' => 'BOOKED', 'hours_ago' => 28, 'location' => $locations['IDSRG'], 'description' => 'Bill of Lading issued via Evergreen Marine.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 18, 'location' => $locations['IDSRG'], 'description' => 'Container gated in and loaded onto vessel at Pelabuhan Tanjung Emas, Semarang.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer2->id,
                        'title' => 'Shipment CT-2026-0004 Picked Up',
                        'message' => 'Your medical equipment container CT-2026-0004 has been loaded aboard vessel at Pelabuhan Tanjung Emas, Semarang.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $admin->id, 'action' => 'shipment.created', 'old_values' => null, 'new_values' => ['shipment_number' => 'CT-2026-0004', 'current_status' => 'CREATED']],
                ],
            ],
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0005',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['MAEU']->id,
                    'origin_location_id' => $locations['SGSIN']->id,
                    'destination_location_id' => $locations['BEANR']->id,
                    'cargo_type' => 'Textiles & Apparel',
                    'weight_kg' => 9400.00,
                    'volume_cbm' => 31.20,
                    'expected_departure' => $now->copy()->addDays(2),
                    'expected_arrival' => $now->copy()->addDays(22),
                    'estimated_arrival' => $now->copy()->addDays(22),
                    'current_status' => 'BOOKED',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Woven Cotton Fabric Rolls', 'quantity' => 110, 'unit' => 'rolls', 'weight_kg' => 6400.00],
                    ['description' => 'Packed Garment Cartons', 'quantity' => 150, 'unit' => 'cartons', 'weight_kg' => 3000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 24, 'location' => $locations['SGSIN'], 'description' => 'Shipment manifest created.'],
                    ['event_type' => 'CARRIER_BOOKED', 'status' => 'BOOKED', 'hours_ago' => 10, 'location' => $locations['SGSIN'], 'description' => 'Container booking confirmed at Port of Singapore.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.booked', 'old_values' => ['current_status' => 'CREATED'], 'new_values' => ['current_status' => 'BOOKED']],
                ],
            ],
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0006',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['CMDU']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['DEHAM']->id,
                    'cargo_type' => 'Industrial Rubber & Polymers',
                    'weight_kg' => 21500.00,
                    'volume_cbm' => 58.00,
                    'expected_departure' => $now->copy()->addDays(4),
                    'expected_arrival' => $now->copy()->addDays(26),
                    'estimated_arrival' => $now->copy()->addDays(26),
                    'current_status' => 'CREATED',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Natural Crumb Rubber Bales (SIR-20)', 'quantity' => 615, 'unit' => 'bales', 'weight_kg' => 21500.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 4, 'location' => $locations['IDJKT'], 'description' => 'Initial export booking draft created.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $admin->id, 'action' => 'shipment.created', 'old_values' => null, 'new_values' => ['shipment_number' => 'CT-2026-0006', 'current_status' => 'CREATED']],
                ],
            ],
        ];

        foreach ($shipmentsData as $entry) {
            $shipment = Shipment::updateOrCreate(
                ['shipment_number' => $entry['shipment']['shipment_number']],
                $entry['shipment']
            );

            app(\App\Services\EtaService::class)->evaluateShipmentDelay($shipment);

            $shipment->items()->delete();
            foreach ($entry['items'] as $item) {
                ShipmentItem::create(array_merge($item, ['shipment_id' => $shipment->id]));
            }

            $shipment->trackingEvents()->delete();
            foreach ($entry['events'] as $event) {
                TrackingEvent::create([
                    'shipment_id' => $shipment->id,
                    'event_type' => $event['event_type'],
                    'status' => $event['status'],
                    'event_timestamp' => $now->copy()->subHours($event['hours_ago']),
                    'location_name' => $event['location']->name,
                    'latitude' => $event['location']->latitude,
                    'longitude' => $event['location']->longitude,
                    'description' => $event['description'],
                    'created_by' => $operator->id,
                ]);
            }

            $shipment->exceptions()->delete();
            foreach ($entry['exceptions'] as $exception) {
                ShipmentException::create(array_merge($exception, ['shipment_id' => $shipment->id]));
            }

            $shipment->notifications()->delete();
            foreach ($entry['notifications'] as $notification) {
                Notification::create(array_merge($notification, ['shipment_id' => $shipment->id]));
            }

            AuditLog::where('auditable_type', Shipment::class)
                ->where('auditable_id', $shipment->id)
                ->delete();

            foreach ($entry['audit'] as $log) {
                AuditLog::create([
                    'user_id' => $log['user_id'],
                    'action' => $log['action'],
                    'auditable_type' => Shipment::class,
                    'auditable_id' => $shipment->id,
                    'old_values' => $log['old_values'],
                    'new_values' => $log['new_values'],
                    'ip_address' => '127.0.0.1',
                ]);
            }
        }
    }
}
