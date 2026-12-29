@php
    $latestEvent = $shipment->trackingEvents->last();
    $currentLocation = $latestEvent?->location_name ?? $shipment->originLocation->name;
    $thresholdHours = (int) config('cargotrace.delay_threshold_hours', 12);
@endphp

<x-app-layout>
    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        #shipment-route-map, #shipment-map {
            height: 384px !important;
            min-height: 320px !important;
            width: 100% !important;
            display: block !important;
            background-color: #AAD3DF !important;
        }
        .leaflet-container {
            height: 384px !important;
            min-height: 320px !important;
            width: 100% !important;
            background-color: #AAD3DF !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 sm:gap-3 min-w-0">
                <a href="{{ route('shipments.index') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition shrink-0">
                    &larr;
                </a>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight font-mono tabular-nums whitespace-nowrap truncate select-none no-copy-resi">
                    {{ $shipment->shipment_number }}
                </h1>
                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold border {{ $shipment->transport_mode_details['class'] }} shrink-0">
                    <span>{{ $shipment->transport_mode_details['label'] }}</span>
                </span>
                <x-status-badge :status="$shipment->current_status" class="shrink-0" />
                @if ($shipment->is_delayed)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-coral-red border border-red-200 font-mono shrink-0 whitespace-nowrap">
                        DELAYED +{{ rtrim(rtrim(number_format((float) $shipment->delay_hours, 2), '0'), '.') }}h
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-sage-green border border-emerald-200 font-mono shrink-0 whitespace-nowrap">
                        ON SCHEDULE
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('global-map.index', ['search' => $shipment->shipment_number]) }}" class="px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 uppercase tracking-wider hover:bg-slate-50 transition flex items-center gap-1.5" title="Lihat lokasi armada pengiriman ini di Peta Global">
                    <svg class="w-3.5 h-3.5 text-royal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Peta Global</span>
                </a>
                <a href="{{ route('shipments.index') }}" class="px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 uppercase tracking-wider hover:bg-slate-50 transition">
                    Back to List
                </a>
                @can('update', $shipment)
                    <a href="{{ route('shipments.edit', $shipment) }}" class="px-4 py-2 bg-royal rounded-lg text-xs font-semibold text-white uppercase tracking-wider hover:bg-royal-700 transition shadow-sm">
                        Edit Consignment
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Top Summary & Deterministic ETA Intelligence Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 pb-6 border-b border-slate-100">
                <!-- Shipping Corridor -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Shipping Corridor</span>
                    <div class="mt-2 text-xs space-y-1">
                        <div class="font-bold text-midnight text-sm">
                            {{ $shipment->originLocation->code }} &rarr; {{ $shipment->destinationLocation->code }}
                        </div>
                        <div class="text-slate-600 font-medium truncate" title="{{ $shipment->originLocation->name }} to {{ $shipment->destinationLocation->name }}">
                            {{ $shipment->originLocation->name }} to {{ $shipment->destinationLocation->name }}
                        </div>
                        <div class="text-slate-400 text-[11px]">
                            Route: <span class="text-slate-700 font-semibold">{{ config('cargotrace.primary_route') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Moda & Armada -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moda Transportasi</span>
                    <div class="mt-2 text-xs space-y-1">
                        <div class="font-bold text-midnight text-sm">
                            {{ $shipment->transport_mode_details['label'] }}
                        </div>
                        <div class="text-slate-600 font-medium">
                            Armada: {{ $shipment->transport_mode_details['vehicle_type'] }}
                        </div>
                        <div class="text-slate-400 text-[11px]">
                            Simpul: <span class="font-mono text-slate-700">{{ $shipment->originLocation->type }} &rarr; {{ $shipment->destinationLocation->type }}</span>
                        </div>
                    </div>
                </div>

                <!-- Carrier & Customer -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Carrier & Consignee</span>
                    <div class="mt-2 text-xs space-y-1">
                        <div>
                            <span class="text-slate-400">Carrier:</span>
                            <span class="font-bold text-slate-900">{{ $shipment->carrier->name }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">({{ $shipment->carrier->code }})</span>
                        </div>
                        <div>
                            <span class="text-slate-400">Customer:</span>
                            <span class="font-bold text-slate-900">{{ $shipment->customer->name }}</span>
                        </div>
                        <div class="text-slate-400 text-[11px] font-mono truncate">
                            {{ $shipment->customer->email }}
                        </div>
                    </div>
                </div>

                <!-- Current Dynamic Location -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Current Checkpoint</span>
                    <div class="mt-2 text-xs space-y-1">
                        <div class="flex items-center gap-1.5 font-bold text-royal text-sm" id="top-current-location">
                            <span class="w-2 h-2 rounded-full bg-royal animate-ping"></span>
                            <span>{{ $currentLocation }}</span>
                        </div>
                        <div class="text-slate-500 text-[11px]">
                            Last Updated: <span class="font-mono" id="top-last-updated">{{ $latestEvent?->event_timestamp->format('Y-m-d H:i') ?? 'At Registration' }} UTC</span>
                        </div>
                        @if ($latestEvent && $latestEvent->latitude && $latestEvent->longitude)
                            <div class="text-slate-400 font-mono text-[10px]" id="top-coords">
                                Coords: {{ number_format((float) $latestEvent->latitude, 4) }}, {{ number_format((float) $latestEvent->longitude, 4) }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Cargo Specifications -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Cargo Specs</span>
                    <div class="mt-2 text-xs space-y-1">
                        <div>
                            <span class="text-slate-400">Type:</span>
                            <span class="font-semibold text-slate-900">{{ $shipment->cargo_type }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400">Gross Weight:</span>
                            <span class="font-mono font-semibold text-slate-900">{{ number_format((float) $shipment->weight_kg, 2) }} kg</span>
                        </div>
                        <div>
                            <span class="text-slate-400">Volume:</span>
                            <span class="font-mono font-semibold text-slate-900">{{ number_format((float) $shipment->volume_cbm, 2) }} CBM</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ETA & Deterministic Delay Analysis Box -->
            <div class="mt-6 p-4 rounded-xl {{ $shipment->is_delayed ? 'bg-red-50/60 border border-red-200' : 'bg-emerald-50/50 border border-emerald-200' }}">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider {{ $shipment->is_delayed ? 'text-coral-red' : 'text-sage-green' }}">
                                Deterministic ETA & Delay Analysis
                            </span>
                            @if ($shipment->is_delayed)
                                @php
                                    $severityBadge = match ($shipment->delay_severity) {
                                        'HIGH' => 'bg-red-100 text-coral-red border-red-200',
                                        'MEDIUM' => 'bg-amber-100 text-warning-amber border-amber-200',
                                        default => 'bg-blue-100 text-royal border-blue-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase border {{ $severityBadge }}">
                                    {{ $shipment->delay_severity }} SEVERITY
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase bg-emerald-100 text-sage-green border border-emerald-200">
                                    ON-TIME SLA
                                </span>
                            @endif
                        </div>
                        <p class="text-xs {{ $shipment->is_delayed ? 'text-red-900' : 'text-emerald-900' }} leading-relaxed">
                            {{ $shipment->delay_reason ?? 'Consignment is tracking strictly within planned delivery schedule.' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-4 text-xs font-mono shrink-0">
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <div class="text-[10px] uppercase font-semibold text-slate-400">Target SLA</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $shipment->expected_arrival->format('Y-m-d H:i') }}</div>
                        </div>

                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <div class="text-[10px] uppercase font-semibold text-slate-400">Current ETA</div>
                            <div class="font-bold {{ $shipment->is_delayed ? 'text-coral-red' : 'text-sage-green' }} mt-0.5">
                                {{ $shipment->estimated_arrival->format('Y-m-d H:i') }}
                            </div>
                        </div>

                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <div class="text-[10px] uppercase font-semibold text-slate-400">Platform Threshold</div>
                            <div class="font-bold text-midnight mt-0.5">{{ $thresholdHours }} Hours</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Interactive Route Map & Operational Weather Context -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            
            <!-- Map Card (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between pb-3 mb-3 border-b border-slate-100 gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-royal"></span>
                            <h2 class="font-heading font-extrabold text-base text-midnight">
                                Interactive Shipment Route Map
                            </h2>
                            <span class="text-[11px] font-mono text-slate-400 hidden sm:inline">&bull; OpenStreetMap & Leaflet.js</span>
                        </div>

                        <!-- Real-Time Map Refresh Controls & Satellite Switcher -->
                        <div class="flex items-center gap-2 sm:gap-3 text-xs">
                            <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200">
                                <button type="button"
                                        id="detail-layer-btn-satellite"
                                        onclick="switchDetailBaseLayer('satellite')"
                                        class="px-2 py-0.5 rounded text-[10px] font-bold transition flex items-center gap-1 bg-royal text-white shadow-xs">
                                    <span>Satelit</span>
                                </button>
                                <button type="button"
                                        id="detail-layer-btn-street"
                                        onclick="switchDetailBaseLayer('street')"
                                        class="px-2 py-0.5 rounded text-[10px] font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1 bg-transparent">
                                    <span>Peta</span>
                                </button>
                            </div>

                            <label class="hidden sm:inline-flex items-center gap-1.5 text-slate-600 cursor-pointer">
                                <input type="checkbox" id="auto-refresh-toggle" class="rounded border-slate-300 text-royal shadow-xs focus:ring-royal w-3.5 h-3.5">
                                <span class="text-[11px]">Auto (30s)</span>
                            </label>

                            <button type="button"
                                    id="refresh-map-btn"
                                    onclick="refreshLiveMap()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 bg-cloud-white hover:bg-slate-100 border border-slate-300 rounded-lg text-slate-700 font-semibold text-[11px] transition shadow-xs">
                                <svg id="refresh-icon" class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span>Refresh Live Map</span>
                            </button>
                        </div>
                    </div>

                    <!-- Map Container -->
                    <div id="shipment-route-map" class="w-full h-80 sm:h-96 rounded-lg border border-slate-200 z-10 bg-[#AAD3DF]" style="height: 384px !important; min-height: 320px !important; width: 100% !important; background-color: #AAD3DF;"></div>
                </div>

                <!-- Route Map Legend -->
                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between text-[11px] text-slate-500 gap-3">
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-midnight inline-block"></span>
                            <span class="font-medium text-slate-700">Origin Port</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-royal inline-block ring-2 ring-blue-200"></span>
                            <span class="font-medium text-slate-700">Verified Waypoint</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-coral-red inline-block"></span>
                            <span class="font-medium text-slate-700">Exception Point</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-sage-green inline-block"></span>
                            <span class="font-medium text-slate-700">Destination Port</span>
                        </span>
                    </div>

                    <div class="flex items-center gap-3 font-mono text-[10px]">
                        <span class="text-royal font-semibold">&mdash; Completed Transit</span>
                        <span class="text-slate-400 font-semibold">- - Pending Arrival</span>
                    </div>
                </div>
            </div>

            <!-- Weather Card (4 cols) -->
            <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-soft-blue"></span>
                            <h3 class="font-heading font-extrabold text-sm text-midnight">
                                Operational Weather Context (Live Observation)
                            </h3>
                        </div>
                        <span class="text-[10px] font-mono text-slate-400">Open-Meteo</span>
                    </div>

                    <div id="weather-card-body">
                        @if ($weather)
                            <div class="p-4 rounded-xl bg-gradient-to-br from-cloud-white to-royal-50/30 border border-slate-200 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                            Current Checkpoint Location
                                        </div>
                                        <div class="font-heading font-bold text-base text-midnight mt-0.5" id="weather-location-name">
                                            {{ $currentLocation }}
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-heading font-extrabold text-3xl text-midnight font-mono" id="weather-temp">
                                            {{ number_format((float) $weather['temperature_c'], 1) }}&deg;C
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-200/70 text-xs">
                                    <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                                        <span class="text-[10px] uppercase font-semibold text-slate-400 block">Condition</span>
                                        <span class="font-bold text-slate-800" id="weather-condition">{{ $weather['condition'] }}</span>
                                    </div>

                                    <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                                        <span class="text-[10px] uppercase font-semibold text-slate-400 block">Wind Speed</span>
                                        <span class="font-mono font-bold text-slate-800" id="weather-wind">{{ number_format((float) $weather['wind_speed_kmh'], 1) }} km/h</span>
                                    </div>
                                </div>

                                <div class="text-[10px] font-mono text-slate-400 text-right" id="weather-observed-at">
                                    Observed at: {{ \Carbon\Carbon::parse($weather['observed_at'])->format('Y-m-d H:i') }} UTC
                                </div>
                            </div>
                        @else
                            <div class="p-6 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-500 space-y-2">
                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/>
                                    </svg>
                                </div>
                                <div class="font-bold text-slate-700">Operational weather observation currently unavailable</div>
                                <p class="text-[11px] text-slate-400">Weather feed will activate when coordinates are populated on latest milestone checkpoints.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-400 leading-relaxed">
                    Live meteorological observation provided strictly for operational route visibility and navigational context.
                </div>
            </div>

        </div>

        <!-- Main Two-Column Layout: Timeline & Exceptions -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left / Main Column: Tracking Timeline & Cargo Items (8 cols) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Vertical Milestone Tracking Timeline -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-card p-6">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="font-heading font-extrabold text-base text-midnight">
                                Chronological Tracking Timeline
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Append-only historical record of milestone verifications and checkpoints.
                            </p>
                        </div>
                        <span class="text-xs font-mono text-slate-400">
                            Total Milestones: <strong class="text-midnight" id="timeline-milestones-count">{{ $shipment->trackingEvents->count() }}</strong>
                        </span>
                    </div>

                    <ol class="relative border-s border-slate-200 ms-3 space-y-8" id="tracking-timeline-list">
                        @forelse ($shipment->trackingEvents as $event)
                            @php
                                $isException = $event->event_type === 'EXCEPTION';
                                $nodeColor = $isException
                                    ? 'bg-coral-red ring-red-100'
                                    : ($event->status === 'DELIVERED' ? 'bg-sage-green ring-emerald-100' : 'bg-royal ring-blue-100');
                            @endphp
                            <li class="ms-6">
                                <span class="absolute flex items-center justify-center w-3.5 h-3.5 {{ $nodeColor }} rounded-full -start-[7px] ring-4"></span>

                                <div class="p-4 rounded-xl border {{ $isException ? 'bg-red-50/40 border-red-200' : 'bg-cloud-white border-slate-200' }}">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            @if ($isException)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase bg-red-100 text-coral-red border border-red-200">
                                                    EXCEPTION ALERT
                                                </span>
                                            @else
                                                <x-status-badge :status="$event->status" />
                                            @endif
                                            <span class="text-xs font-bold font-mono text-midnight">{{ $event->event_type }}</span>
                                            <span class="text-xs font-semibold text-slate-700">&bull; {{ $event->location_name }}</span>
                                        </div>

                                        <time class="text-xs font-mono text-slate-400">
                                            {{ $event->event_timestamp->format('Y-m-d H:i') }} UTC
                                        </time>
                                    </div>

                                    @if ($event->description)
                                        <p class="mt-2 text-xs text-slate-600 leading-relaxed font-sans">
                                            {{ $event->description }}
                                        </p>
                                    @endif

                                    <div class="mt-3 pt-2 border-t border-slate-200/60 flex items-center justify-between text-[10px] text-slate-400 font-mono">
                                        <span>Logged by: <strong class="text-slate-600">{{ $event->creator->name ?? 'System' }}</strong></span>
                                        @if ($event->latitude && $event->longitude)
                                            <span>GPS: {{ number_format((float) $event->latitude, 4) }}, {{ number_format((float) $event->longitude, 4) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="ms-6 text-xs text-slate-400">
                                No milestone checkpoints logged yet.
                            </li>
                        @endforelse
                    </ol>
                </div>

                <!-- Cargo Manifest Line Items Table -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="font-heading font-bold text-base text-midnight">Cargo Manifest Line Items</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $shipment->items->count() }} items registered on cargo manifest.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-xs">
                            <thead class="bg-slate-50 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                                <tr>
                                    <th class="px-5 py-3 text-left">Description</th>
                                    <th class="px-5 py-3 text-left">Quantity</th>
                                    <th class="px-5 py-3 text-left">Unit</th>
                                    <th class="px-5 py-3 text-right">Net Weight (kg)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($shipment->items as $item)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-5 py-3 font-semibold text-slate-900">{{ $item->description }}</td>
                                        <td class="px-5 py-3 font-mono text-slate-700">{{ $item->quantity }}</td>
                                        <td class="px-5 py-3 text-slate-600">{{ $item->unit }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-slate-800">{{ number_format((float) $item->weight_kg, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-4 text-center text-slate-400">No items listed.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Right Column: Exception Management & Operator Actions (4 cols) -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Operational Exceptions Card -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-card p-6">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                        <h3 class="font-heading font-bold text-base text-midnight">
                            Active Exceptions ({{ $shipment->exceptions->count() }})
                        </h3>
                    </div>

                    <div class="space-y-4">
                        @forelse ($shipment->exceptions as $exception)
                            <div class="p-4 rounded-xl border {{ $exception->status === 'RESOLVED' ? 'bg-slate-50 border-slate-200' : 'bg-amber-50/40 border-amber-200' }}">
                                <div class="flex flex-wrap items-center justify-between gap-1 mb-2">
                                    <span class="text-[10px] font-bold font-mono uppercase px-2 py-0.5 rounded bg-white border border-slate-300 text-slate-800">
                                        {{ $exception->type }}
                                    </span>
                                    <span class="text-[10px] font-bold font-mono uppercase px-2 py-0.5 rounded {{ $exception->severity === 'HIGH' ? 'bg-red-100 text-coral-red' : 'bg-amber-100 text-warning-amber' }}">
                                        {{ $exception->severity }}
                                    </span>
                                    <span class="text-[10px] font-bold font-mono uppercase px-2 py-0.5 rounded {{ $exception->status === 'RESOLVED' ? 'bg-emerald-100 text-sage-green' : 'bg-royal-100 text-royal' }}">
                                        {{ $exception->status }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-700 leading-relaxed font-sans whitespace-pre-line">
                                    {{ $exception->description }}
                                </p>

                                <div class="mt-2 text-[10px] text-slate-400 font-mono flex items-center justify-between">
                                    <span>Detected: {{ $exception->detected_at->format('Y-m-d H:i') }}</span>
                                    @if ($exception->resolved_at)
                                        <span class="text-sage-green font-semibold">Resolved: {{ $exception->resolved_at->format('Y-m-d H:i') }}</span>
                                    @endif
                                </div>

                                <!-- Operator Quick Progression Actions -->
                                @can('update', $exception)
                                    @if ($exception->status !== 'RESOLVED')
                                        <div class="mt-3 pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                                            @if ($exception->status === 'OPEN')
                                                <form action="{{ route('shipments.exceptions.update', [$shipment, $exception]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="INVESTIGATING">
                                                    <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold rounded bg-amber-100 hover:bg-amber-200 text-warning-amber transition">
                                                        Investigate
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('shipments.exceptions.update', [$shipment, $exception]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="RESOLVED">
                                                <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold rounded bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-xs">
                                                    Mark Resolved
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        @empty
                            <div class="text-center py-6 text-xs text-slate-400">
                                No exceptions logged for this consignment.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Operator Milestone & Exception Forms (Admin/Operator only) -->
                @can('create', App\Models\TrackingEvent::class)
                    <!-- Accordion Panel: Add Tracking Event -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-card p-6" x-data="{ open: true }">
                        <div class="flex items-center justify-between cursor-pointer" @click="open = !open">
                            <h3 class="font-heading font-bold text-sm text-midnight flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-royal"></span>
                                Log Milestone Event
                            </h3>
                            <button type="button" class="text-slate-400 hover:text-slate-600 text-xs">
                                <span x-show="!open">+ Expand</span>
                                <span x-show="open">&minus; Collapse</span>
                            </button>
                        </div>

                        <form x-show="open" action="{{ route('shipments.tracking-events.store', $shipment) }}" method="POST" class="mt-4 space-y-4">
                            @csrf

                            <div>
                                <x-input-label for="event_type" :value="__('Event / Milestone Type')" />
                                <x-text-input id="event_type" name="event_type" type="text" class="block w-full text-xs font-mono uppercase" required placeholder="e.g. VESSEL_TRANSIT" :value="old('event_type')" />
                                <x-input-error :messages="$errors->get('event_type')" class="mt-1" />
                            </div>

                            @if ($allowedNextStatuses !== [])
                                <div>
                                    <x-input-label for="status" :value="__('Transition Status (Optional)')" />
                                    <select id="status" name="status" class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs font-mono">
                                        <option value="">Keep Current ({{ $shipment->current_status }})</option>
                                        @foreach ($allowedNextStatuses as $next)
                                            <option value="{{ $next }}" {{ old('status') === $next ? 'selected' : '' }}>
                                                Advance to {{ $next }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-1" />
                                </div>
                            @endif

                            <div>
                                <div class="flex items-center justify-between">
                                    <x-input-label for="location_name" :value="__('Checkpoint Location Name')" />
                                    <button type="button"
                                            id="event-lookup-btn"
                                            onclick="lookupEventCoordinates()"
                                            class="text-[11px] font-semibold text-royal hover:underline inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                        Lookup Coordinates
                                    </button>
                                </div>
                                <x-text-input id="location_name" name="location_name" type="text" class="block w-full text-xs" required placeholder="e.g. Port of Singapore" :value="old('location_name')" />
                                <x-input-error :messages="$errors->get('location_name')" class="mt-1" />
                                <div id="event-lookup-feedback" class="text-[11px] mt-1 hidden"></div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <x-input-label for="latitude" :value="__('Latitude')" />
                                    <x-text-input id="latitude" name="latitude" type="number" step="0.0000001" class="block w-full text-xs font-mono" placeholder="1.2644000" :value="old('latitude')" />
                                    <x-input-error :messages="$errors->get('latitude')" class="mt-1" />
                                </div>

                                <div>
                                    <x-input-label for="longitude" :value="__('Longitude')" />
                                    <x-text-input id="longitude" name="longitude" type="number" step="0.0000001" class="block w-full text-xs font-mono" placeholder="103.8220000" :value="old('longitude')" />
                                    <x-input-error :messages="$errors->get('longitude')" class="mt-1" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <x-input-label for="event_timestamp" :value="__('Timestamp')" />
                                    <x-text-input id="event_timestamp" name="event_timestamp" type="datetime-local" class="block w-full text-xs" required :value="old('event_timestamp', now()->format('Y-m-d\TH:i'))" />
                                    <x-input-error :messages="$errors->get('event_timestamp')" class="mt-1" />
                                </div>

                                <div>
                                    <x-input-label for="estimated_arrival" :value="__('Update ETA (Optional)')" />
                                    <x-text-input id="estimated_arrival" name="estimated_arrival" type="datetime-local" class="block w-full text-xs" :value="old('estimated_arrival')" />
                                    <x-input-error :messages="$errors->get('estimated_arrival')" class="mt-1" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="description" :value="__('Milestone Description')" />
                                <textarea id="description" name="description" rows="2" class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" placeholder="Operational checkpoint observations...">{{ old('description') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-1" />
                            </div>

                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-royal hover:bg-royal-700 text-white font-semibold text-xs rounded-lg uppercase tracking-wider transition shadow-sm">
                                Record Milestone
                            </button>
                        </form>
                    </div>

                    <!-- Accordion Panel: Report Operational Exception -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-card p-6" x-data="{ open: false }">
                        <div class="flex items-center justify-between cursor-pointer" @click="open = !open">
                            <h3 class="font-heading font-bold text-sm text-midnight flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-coral-red"></span>
                                Report Exception
                            </h3>
                            <button type="button" class="text-slate-400 hover:text-slate-600 text-xs">
                                <span x-show="!open">+ Expand</span>
                                <span x-show="open">&minus; Collapse</span>
                            </button>
                        </div>

                        <form x-show="open" action="{{ route('shipments.exceptions.store', $shipment) }}" method="POST" class="mt-4 space-y-4">
                            @csrf

                            <div>
                                <x-input-label for="type" :value="__('Exception Classification')" />
                                <select id="type" name="type" class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs font-mono" required>
                                    <option value="">Select Exception Type</option>
                                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                                    <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                                    <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                                    <option value="DAMAGED">DAMAGED</option>
                                    <option value="MISROUTED">MISROUTED</option>
                                    <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="severity" :value="__('Severity Rating')" />
                                <select id="severity" name="severity" class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs font-mono" required>
                                    <option value="LOW">LOW</option>
                                    <option value="MEDIUM" selected>MEDIUM</option>
                                    <option value="HIGH">HIGH (Critical SLA Threat)</option>
                                </select>
                                <x-input-error :messages="$errors->get('severity')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="exception_location" :value="__('Incident Location (Optional)')" />
                                <x-text-input id="exception_location" name="location_name" type="text" class="block w-full text-xs" placeholder="e.g. Port of Rotterdam" :value="old('location_name')" />
                                <x-input-error :messages="$errors->get('location_name')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="exc_estimated_arrival" :value="__('Adjusted Estimated Arrival (Optional)')" />
                                <x-text-input id="exc_estimated_arrival" name="estimated_arrival" type="datetime-local" class="block w-full text-xs" :value="old('estimated_arrival')" />
                                <x-input-error :messages="$errors->get('estimated_arrival')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="exc_description" :value="__('Detailed Incident Description')" />
                                <textarea id="exc_description" name="description" rows="3" required class="block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" placeholder="Describe the operational disruption or customs query...">{{ old('description') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-1" />
                            </div>

                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-coral-red hover:bg-red-700 text-white font-semibold text-xs rounded-lg uppercase tracking-wider transition shadow-sm">
                                Submit Exception Alert
                            </button>
                        </form>
                    </div>
                @endcan

            </div>

        </div>

    </div>

    <!-- Leaflet.js Script & Map Initialization -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        let map = null;
        let mapLayers = [];
        let autoRefreshInterval = null;

        const shipmentMapDataUrl = "{{ route('shipments.map-data', $shipment) }}";

        document.addEventListener('DOMContentLoaded', function () {
            initRouteMap();

            const autoToggle = document.getElementById('auto-refresh-toggle');
            if (autoToggle) {
                autoToggle.addEventListener('change', function () {
                    if (this.checked) {
                        autoRefreshInterval = setInterval(refreshLiveMap, 30000);
                    } else if (autoRefreshInterval) {
                        clearInterval(autoRefreshInterval);
                        autoRefreshInterval = null;
                    }
                });
            }
        });

        let mapStreetLayer = null;
        let mapSatelliteHybrid = null;

        function createCustomPin(color, label, isPulsing = false, pillText = '') {
            const pulseHtml = isPulsing 
                ? `<span class="absolute -inset-1 rounded-full animate-ping opacity-75" style="background-color: ${color};"></span>` 
                : '';

            const pillHtml = pillText 
                ? `<div class="mt-1 px-2 py-0.5 rounded-full bg-slate-900/90 backdrop-blur-md text-white text-[9px] font-bold tracking-tight shadow-md border border-white/30 whitespace-nowrap">${pillText}</div>` 
                : '';

            return L.divIcon({
                className: 'custom-map-marker',
                html: `
                    <div class="relative flex flex-col items-center justify-center select-none transform hover:scale-110 transition-transform -translate-x-1/2 -translate-y-1/2" style="width: max-content;">
                        <div class="relative flex items-center justify-center w-7 h-7 rounded-full shadow-lg border-2 border-white text-white font-bold text-[10px]" style="background-color: ${color};">
                            ${pulseHtml}
                            <span>${label}</span>
                        </div>
                        ${pillHtml}
                    </div>
                `,
                iconSize: [28, pillText ? 48 : 28],
                iconAnchor: [14, pillText ? 24 : 14],
                popupAnchor: [0, -18],
            });
        }

        async function initRouteMap() {
            const mapContainer = document.getElementById('shipment-route-map');
            if (!mapContainer) return;

            map = L.map('shipment-route-map', {
                scrollWheelZoom: false,
                minZoom: 2,
                maxZoom: 18,
                maxBounds: [[-85, -180], [85, 180]],
                maxBoundsViscosity: 1.0,
                worldCopyJump: false,
            });

            // 1. Esri World Imagery (High-Resolution Earth Satellite View)
            const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                minZoom: 2,
                maxZoom: 18,
                noWrap: true,
                bounds: [[-85, -180], [85, 180]],
                attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
            });

            // 2. Esri World Boundaries and Places (Borders & Coastal Place Names Overlay)
            const labelsLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                minZoom: 2,
                maxZoom: 18,
                noWrap: true,
                bounds: [[-85, -180], [85, 180]],
                opacity: 0.95
            });

            mapSatelliteHybrid = L.layerGroup([satLayer, labelsLayer]);

            // 3. OpenStreetMap Streets Layer
            mapStreetLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                minZoom: 2,
                maxZoom: 18,
                noWrap: true,
                bounds: [[-85, -180], [85, 180]],
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
            });

            // Default: Satellite Earth Hybrid
            mapSatelliteHybrid.addTo(map);

            window.addEventListener('resize', () => {
                if (map) {
                    setTimeout(() => map.invalidateSize(), 200);
                }
            });

            await refreshLiveMap();
        }

        function switchDetailBaseLayer(type) {
            if (!map || !mapSatelliteHybrid || !mapStreetLayer) return;

            const satBtn = document.getElementById('detail-layer-btn-satellite');
            const streetBtn = document.getElementById('detail-layer-btn-street');

            if (type === 'satellite') {
                if (map.hasLayer(mapStreetLayer)) map.removeLayer(mapStreetLayer);
                if (!map.hasLayer(mapSatelliteHybrid)) mapSatelliteHybrid.addTo(map);

                if (satBtn) satBtn.className = 'px-2 py-0.5 rounded text-[10px] font-bold transition flex items-center gap-1 bg-royal text-white shadow-xs';
                if (streetBtn) streetBtn.className = 'px-2 py-0.5 rounded text-[10px] font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1 bg-transparent';
            } else {
                if (map.hasLayer(mapSatelliteHybrid)) map.removeLayer(mapSatelliteHybrid);
                if (!map.hasLayer(mapStreetLayer)) mapStreetLayer.addTo(map);

                if (satBtn) satBtn.className = 'px-2 py-0.5 rounded text-[10px] font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1 bg-transparent';
                if (streetBtn) streetBtn.className = 'px-2 py-0.5 rounded text-[10px] font-bold transition flex items-center gap-1 bg-royal text-white shadow-xs';
            }
        }

        async function refreshLiveMap() {
            const refreshBtn = document.getElementById('refresh-map-btn');
            const refreshIcon = document.getElementById('refresh-icon');

            if (refreshIcon) refreshIcon.classList.add('animate-spin');

            try {
                const response = await fetch(shipmentMapDataUrl, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) throw new Error('Failed to load map data');

                const data = await response.json();
                renderMapData(data);
                updateWeatherCard(data.weather, data.latest_position);
            } catch (err) {
                console.warn('Map refresh notice:', err);
            } finally {
                if (refreshIcon) {
                    setTimeout(() => refreshIcon.classList.remove('animate-spin'), 600);
                }
            }
        }

        function renderMapData(data) {
            if (!map) return;

            // Clear previous markers and layers
            mapLayers.forEach(layer => map.removeLayer(layer));
            mapLayers = [];

            const bounds = [];
            const transitCoords = [];

            // 1. Origin Marker (Midnight Navy #0B1F44)
            if (data.origin && data.origin.latitude && data.origin.longitude) {
                const originPt = [data.origin.latitude, data.origin.longitude];
                bounds.push(originPt);
                transitCoords.push(originPt);

                const originMarker = L.marker(originPt, {
                    icon: createCustomPin('#0B1F44', 'O', false, data.origin.code)
                }).addTo(map);

                originMarker.bindPopup(`
                    <div class="text-xs p-1">
                        <div class="font-bold text-midnight font-mono uppercase">ORIGIN HUB</div>
                        <div class="font-semibold text-slate-800">${data.origin.name} (${data.origin.code})</div>
                        <div class="text-slate-500">${data.origin.country}</div>
                        <div class="font-mono text-[10px] text-slate-400 mt-1">${data.origin.latitude.toFixed(4)}, ${data.origin.longitude.toFixed(4)}</div>
                    </div>
                `);

                mapLayers.push(originMarker);
            }

            // 2. Waypoint Events (Chronological)
            if (data.events && data.events.length > 0) {
                data.events.forEach((ev, index) => {
                    if (ev.latitude && ev.longitude) {
                        const pt = [ev.latitude, ev.longitude];
                        bounds.push(pt);
                        transitCoords.push(pt);

                        const isException = ev.is_exception;
                        const markerColor = isException ? '#EF4444' : '#2563EB';
                        const label = isException ? '!' : (index + 1);
                        const pillLabel = ev.location_name ? ev.location_name.replace(/^(port of|pelabuhan)\s+/i, '').substring(0, 15) : '';

                        const marker = L.marker(pt, {
                            icon: createCustomPin(markerColor, label, false, pillLabel)
                        }).addTo(map);

                        marker.bindPopup(`
                            <div class="text-xs p-1 space-y-1">
                                <div class="font-bold ${isException ? 'text-coral-red' : 'text-royal'} font-mono uppercase">
                                    ${ev.event_type}
                                </div>
                                <div class="font-semibold text-slate-800">${ev.location_name}</div>
                                <div class="text-slate-600 font-mono text-[10px]">Time: ${ev.event_timestamp} UTC</div>
                                ${ev.description ? `<p class="text-slate-500 text-[11px] mt-1">${ev.description}</p>` : ''}
                            </div>
                        `);

                        mapLayers.push(marker);
                    }
                });
            }

            // 3. Current / Latest Position Marker (Pulsing Royal Blue #2563EB)
            if (data.latest_position && data.latest_position.latitude && data.latest_position.longitude) {
                const latestPt = [data.latest_position.latitude, data.latest_position.longitude];
                
                const currentMarker = L.marker(latestPt, {
                    icon: createCustomPin('#2563EB', '&bull;', true, 'Posisi Terkini')
                }).addTo(map);

                currentMarker.bindPopup(`
                    <div class="text-xs p-1">
                        <div class="font-bold text-royal font-mono uppercase">LATEST POSITION</div>
                        <div class="font-semibold text-slate-900">${data.latest_position.location_name}</div>
                        <div class="text-slate-500 font-mono text-[10px]">Updated: ${data.latest_position.updated_at} UTC</div>
                    </div>
                `);

                mapLayers.push(currentMarker);
            }

            // 4. Destination Marker (Sage Green #10B981)
            let destPt = null;
            if (data.destination && data.destination.latitude && data.destination.longitude) {
                destPt = [data.destination.latitude, data.destination.longitude];
                bounds.push(destPt);

                const destMarker = L.marker(destPt, {
                    icon: createCustomPin('#10B981', 'D', false, data.destination.code)
                }).addTo(map);

                destMarker.bindPopup(`
                    <div class="text-xs p-1">
                        <div class="font-bold text-sage-green font-mono uppercase">DESTINATION HUB</div>
                        <div class="font-semibold text-slate-800">${data.destination.name} (${data.destination.code})</div>
                        <div class="text-slate-500">${data.destination.country}</div>
                        <div class="font-mono text-[10px] text-slate-400 mt-1">${data.destination.latitude.toFixed(4)}, ${data.destination.longitude.toFixed(4)}</div>
                    </div>
                `);

                mapLayers.push(destMarker);
            }

            // 5. Solid Line: Completed Transit
            if (transitCoords.length >= 2) {
                const completedPolyline = L.polyline(transitCoords, {
                    color: '#38BDF8',
                    weight: 3.5,
                    opacity: 0.9,
                    lineJoin: 'round'
                }).addTo(map);

                mapLayers.push(completedPolyline);
            }

            // 6. Dashed Line: Pending Path to Destination (if not DELIVERED)
            if (data.shipment.current_status !== 'DELIVERED' && destPt && transitCoords.length > 0) {
                const lastCoord = transitCoords[transitCoords.length - 1];
                const pendingPolyline = L.polyline([lastCoord, destPt], {
                    color: '#94A3B8',
                    weight: 2.5,
                    dashArray: '6, 8',
                    opacity: 0.8
                }).addTo(map);

                mapLayers.push(pendingPolyline);
            }

            // Fit map bounds cleanly
            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 6 });
            }

            setTimeout(() => {
                if (map) map.invalidateSize();
            }, 200);
        }

        function updateWeatherCard(weather, latestPos) {
            const cardBody = document.getElementById('weather-card-body');
            if (!cardBody) return;

            if (weather) {
                cardBody.innerHTML = `
                    <div class="p-4 rounded-xl bg-gradient-to-br from-cloud-white to-royal-50/30 border border-slate-200 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    Current Checkpoint Location
                                </div>
                                <div class="font-heading font-bold text-base text-midnight mt-0.5">
                                    ${latestPos?.location_name ?? 'Transit Hub'}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-heading font-extrabold text-3xl text-midnight font-mono">
                                    ${weather.temperature_c.toFixed(1)}&deg;C
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-200/70 text-xs">
                            <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                                <span class="text-[10px] uppercase font-semibold text-slate-400 block">Condition</span>
                                <span class="font-bold text-slate-800">${weather.condition}</span>
                            </div>

                            <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                                <span class="text-[10px] uppercase font-semibold text-slate-400 block">Wind Speed</span>
                                <span class="font-mono font-bold text-slate-800">${weather.wind_speed_kmh.toFixed(1)} km/h</span>
                            </div>
                        </div>

                        <div class="text-[10px] font-mono text-slate-400 text-right">
                            Observed: ${weather.observed_at ? weather.observed_at.substring(0, 16).replace('T', ' ') : 'Live'} UTC
                        </div>
                    </div>
                `;
            } else {
                cardBody.innerHTML = `
                    <div class="p-6 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-500 space-y-2">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/>
                            </svg>
                        </div>
                        <div class="font-bold text-slate-700">Operational weather observation currently unavailable</div>
                        <p class="text-[11px] text-slate-400">Weather feed will activate when coordinates are populated on latest milestone checkpoints.</p>
                    </div>
                `;
            }
        }

        async function lookupEventCoordinates() {
            const locInput = document.getElementById('location_name');
            const feedback = document.getElementById('event-lookup-feedback');
            const btn = document.getElementById('event-lookup-btn');

            let query = locInput.value.replace(/^port\s+of\s+/i, '').trim();
            if (!query) {
                alert('Please enter a location name to search coordinates.');
                locInput.focus();
                return;
            }

            btn.disabled = true;
            btn.classList.add('opacity-50');
            feedback.className = 'text-[11px] mt-1 text-slate-500 font-medium block';
            feedback.innerText = 'Searching coordinates via Open-Meteo...';

            try {
                const response = await fetch(`/internal/geocode?q=${encodeURIComponent(query)}`, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) throw new Error('Network error');

                const data = await response.json();
                if (data.results && data.results.length > 0) {
                    const match = data.results[0];
                    document.getElementById('latitude').value = match.latitude.toFixed(7);
                    document.getElementById('longitude').value = match.longitude.toFixed(7);

                    feedback.className = 'text-[11px] mt-1 text-sage-green font-semibold block';
                    feedback.innerText = `✓ Coordinates set: ${match.display} (${match.latitude.toFixed(4)}, ${match.longitude.toFixed(4)})`;
                } else {
                    feedback.className = 'text-[11px] mt-1 text-amber-600 font-medium block';
                    feedback.innerText = `No coordinates found for "${query}". Please enter city or coordinates manually.`;
                }
            } catch (err) {
                feedback.className = 'text-[11px] mt-1 text-coral-red font-medium block';
                feedback.innerText = 'Geocoding service unavailable.';
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-50');
            }
        }
    </script>
</x-app-layout>
