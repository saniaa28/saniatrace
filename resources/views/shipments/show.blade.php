@php
    $latestEvent = $shipment->trackingEvents->last();
    $currentLocation = $latestEvent?->location_name ?? $shipment->originLocation->name;
    $thresholdHours = (int) config('cargotrace.delay_threshold_hours', 12);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('shipments.index') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                    &larr;
                </a>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight font-mono tabular-nums">
                    {{ $shipment->shipment_number }}
                </h1>
                <x-status-badge :status="$shipment->current_status" />
                @if ($shipment->is_delayed)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-coral-red border border-red-200 font-mono">
                        DELAYED +{{ rtrim(rtrim(number_format((float) $shipment->delay_hours, 2), '0'), '.') }}h
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-sage-green border border-emerald-200 font-mono">
                        ON SCHEDULE
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2">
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
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 pb-6 border-b border-slate-100">
                <!-- Corridor Route -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Shipping Corridor</span>
                    <div class="mt-2 text-xs space-y-1">
                        <div class="font-bold text-midnight text-sm">
                            {{ $shipment->originLocation->code }} &rarr; {{ $shipment->destinationLocation->code }}
                        </div>
                        <div class="text-slate-600 font-medium">
                            {{ $shipment->originLocation->name }} to {{ $shipment->destinationLocation->name }}
                        </div>
                        <div class="text-slate-400 text-[11px]">
                            Route Corridor: <span class="text-slate-700 font-semibold">{{ config('cargotrace.primary_route') }}</span>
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
                        <div class="text-slate-400 text-[11px] font-mono">
                            {{ $shipment->customer->email }}
                        </div>
                    </div>
                </div>

                <!-- Current Dynamic Location -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Current Checkpoint</span>
                    <div class="mt-2 text-xs space-y-1">
                        <div class="flex items-center gap-1.5 font-bold text-royal text-sm">
                            <span class="w-2 h-2 rounded-full bg-royal animate-ping"></span>
                            <span>{{ $currentLocation }}</span>
                        </div>
                        <div class="text-slate-500 text-[11px]">
                            Last Updated: <span class="font-mono">{{ $latestEvent?->event_timestamp->format('Y-m-d H:i') ?? 'At Registration' }} UTC</span>
                        </div>
                        @if ($latestEvent && $latestEvent->latitude && $latestEvent->longitude)
                            <div class="text-slate-400 font-mono text-[10px]">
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

        <!-- Main Two-Column Layout -->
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
                            Total Milestones: <strong class="text-midnight">{{ $shipment->trackingEvents->count() }}</strong>
                        </span>
                    </div>

                    <ol class="relative border-s border-slate-200 ms-3 space-y-8">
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
                                <x-input-label for="location_name" :value="__('Checkpoint Location Name')" />
                                <x-text-input id="location_name" name="location_name" type="text" class="block w-full text-xs" required placeholder="e.g. Port of Singapore" :value="old('location_name')" />
                                <x-input-error :messages="$errors->get('location_name')" class="mt-1" />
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
</x-app-layout>
