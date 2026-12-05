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

class ExpandedFleetSeeder extends Seeder
{
    /**
     * Seed expanded maritime ocean freight vessel shipments across global and Nusantara sea corridors.
     * Runs in non-testing environments.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@cargotrace.test')->first()
            ?? User::where('role', User::ROLE_ADMIN)->first();
        $operator = User::where('email', 'operator@cargotrace.test')->first()
            ?? User::where('role', User::ROLE_OPERATOR)->first();
        $customer1 = User::where('email', 'customer@cargotrace.test')->first()
            ?? User::where('role', User::ROLE_CUSTOMER)->first();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->first()
            ?? User::where('role', User::ROLE_CUSTOMER)->skip(1)->first()
            ?? $customer1;

        if (!$admin || !$operator || !$customer1) {
            return;
        }

        // 1. Ensure additional maritime ports & bonded port warehouses exist
        $extraLocations = [
            [
                'name' => 'Port of Felixstowe',
                'code' => 'GBFXT',
                'type' => 'PORT',
                'country' => 'United Kingdom',
                'latitude' => 51.9567000,
                'longitude' => 1.3093000,
            ],
            [
                'name' => 'Port of Jebel Ali, Dubai',
                'code' => 'AEDXB',
                'type' => 'PORT',
                'country' => 'United Arab Emirates',
                'latitude' => 25.0113000,
                'longitude' => 55.0617000,
            ],
            [
                'name' => 'Port of Genoa',
                'code' => 'ITGOA',
                'type' => 'PORT',
                'country' => 'Italy',
                'latitude' => 44.4056000,
                'longitude' => 8.9263000,
            ],
            // Indonesian Domestic Strategic Maritime Ports (Nusantara Sea Logistics)
            [
                'name' => 'Pelabuhan Belawan, Medan',
                'code' => 'IDBLW',
                'type' => 'PORT',
                'country' => 'Indonesia',
                'latitude' => 3.7844000,
                'longitude' => 98.6853000,
            ],
            [
                'name' => 'Pelabuhan Tanjung Perak, Surabaya',
                'code' => 'IDSUB',
                'type' => 'PORT',
                'country' => 'Indonesia',
                'latitude' => -7.2014000,
                'longitude' => 112.7378000,
            ],
            [
                'name' => 'Pelabuhan Soekarno-Hatta, Makassar',
                'code' => 'IDMAK',
                'type' => 'PORT',
                'country' => 'Indonesia',
                'latitude' => -5.1214000,
                'longitude' => 119.4131000,
            ],
            [
                'name' => 'Pelabuhan Semayang, Balikpapan',
                'code' => 'IDBPN',
                'type' => 'PORT',
                'country' => 'Indonesia',
                'latitude' => -1.2785000,
                'longitude' => 116.8122000,
            ],
            [
                'name' => 'Pelabuhan Bitung, Manado',
                'code' => 'IDBIT',
                'type' => 'PORT',
                'country' => 'Indonesia',
                'latitude' => 1.4386000,
                'longitude' => 125.1950000,
            ],
            // Maritime Bonded Port Warehouses
            [
                'name' => 'Gudang Berikat Pelabuhan Tanjung Priok',
                'code' => 'IDJKT-WH',
                'type' => 'WAREHOUSE',
                'country' => 'Indonesia',
                'latitude' => -6.1085000,
                'longitude' => 106.8850000,
            ],
            [
                'name' => 'Gudang Berikat Pelabuhan Tanjung Perak',
                'code' => 'IDSUB-WH',
                'type' => 'WAREHOUSE',
                'country' => 'Indonesia',
                'latitude' => -7.2040000,
                'longitude' => 112.7330000,
            ],
            [
                'name' => 'Rotterdam Maasvlakte Bonded Depot',
                'code' => 'NLRTM-WH',
                'type' => 'WAREHOUSE',
                'country' => 'Netherlands',
                'latitude' => 51.9550000,
                'longitude' => 4.0550000,
            ],
            [
                'name' => 'Hamburg Port Container Bonded Depot',
                'code' => 'DEHAM-WH',
                'type' => 'WAREHOUSE',
                'country' => 'Germany',
                'latitude' => 53.5320000,
                'longitude' => 9.9550000,
            ],
        ];

        foreach ($extraLocations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }

        // 2. Ensure additional maritime shipping line carriers exist
        $extraCarriers = [
            [
                'name' => 'Hapag-Lloyd',
                'code' => 'HLCU',
                'contact_email' => 'hamburg@hapag-lloyd.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'Ocean Network Express (ONE)',
                'code' => 'ONEY',
                'contact_email' => 'ops@one-line.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'COSCO Shipping Lines',
                'code' => 'COSU',
                'contact_email' => 'dispatch@cosco.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'PELNI Logistik Nusantara',
                'code' => 'PLNI',
                'contact_email' => 'logistics@pelni.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'Samudera Indonesia Lines',
                'code' => 'SMDR',
                'contact_email' => 'booking@samudera.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'Salam Pacific Indonesia Lines (SPIL)',
                'code' => 'SPIL',
                'contact_email' => 'cs@spil.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'Meratus Line',
                'code' => 'MRTS',
                'contact_email' => 'ops@meratus.cargotrace.test',
                'is_active' => true,
            ],
        ];

        foreach ($extraCarriers as $c) {
            Carrier::updateOrCreate(['code' => $c['code']], $c);
        }

        $carriers = Carrier::all()->keyBy('code');
        $locations = Location::all()->keyBy('code');
        $now = now();

        $shipmentsData = [
            // CT-2026-0007: Ocean Freight - Jakarta to Hamburg (In Transit over Arabian Sea)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0007',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['ONEY']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['DEHAM']->id,
                    'cargo_type' => 'Semiconductor Microchips & Industrial Electronics',
                    'weight_kg' => 11250.00,
                    'volume_cbm' => 32.80,
                    'expected_departure' => $now->copy()->subDays(9),
                    'expected_arrival' => $now->copy()->addDays(13),
                    'estimated_arrival' => $now->copy()->addDays(13),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Precision Silicon Wafer Containers', 'quantity' => 40, 'unit' => 'cases', 'weight_kg' => 6750.00],
                    ['description' => 'Marine Telemetry & Navigation Units', 'quantity' => 15, 'unit' => 'crates', 'weight_kg' => 4500.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 230, 'location' => $locations['IDJKT'], 'description' => 'Ocean container export booking initiated.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 216, 'location' => $locations['IDJKT'], 'description' => 'Reefer container stowed aboard MV ONE Stork at Tanjung Priok.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 12, 'location' => $locations['DEHAM'], 'location_name' => 'Arabian Sea Shipping Lane', 'latitude' => 15.2500, 'longitude' => 62.5000, 'description' => 'Container vessel cruising westbound across Arabian Sea toward Red Sea & Port of Hamburg.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0007 En Route at Sea',
                        'message' => 'Container vessel carrying CT-2026-0007 is on schedule crossing Arabian Sea corridor toward Port of Hamburg.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0008: Ocean Freight - Tanjung Priok to Tanjung Emas Semarang (Java Sea Feeder Vessel)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0008',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['MRTS']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['IDSRG']->id,
                    'cargo_type' => 'Automotive Stamping Dies & Tooling',
                    'weight_kg' => 14200.00,
                    'volume_cbm' => 28.00,
                    'expected_departure' => $now->copy()->subHours(18),
                    'expected_arrival' => $now->copy()->addHours(10),
                    'estimated_arrival' => $now->copy()->addHours(10),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Steel Chassis Stamping Tooling', 'quantity' => 4, 'unit' => 'heavy skids', 'weight_kg' => 9600.00],
                    ['description' => 'Hydraulic Press Coupling Units', 'quantity' => 12, 'unit' => 'crates', 'weight_kg' => 4600.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 30, 'location' => $locations['IDJKT'], 'description' => 'Coastal feeder vessel slot booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 18, 'location' => $locations['IDJKT'], 'description' => 'Loaded aboard MV Meratus Jayapura at Tanjung Priok terminal.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 3, 'location' => $locations['IDSRG'], 'location_name' => 'Perairan Laut Jawa (Pantura Semarang)', 'latitude' => -6.4500, 'longitude' => 109.2500, 'description' => 'Container ship cruising eastbound across Java Sea approaching Port of Tanjung Emas.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.status_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0009: Ocean Freight - Singapore to Felixstowe (In Transit Gulf of Aden)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0009',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['HLCU']->id,
                    'origin_location_id' => $locations['SGSIN']->id,
                    'destination_location_id' => $locations['GBFXT']->id,
                    'cargo_type' => 'High-Efficiency Solar PV Modules',
                    'weight_kg' => 22400.00,
                    'volume_cbm' => 64.00,
                    'expected_departure' => $now->copy()->subDays(10),
                    'expected_arrival' => $now->copy()->addDays(12),
                    'estimated_arrival' => $now->copy()->addDays(12),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Bifacial Monocrystalline Solar Panels', 'quantity' => 540, 'unit' => 'units', 'weight_kg' => 16200.00],
                    ['description' => 'Grid-Tie Solar Power Inverters', 'quantity' => 30, 'unit' => 'crates', 'weight_kg' => 6200.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 260, 'location' => $locations['SGSIN'], 'description' => 'Direct export consignment to Felixstowe.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 242, 'location' => $locations['SGSIN'], 'description' => 'Vessel departed Tuas mega terminal.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 24, 'location' => $locations['GBFXT'], 'location_name' => 'Gulf of Aden Transit Corridor', 'latitude' => 13.1500, 'longitude' => 48.2000, 'description' => 'Transiting internationally protected transit corridor.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.milestone_recorded', 'old_values' => null, 'new_values' => ['event' => 'VESSEL_TRANSIT']],
                ],
            ],

            // CT-2026-0010: Ocean Freight - Singapore to Rotterdam (DELIVERED)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0010',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['COSU']->id,
                    'origin_location_id' => $locations['SGSIN']->id,
                    'destination_location_id' => $locations['NLRTM']->id,
                    'cargo_type' => 'Heavy Precision CNC Machining Centers',
                    'weight_kg' => 26500.00,
                    'volume_cbm' => 48.00,
                    'expected_departure' => $now->copy()->subDays(22),
                    'expected_arrival' => $now->copy()->subHours(8),
                    'estimated_arrival' => $now->copy()->subHours(8),
                    'current_status' => 'DELIVERED',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => '5-Axis CNC Milling Center', 'quantity' => 2, 'unit' => 'heavy containers', 'weight_kg' => 18500.00],
                    ['description' => 'Automatic Coolant Recirculation Skids', 'quantity' => 8, 'unit' => 'crates', 'weight_kg' => 8000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 540, 'location' => $locations['SGSIN'], 'description' => 'Deep-sea container vessel dispatch booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 520, 'location' => $locations['SGSIN'], 'description' => 'Loaded onto 40ft Flat Rack container aboard COSCO Shipping Universe.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 210, 'location' => $locations['NLRTM'], 'location_name' => 'Suez Canal Maritime Passage', 'latitude' => 30.5852, 'longitude' => 32.2654, 'description' => 'Deep-sea container vessel northbound through Suez Canal.'],
                    ['event_type' => 'POD_DELIVERED', 'status' => 'DELIVERED', 'hours_ago' => 8, 'location' => $locations['NLRTM'], 'location_name' => 'Port of Rotterdam Maasvlakte II', 'latitude' => 51.9244, 'longitude' => 4.4777, 'description' => 'Container discharged at Rotterdam terminal & Proof of Delivery signed.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer2->id,
                        'title' => 'Shipment CT-2026-0010 Delivered',
                        'message' => 'Your ocean freight vessel shipment CT-2026-0010 was successfully delivered to Port of Rotterdam.',
                        'read_at' => $now->copy()->subHours(6),
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.delivered', 'old_values' => ['current_status' => 'IN_TRANSIT'], 'new_values' => ['current_status' => 'DELIVERED']],
                ],
            ],

            // CT-2026-0011: Ocean Freight - Hamburg to Tanjung Priok Jakarta (DELAYED +14h due to Sea Storm)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0011',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['HLCU']->id,
                    'origin_location_id' => $locations['DEHAM']->id,
                    'destination_location_id' => $locations['IDJKT']->id,
                    'cargo_type' => 'Temperature-Controlled Biopharmaceuticals',
                    'weight_kg' => 14100.00,
                    'volume_cbm' => 34.20,
                    'expected_departure' => $now->copy()->subDays(18),
                    'expected_arrival' => $now->copy()->addHours(6),
                    'estimated_arrival' => $now->copy()->addHours(20),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => true,
                    'delay_hours' => 14.00,
                    'delay_severity' => 'MEDIUM',
                    'delay_reason' => 'Severe Indian Ocean storm swells forcing vessel speed reduction.',
                ],
                'items' => [
                    ['description' => 'Cold-Chain Reefer Insulin & Vaccines (+2°C to +8°C)', 'quantity' => 16, 'unit' => 'reefer pallets', 'weight_kg' => 9400.00],
                    ['description' => 'Diagnostic Reagent Kits', 'quantity' => 35, 'unit' => 'insulated boxes', 'weight_kg' => 4700.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 450, 'location' => $locations['DEHAM'], 'description' => 'Reefer container sea freight consignment initialized.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 432, 'location' => $locations['DEHAM'], 'description' => 'Reefer container power & temperature validated aboard MV Hapag Express.'],
                    ['event_type' => 'WEATHER_DELAY', 'status' => 'IN_TRANSIT', 'hours_ago' => 16, 'location' => $locations['IDJKT'], 'location_name' => 'Indian Ocean Deep-Sea Lane (West of Sumatra)', 'latitude' => 2.8600, 'longitude' => 92.0100, 'description' => 'Container vessel rerouted around heavy sea swell; revised arrival ETA updated +14h.'],
                ],
                'exceptions' => [
                    [
                        'type' => 'WEATHER_DELAY',
                        'severity' => 'MEDIUM',
                        'status' => 'OPEN',
                        'description' => 'High ocean waves in Indian Ocean corridor delaying vessel berthing at Tanjung Priok by 14 hours. Reefer telemetry stable.',
                        'detected_at' => $now->copy()->subHours(16),
                        'resolved_at' => null,
                        'reported_by' => $operator->id,
                    ],
                ],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0011 Delayed (+14h)',
                        'message' => 'Reefer container vessel CT-2026-0011 experienced a sea weather routing delay.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.eta_updated', 'old_values' => ['is_delayed' => false], 'new_values' => ['is_delayed' => true, 'delay_hours' => 14]],
                ],
            ],

            // CT-2026-0012: Ocean Freight - Jakarta to Hamburg (In Transit Malacca Strait)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0012',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['CMDU']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['DEHAM']->id,
                    'cargo_type' => 'Organic Certified Palm & Cocoa Butter',
                    'weight_kg' => 19800.00,
                    'volume_cbm' => 52.00,
                    'expected_departure' => $now->copy()->subDays(4),
                    'expected_arrival' => $now->copy()->addDays(18),
                    'estimated_arrival' => $now->copy()->addDays(18),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Refined Bleached Deodorized Palm Olein', 'quantity' => 1, 'unit' => '20ft flexitank', 'weight_kg' => 14500.00],
                    ['description' => 'Pure Organic Cocoa Butter', 'quantity' => 265, 'unit' => 'cartons', 'weight_kg' => 5300.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 110, 'location' => $locations['IDJKT'], 'description' => 'Export booking confirmed.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 96, 'location' => $locations['IDJKT'], 'description' => 'Vessel departed Tanjung Priok.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 20, 'location' => $locations['DEHAM'], 'location_name' => 'Strait of Malacca Northbound Lane', 'latitude' => 3.4500, 'longitude' => 100.8000, 'description' => 'Cruising northbound through Malacca Strait at 18.5 knots.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.milestone_recorded', 'old_values' => null, 'new_values' => ['event' => 'VESSEL_TRANSIT']],
                ],
            ],

            // CT-2026-0013: Ocean Freight - Singapore to Jebel Ali, Dubai (In Transit Gulf of Oman)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0013',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['MAEU']->id,
                    'origin_location_id' => $locations['SGSIN']->id,
                    'destination_location_id' => $locations['AEDXB']->id,
                    'cargo_type' => 'Electronics & Smart Appliances',
                    'weight_kg' => 15600.00,
                    'volume_cbm' => 44.00,
                    'expected_departure' => $now->copy()->subDays(6),
                    'expected_arrival' => $now->copy()->addDays(3),
                    'estimated_arrival' => $now->copy()->addDays(3),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Smart Home Hub Devices', 'quantity' => 1200, 'unit' => 'cartons', 'weight_kg' => 8400.00],
                    ['description' => 'OLED Display Modules', 'quantity' => 450, 'unit' => 'crates', 'weight_kg' => 7200.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 150, 'location' => $locations['SGSIN'], 'description' => 'Singapore to Dubai feeder service.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 140, 'location' => $locations['SGSIN'], 'description' => 'Loaded aboard Maersk vessel at Tanjong Pagar.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 12, 'location' => $locations['AEDXB'], 'location_name' => 'Gulf of Oman Approach Corridor', 'latitude' => 23.5000, 'longitude' => 59.2000, 'description' => 'Approaching Strait of Hormuz toward Jebel Ali terminal.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.status_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0014: Ocean Freight - Jakarta to Antwerp (ACTIVE EXCEPTION / HOLD - Port Congestion off Malta)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0014',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['MSCU']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['BEANR']->id,
                    'cargo_type' => 'Specialty Coffee Beans & Cocoa',
                    'weight_kg' => 21000.00,
                    'volume_cbm' => 56.00,
                    'expected_departure' => $now->copy()->subDays(16),
                    'expected_arrival' => $now->copy()->addDays(4),
                    'estimated_arrival' => $now->copy()->addDays(4)->addHours(22),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => true,
                    'delay_hours' => 22.00,
                    'delay_severity' => 'HIGH',
                    'delay_reason' => 'Mediterranean transit port congestion & feeder transshipment queue.',
                ],
                'items' => [
                    ['description' => 'Toraja Arabica Green Coffee', 'quantity' => 280, 'unit' => 'jute sacks', 'weight_kg' => 14000.00],
                    ['description' => 'Single-Origin Cocoa Liquor', 'quantity' => 140, 'unit' => 'drums', 'weight_kg' => 7000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 400, 'location' => $locations['IDJKT'], 'description' => 'European export booking.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 380, 'location' => $locations['IDJKT'], 'description' => 'Dispatched from Priok terminal.'],
                    ['event_type' => 'PORT_CONGESTION', 'status' => 'IN_TRANSIT', 'hours_ago' => 14, 'location' => $locations['BEANR'], 'location_name' => 'Central Mediterranean Sea (off Malta)', 'latitude' => 35.8000, 'longitude' => 14.5000, 'description' => 'Vessel holding in anchorage queue for western Mediterranean passage.'],
                ],
                'exceptions' => [
                    [
                        'type' => 'PORT_CONGESTION',
                        'severity' => 'HIGH',
                        'status' => 'INVESTIGATING',
                        'description' => 'Heavy berth delay affecting feeder schedule approaching European Atlantic coast.',
                        'detected_at' => $now->copy()->subHours(14),
                        'resolved_at' => null,
                        'reported_by' => $operator->id,
                    ],
                ],
                'notifications' => [
                    [
                        'user_id' => $customer2->id,
                        'title' => 'Shipment CT-2026-0014 Congestion Alert',
                        'message' => 'Your shipment CT-2026-0014 is holding off Malta (+22h delay expected).',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.exception_reported', 'old_values' => ['is_delayed' => false], 'new_values' => ['is_delayed' => true, 'delay_hours' => 22]],
                ],
            ],

            // CT-2026-0015: Ocean Freight - Medan (Belawan) to Jakarta (Tanjung Priok)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0015',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['SMDR']->id,
                    'origin_location_id' => $locations['IDBLW']->id,
                    'destination_location_id' => $locations['IDJKT']->id,
                    'cargo_type' => 'Refined Palm Oil Derivatives & Consumer Goods',
                    'weight_kg' => 24000.00,
                    'volume_cbm' => 60.00,
                    'expected_departure' => $now->copy()->subDays(3),
                    'expected_arrival' => $now->copy()->addHours(18),
                    'estimated_arrival' => $now->copy()->addHours(18),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'ISO Tank Containers Palm Olein', 'quantity' => 4, 'unit' => 'tanks', 'weight_kg' => 16000.00],
                    ['description' => 'FMCG Packaged Goods', 'quantity' => 180, 'unit' => 'cartons', 'weight_kg' => 8000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 72, 'location' => $locations['IDBLW'], 'description' => 'Medan to Jakarta domestic shipping consignment created.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 54, 'location' => $locations['IDBLW'], 'description' => 'Vessel departed Belawan Container Terminal.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 6, 'location' => $locations['IDJKT'], 'location_name' => 'Bangka Strait Coastal Corridor', 'latitude' => -1.2500, 'longitude' => 105.1500, 'description' => 'Vessel KM Samudera Mas in transit off Bangka Strait heading for Tanjung Priok.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0016: Ocean Freight - Jakarta (Tanjung Priok) to Surabaya (Tanjung Perak)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0016',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['PLNI']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['IDSUB']->id,
                    'cargo_type' => 'Industrial Machinery & Building Hardware',
                    'weight_kg' => 28500.00,
                    'volume_cbm' => 70.00,
                    'expected_departure' => $now->copy()->subDays(2),
                    'expected_arrival' => $now->copy()->addHours(12),
                    'estimated_arrival' => $now->copy()->addHours(12),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Hydraulic Steel Components', 'quantity' => 12, 'unit' => 'crates', 'weight_kg' => 17500.00],
                    ['description' => 'Fastener & Hardware Bundles', 'quantity' => 320, 'unit' => 'boxes', 'weight_kg' => 11000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 48, 'location' => $locations['IDJKT'], 'description' => 'Java inter-city maritime transit booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 36, 'location' => $locations['IDJKT'], 'description' => 'Loaded onto PELNI feeder vessel at Priok.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 4, 'location' => $locations['IDSUB'], 'location_name' => 'Java Sea off Karimunjawa', 'latitude' => -6.1000, 'longitude' => 110.4500, 'description' => 'KM Dobonsolo cruising eastward on Java Sea maritime corridor approaching Tanjung Perak.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0017: Ocean Freight - Surabaya (Tanjung Perak) to Makassar (Soekarno-Hatta)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0017',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['SPIL']->id,
                    'origin_location_id' => $locations['IDSUB']->id,
                    'destination_location_id' => $locations['IDMAK']->id,
                    'cargo_type' => 'Heavy Agro-Equipment & Fertilizer Products',
                    'weight_kg' => 22000.00,
                    'volume_cbm' => 52.00,
                    'expected_departure' => $now->copy()->subDays(2),
                    'expected_arrival' => $now->copy()->addHours(20),
                    'estimated_arrival' => $now->copy()->addHours(20),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Agricultural Tractors & Tillers', 'quantity' => 6, 'unit' => 'units', 'weight_kg' => 14000.00],
                    ['description' => 'NPK Fertilizer Pallets', 'quantity' => 160, 'unit' => 'bags', 'weight_kg' => 8000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 50, 'location' => $locations['IDSUB'], 'description' => 'East Indonesia distribution line booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 38, 'location' => $locations['IDSUB'], 'description' => 'Loaded at Teluk Lamong terminal Surabaya.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 5, 'location' => $locations['IDMAK'], 'location_name' => 'Makassar Strait Outer Approach', 'latitude' => -5.2000, 'longitude' => 118.2500, 'description' => 'KM SPIL Citra transiting Makassar Strait outer approach for Makassar Container Terminal.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0018: Ocean Freight - Semarang (IDSRG) to Surabaya (IDSUB)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0018',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['MRTS']->id,
                    'origin_location_id' => $locations['IDSRG']->id,
                    'destination_location_id' => $locations['IDSUB']->id,
                    'cargo_type' => 'Express Consumer Electronics & Garments',
                    'weight_kg' => 13850.00,
                    'volume_cbm' => 34.40,
                    'expected_departure' => $now->copy()->subHours(14),
                    'expected_arrival' => $now->copy()->addHours(10),
                    'estimated_arrival' => $now->copy()->addHours(10),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Consumer Electronics Container Parcels', 'quantity' => 120, 'unit' => 'crates', 'weight_kg' => 8150.00],
                    ['description' => 'Spare Component Kits', 'quantity' => 45, 'unit' => 'cases', 'weight_kg' => 5700.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 28, 'location' => $locations['IDSRG'], 'description' => 'Domestic coastal sea vessel consignment dispatched.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 14, 'location' => $locations['IDSRG'], 'description' => 'Containers loaded aboard MV Meratus Kalabahi at Tanjung Emas.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 2, 'location' => $locations['IDSUB'], 'location_name' => 'Perairan Tuban - Laut Jawa', 'latitude' => -6.7500, 'longitude' => 112.0500, 'description' => 'Container vessel cruising eastbound across Java Sea en route to Tanjung Perak Terminal.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0019: Ocean Freight - Jakarta (IDJKT) to Balikpapan (IDBPN)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0019',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['SMDR']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['IDBPN']->id,
                    'cargo_type' => 'Mining Exploration Drilling Equipment',
                    'weight_kg' => 26000.00,
                    'volume_cbm' => 58.00,
                    'expected_departure' => $now->copy()->subDays(3),
                    'expected_arrival' => $now->copy()->addHours(28),
                    'estimated_arrival' => $now->copy()->addHours(28),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Rotary Drill Bit Assemblies', 'quantity' => 16, 'unit' => 'skids', 'weight_kg' => 16500.00],
                    ['description' => 'Heavy Hydraulic Mud Pumps', 'quantity' => 4, 'unit' => 'crates', 'weight_kg' => 9500.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 60, 'location' => $locations['IDJKT'], 'description' => 'East Kalimantan energy supply run booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 44, 'location' => $locations['IDJKT'], 'description' => 'Gated in and stowed aboard container vessel.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 8, 'location' => $locations['IDBPN'], 'location_name' => 'Java Sea to Kalimantan Corridor', 'latitude' => -3.4500, 'longitude' => 112.5000, 'description' => 'Inter-island container vessel transiting Java-Kalimantan corridor towards Balikpapan.'],
                ],
                'exceptions' => [],
                'notifications' => [],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0020: Ocean Freight - Surabaya (Tanjung Perak) to Bitung (Pelabuhan Bitung)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0020',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['SPIL']->id,
                    'origin_location_id' => $locations['IDSUB']->id,
                    'destination_location_id' => $locations['IDBIT']->id,
                    'cargo_type' => 'Heavy Industrial Machining Parts & Textile Fabrics',
                    'weight_kg' => 18500.00,
                    'volume_cbm' => 45.00,
                    'expected_departure' => $now->copy()->subDays(3),
                    'expected_arrival' => $now->copy()->addHours(22),
                    'estimated_arrival' => $now->copy()->addHours(22),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Industrial Diesel Generator Spares', 'quantity' => 12, 'unit' => 'skids', 'weight_kg' => 11000.00],
                    ['description' => 'High-Density Textile & Garment Fabrics', 'quantity' => 240, 'unit' => 'rolls', 'weight_kg' => 7500.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 84, 'location' => $locations['IDSUB'], 'description' => 'East Indonesia ocean container line booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 72, 'location' => $locations['IDSUB'], 'description' => 'Loaded aboard MV SPIL Kartini at Tanjung Perak terminal.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 6, 'location' => $locations['IDBIT'], 'location_name' => 'Laut Sulawesi (Perairan Selat Makassar Utara)', 'latitude' => 0.8500, 'longitude' => 120.4500, 'description' => 'Container ship sailing northeast across Sulawesi Sea toward Pelabuhan Bitung.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0020 Kapal Menuju Bitung',
                        'message' => 'Kapal kargo kontainer CT-2026-0020 sedang berlayar melintasi Laut Sulawesi menuju Pelabuhan Bitung.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0021: Ocean Freight - Tanjung Priok Jakarta to Port of Genoa, Italy
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0021',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['MSCU']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['ITGOA']->id,
                    'cargo_type' => 'Fast-Moving Consumer Goods & Industrial Polymer',
                    'weight_kg' => 16800.00,
                    'volume_cbm' => 42.00,
                    'expected_departure' => $now->copy()->subDays(15),
                    'expected_arrival' => $now->copy()->addDays(4),
                    'estimated_arrival' => $now->copy()->addDays(4),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Industrial Polymer Resin Pellets', 'quantity' => 300, 'unit' => 'heavy sacks', 'weight_kg' => 9000.00],
                    ['description' => 'Packaged FMCG Food Products', 'quantity' => 450, 'unit' => 'cartons', 'weight_kg' => 7800.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 380, 'location' => $locations['IDJKT'], 'description' => 'Mediterranean deep-sea ocean freight booking confirmed.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 360, 'location' => $locations['IDJKT'], 'description' => '40ft High-Cube container loaded aboard MV MSC Gülsün at Tanjung Priok.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 10, 'location' => $locations['ITGOA'], 'location_name' => 'Ionian Sea Maritime Corridor', 'latitude' => 37.5000, 'longitude' => 18.2000, 'description' => 'Container ship cruising northwest through Mediterranean waters approaching Port of Genoa.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer2->id,
                        'title' => 'Shipment CT-2026-0021 Kapal di Laut Mediterania',
                        'message' => 'Kapal kontainer pengiriman CT-2026-0021 sedang melintasi Laut Mediterania menuju Port of Genoa.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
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
                    'location_name' => $event['location_name'] ?? $event['location']->name,
                    'latitude' => $event['latitude'] ?? $event['location']->latitude,
                    'longitude' => $event['longitude'] ?? $event['location']->longitude,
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

        // Clean up legacy non-maritime carriers & locations if no shipments reference them
        Carrier::whereIn('code', ['DHLG', 'GIAC', 'DBSK', 'LION', 'KALOG', 'POSI'])
            ->whereDoesntHave('shipments')
            ->delete();

        Location::whereIn('code', ['CGK-CARGO', 'FRA-CARGO', 'SUB-CARGO', 'IDCKG', 'DEDUI', 'IDBDG', 'IDSMG-HUB'])
            ->whereDoesntHave('originShipments')
            ->whereDoesntHave('destinationShipments')
            ->delete();
    }
}
