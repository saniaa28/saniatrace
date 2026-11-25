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
     * Seed expanded multimodal shipments across global corridors for a richer live fleet display.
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

        // 1. Ensure additional locations exist
        $extraLocations = [
            [
                'name' => 'Frankfurt CargoCity South',
                'code' => 'FRA-CARGO',
                'type' => 'AIRPORT',
                'country' => 'Germany',
                'latitude' => 50.0379000,
                'longitude' => 8.5622000,
            ],
            [
                'name' => 'Cikarang Dry Port Inland Terminal',
                'code' => 'IDCKG',
                'type' => 'WAREHOUSE',
                'country' => 'Indonesia',
                'latitude' => -6.2878000,
                'longitude' => 107.1512000,
            ],
            [
                'name' => 'Port of Duisburg Inland Rail Hub',
                'code' => 'DEDUI',
                'type' => 'WAREHOUSE',
                'country' => 'Germany',
                'latitude' => 51.4447000,
                'longitude' => 6.7628000,
            ],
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
            // Indonesian Domestic Strategic Corridors (Nusantara Maritime & Air Logistics)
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
                'name' => 'Juanda Cargo Terminal, Surabaya',
                'code' => 'SUB-CARGO',
                'type' => 'AIRPORT',
                'country' => 'Indonesia',
                'latitude' => -7.3798000,
                'longitude' => 112.7875000,
            ],
            [
                'name' => 'Terminal Petikemas Gedebage, Bandung',
                'code' => 'IDBDG',
                'type' => 'WAREHOUSE',
                'country' => 'Indonesia',
                'latitude' => -6.9425000,
                'longitude' => 107.6890000,
            ],
            [
                'name' => 'Logistics Distribution Hub, Semarang',
                'code' => 'IDSMG-HUB',
                'type' => 'WAREHOUSE',
                'country' => 'Indonesia',
                'latitude' => -6.9740000,
                'longitude' => 110.4200000,
            ],
        ];

        foreach ($extraLocations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }

        // 2. Ensure additional carriers exist
        $extraCarriers = [
            [
                'name' => 'Hapag-Lloyd',
                'code' => 'HLCU',
                'contact_email' => 'hamburg@hapag-lloyd.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'Garuda Indonesia Cargo',
                'code' => 'GIAC',
                'contact_email' => 'cargo@garuda.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'DB Schenker Logistics & Rail',
                'code' => 'DBSK',
                'contact_email' => 'freight@dbschenker.cargotrace.test',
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
                'name' => 'Lion Cargo & Express',
                'code' => 'LION',
                'contact_email' => 'cargo@lionair.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'PT Kereta Api Logistik (KALOG)',
                'code' => 'KALOG',
                'contact_email' => 'cs@kalogistics.cargotrace.test',
                'is_active' => true,
            ],
            [
                'name' => 'Pos Logistik Indonesia (PosLog)',
                'code' => 'POSI',
                'contact_email' => 'freight@poslogistics.cargotrace.test',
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
            // CT-2026-0007: Air Freight - Jakarta to Frankfurt (In Transit over Arabian Sea)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0007',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['GIAC']->id,
                    'origin_location_id' => $locations['CGK-CARGO']->id,
                    'destination_location_id' => $locations['FRA-CARGO']->id,
                    'cargo_type' => 'Semiconductor Microchips & Avionics',
                    'weight_kg' => 1250.00,
                    'volume_cbm' => 5.80,
                    'expected_departure' => $now->copy()->subHours(12),
                    'expected_arrival' => $now->copy()->addHours(14),
                    'estimated_arrival' => $now->copy()->addHours(14),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'Precision Silicon Wafer Packs', 'quantity' => 40, 'unit' => 'cases', 'weight_kg' => 750.00],
                    ['description' => 'Aircraft Telemetry Sensors', 'quantity' => 15, 'unit' => 'crates', 'weight_kg' => 500.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 24, 'location' => $locations['CGK-CARGO'], 'description' => 'Priority air freight booking initiated.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 18, 'location' => $locations['CGK-CARGO'], 'description' => 'Cargo screened and palletized for widebody freighter.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 6, 'location' => $locations['CGK-CARGO'], 'location_name' => 'Air Corridor Arabian Sea (FL360)', 'latitude' => 18.2500, 'longitude' => 64.5000, 'description' => 'Cruising on scheduled flight plan toward Frankfurt airspace.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0007 Airborne',
                        'message' => 'Air freight shipment CT-2026-0007 is on schedule crossing Arabian Sea corridor toward Frankfurt.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0008: Land Freight - Tanjung Priok to Cikarang Dry Port (In Transit on Expressway)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0008',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['DBSK']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['IDCKG']->id,
                    'cargo_type' => 'Automotive Stamping Dies & Tooling',
                    'weight_kg' => 14200.00,
                    'volume_cbm' => 28.00,
                    'expected_departure' => $now->copy()->subHours(6),
                    'expected_arrival' => $now->copy()->addHours(6),
                    'estimated_arrival' => $now->copy()->addHours(6),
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
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 16, 'location' => $locations['IDJKT'], 'description' => 'Inland haulage order booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 7, 'location' => $locations['IDJKT'], 'description' => 'Loaded onto heavy prime mover at Tanjung Priok terminal.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 2, 'location' => $locations['IDCKG'], 'location_name' => 'Bekasi-Cikarang Inland Expressway (KM 34)', 'latitude' => -6.2650, 'longitude' => 107.0120, 'description' => 'Highway convoy approaching Cikarang Dry Port customs gate.'],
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

            // CT-2026-0010: Land / Rail Freight - Rotterdam to Duisburg (DELIVERED)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0010',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['DBSK']->id,
                    'origin_location_id' => $locations['NLRTM']->id,
                    'destination_location_id' => $locations['DEDUI']->id,
                    'cargo_type' => 'Heavy Precision CNC Machining Centers',
                    'weight_kg' => 26500.00,
                    'volume_cbm' => 48.00,
                    'expected_departure' => $now->copy()->subDays(3),
                    'expected_arrival' => $now->copy()->subHours(8),
                    'estimated_arrival' => $now->copy()->subHours(8),
                    'current_status' => 'DELIVERED',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => '5-Axis CNC Milling Center', 'quantity' => 2, 'unit' => 'heavy platforms', 'weight_kg' => 18500.00],
                    ['description' => 'Automatic Coolant Recirculation Skids', 'quantity' => 8, 'unit' => 'crates', 'weight_kg' => 8000.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 80, 'location' => $locations['NLRTM'], 'description' => 'Intermodal rail freight dispatch booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 64, 'location' => $locations['NLRTM'], 'description' => 'Loaded onto intermodal container rail wagon.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 28, 'location' => $locations['DEDUI'], 'description' => 'Cross-border freight train transit.'],
                    ['event_type' => 'POD_DELIVERED', 'status' => 'DELIVERED', 'hours_ago' => 8, 'location' => $locations['DEDUI'], 'location_name' => 'Duisburg Intermodal Terminal DIT', 'latitude' => 51.4447, 'longitude' => 6.7628, 'description' => 'Consignee electronic Proof of Delivery signed.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer2->id,
                        'title' => 'Shipment CT-2026-0010 Delivered',
                        'message' => 'Your rail freight consignment CT-2026-0010 was successfully delivered to Duisburg.',
                        'read_at' => $now->copy()->subHours(6),
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.delivered', 'old_values' => ['current_status' => 'IN_TRANSIT'], 'new_values' => ['current_status' => 'DELIVERED']],
                ],
            ],

            // CT-2026-0011: Air Freight - Frankfurt to Jakarta (DELAYED +14h due to Weather)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0011',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['DHLG']->id,
                    'origin_location_id' => $locations['FRA-CARGO']->id,
                    'destination_location_id' => $locations['CGK-CARGO']->id,
                    'cargo_type' => 'Temperature-Controlled Biopharmaceuticals',
                    'weight_kg' => 2100.00,
                    'volume_cbm' => 9.20,
                    'expected_departure' => $now->copy()->subDays(2),
                    'expected_arrival' => $now->copy()->addHours(6),
                    'estimated_arrival' => $now->copy()->addHours(20),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => true,
                    'delay_hours' => 14.00,
                    'delay_severity' => 'MEDIUM',
                    'delay_reason' => 'Severe weather routing divergence across Central European airspace.',
                ],
                'items' => [
                    ['description' => 'Cold-Chain Insulin & Vaccines (+2°C to +8°C)', 'quantity' => 16, 'unit' => 'active thermal containers', 'weight_kg' => 1400.00],
                    ['description' => 'Diagnostic Reagent Kits', 'quantity' => 35, 'unit' => 'insulated boxes', 'weight_kg' => 700.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 54, 'location' => $locations['FRA-CARGO'], 'description' => 'Priority cold-chain air cargo consignment initialized.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 48, 'location' => $locations['FRA-CARGO'], 'description' => 'Active dry-ice telemetry validated at Frankfurt pharma hub.'],
                    ['event_type' => 'WEATHER_DELAY', 'status' => 'IN_TRANSIT', 'hours_ago' => 16, 'location' => $locations['CGK-CARGO'], 'location_name' => 'South Asian Oceanic Waypoint (FL340)', 'latitude' => 24.8600, 'longitude' => 67.0100, 'description' => 'Rerouted around squall line; revised flight ETA updated +14h.'],
                ],
                'exceptions' => [
                    [
                        'type' => 'WEATHER_DELAY',
                        'severity' => 'MEDIUM',
                        'status' => 'OPEN',
                        'description' => 'Mid-flight thunderstorm circumnavigation delaying arrival by 14 hours. Cold-chain power telemetry stable.',
                        'detected_at' => $now->copy()->subHours(16),
                        'resolved_at' => null,
                        'reported_by' => $operator->id,
                    ],
                ],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0011 Delayed (+14h)',
                        'message' => 'Pharma shipment CT-2026-0011 experienced a weather rerouting delay.',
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

            // CT-2026-0018: Air Freight - Jakarta (CGK) to Surabaya (SUB)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0018',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['LION']->id,
                    'origin_location_id' => $locations['CGK-CARGO']->id,
                    'destination_location_id' => $locations['SUB-CARGO']->id,
                    'cargo_type' => 'Express E-Commerce Parcels & Electronics',
                    'weight_kg' => 1850.00,
                    'volume_cbm' => 7.40,
                    'expected_departure' => $now->copy()->subHours(5),
                    'expected_arrival' => $now->copy()->addHours(2),
                    'estimated_arrival' => $now->copy()->addHours(2),
                    'current_status' => 'IN_TRANSIT',
                    'is_delayed' => false,
                    'delay_hours' => 0.00,
                    'delay_severity' => null,
                    'delay_reason' => null,
                ],
                'items' => [
                    ['description' => 'High-Priority Consumer Electronics', 'quantity' => 120, 'unit' => 'air cargo parcels', 'weight_kg' => 1150.00],
                    ['description' => 'Spare Component Kits', 'quantity' => 45, 'unit' => 'cases', 'weight_kg' => 700.00],
                ],
                'events' => [
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 8, 'location' => $locations['CGK-CARGO'], 'description' => 'Domestic air express consignment dispatched.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 4, 'location' => $locations['CGK-CARGO'], 'description' => 'ULD containers loaded into freighter.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 1, 'location' => $locations['SUB-CARGO'], 'location_name' => 'Airway W45 over Central Java', 'latitude' => -6.9500, 'longitude' => 109.8500, 'description' => 'Flight JT-690 cruising at FL280 en route to Juanda International Airport Cargo Terminal.'],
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

            // CT-2026-0020: Land / Rail Freight - Jakarta (Tanjung Priok) to Bandung (Gedebage Rail Terminal)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0020',
                    'customer_id' => $customer1->id,
                    'carrier_id' => $carriers['KALOG']->id,
                    'origin_location_id' => $locations['IDJKT']->id,
                    'destination_location_id' => $locations['IDBDG']->id,
                    'cargo_type' => 'Heavy Industrial Machining Parts & Textile Fabrics',
                    'weight_kg' => 18500.00,
                    'volume_cbm' => 45.00,
                    'expected_departure' => $now->copy()->subHours(8),
                    'expected_arrival' => $now->copy()->addHours(4),
                    'estimated_arrival' => $now->copy()->addHours(4),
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
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 12, 'location' => $locations['IDJKT'], 'description' => 'Dedicated intermodal container rail service booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 8, 'location' => $locations['IDJKT'], 'description' => 'Loaded onto KALOG flatcar rail consist at Priok siding.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 2, 'location' => $locations['IDBDG'], 'location_name' => 'Koridor Rel Purwakarta - Padalarang (KALOG)', 'latitude' => -6.5500, 'longitude' => 107.4500, 'description' => 'Freight train KLB Logistik passing mountainous rail segment en route to Terminal Gedebage.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer1->id,
                        'title' => 'Shipment CT-2026-0020 Kereta Logistik Bergerak',
                        'message' => 'Pengiriman kargo kereta api CT-2026-0020 sedang melintas di jalur Purwakarta menuju Bandung.',
                        'read_at' => null,
                    ],
                ],
                'audit' => [
                    ['user_id' => $operator->id, 'action' => 'shipment.tracking_updated', 'old_values' => ['current_status' => 'PICKED_UP'], 'new_values' => ['current_status' => 'IN_TRANSIT']],
                ],
            ],

            // CT-2026-0021: Land Freight - Cikarang Dry Port to Semarang Logistics Hub (Trans-Java Trucking)
            [
                'shipment' => [
                    'shipment_number' => 'CT-2026-0021',
                    'customer_id' => $customer2->id,
                    'carrier_id' => $carriers['POSI']->id,
                    'origin_location_id' => $locations['IDCKG']->id,
                    'destination_location_id' => $locations['IDSMG-HUB']->id,
                    'cargo_type' => 'Fast-Moving Consumer Goods & Industrial Polymer',
                    'weight_kg' => 16800.00,
                    'volume_cbm' => 42.00,
                    'expected_departure' => $now->copy()->subHours(6),
                    'expected_arrival' => $now->copy()->addHours(3),
                    'estimated_arrival' => $now->copy()->addHours(3),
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
                    ['event_type' => 'ORDER_CREATED', 'status' => 'CREATED', 'hours_ago' => 10, 'location' => $locations['IDCKG'], 'description' => 'Trans-Java expressway linehaul truck dispatch booked.'],
                    ['event_type' => 'CARGO_PICKED_UP', 'status' => 'PICKED_UP', 'hours_ago' => 6, 'location' => $locations['IDCKG'], 'description' => 'Prime mover 40ft container trailer departed Cikarang Dry Port.'],
                    ['event_type' => 'VESSEL_TRANSIT', 'status' => 'IN_TRANSIT', 'hours_ago' => 1, 'location' => $locations['IDSMG-HUB'], 'location_name' => 'Tol Trans-Jawa Pantura KM 365 (Batang-Kendal)', 'latitude' => -6.9100, 'longitude' => 109.8200, 'description' => 'Pos Logistik container truck convoy cruising eastbound towards Semarang distribution hub.'],
                ],
                'exceptions' => [],
                'notifications' => [
                    [
                        'user_id' => $customer2->id,
                        'title' => 'Shipment CT-2026-0021 Truk Trans-Jawa',
                        'message' => 'Truk kontainer pengiriman CT-2026-0021 melintasi Tol Trans-Jawa KM 365 menuju Semarang.',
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
    }
}
