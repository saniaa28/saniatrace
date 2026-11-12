<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    Operations Dashboard
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Real-time status overview for {{ Auth::user()->name }}.</p>
            </div>
            <div class="flex items-center gap-2">
                <x-role-badge :role="Auth::user()->role" />
            </div>
        </div>
    </x-slot>

    @php
        $user = Auth::user();
        $query = \App\Models\Shipment::query();
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }
        $totalShipments = (clone $query)->count();
        $inTransitCount = (clone $query)->where('current_status', 'IN_TRANSIT')->count();
        $deliveredCount = (clone $query)->where('current_status', 'DELIVERED')->count();
        $delayedCount = (clone $query)->where('is_delayed', true)->count();
        $recentShipments = (clone $query)->with(['carrier', 'originLocation', 'destinationLocation', 'customer'])
            ->latest()
            ->take(5)
            ->get();
    @endphp

    <div class="space-y-6">
        <!-- Top Metric KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Shipments -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Tracked</span>
                    <span class="p-2 rounded-lg bg-slate-100 text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="font-heading font-extrabold text-2xl text-midnight tabular-nums">{{ $totalShipments }}</span>
                    <span class="text-xs text-slate-500">consignments</span>
                </div>
            </div>

            <!-- In Transit -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">In Transit</span>
                    <span class="p-2 rounded-lg bg-amber-50 text-warning-amber">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="font-heading font-extrabold text-2xl text-midnight tabular-nums">{{ $inTransitCount }}</span>
                    <span class="text-xs text-warning-amber font-semibold">Active voyages</span>
                </div>
            </div>

            <!-- Delivered -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Delivered</span>
                    <span class="p-2 rounded-lg bg-emerald-50 text-sage-green">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="font-heading font-extrabold text-2xl text-midnight tabular-nums">{{ $deliveredCount }}</span>
                    <span class="text-xs text-sage-green font-semibold">POD confirmed</span>
                </div>
            </div>

            <!-- Delayed Alerts -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Delay Alerts</span>
                    <span class="p-2 rounded-lg bg-red-50 text-coral-red">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="font-heading font-extrabold text-2xl text-coral-red tabular-nums">{{ $delayedCount }}</span>
                    <span class="text-xs text-coral-red font-semibold">&gt; {{ config('cargotrace.delay_threshold_hours') }}h SLA variance</span>
                </div>
            </div>
        </div>

        <!-- Group Scenario Parameter Bar -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-card">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 border-b border-slate-100 gap-2">
                <h3 class="font-heading font-bold text-sm text-midnight">Logistics Scenario & KPI Configuration</h3>
                <span class="text-[11px] font-mono text-slate-400">Environment Driven Parameters</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4 text-xs">
                <div class="p-3 bg-cloud-white rounded-lg border border-slate-100">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Primary Corridor</div>
                    <div class="mt-1 font-semibold text-slate-900 font-mono">{{ config('cargotrace.primary_route') }}</div>
                </div>
                <div class="p-3 bg-cloud-white rounded-lg border border-slate-100">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Delay Threshold</div>
                    <div class="mt-1 font-semibold text-slate-900 font-mono">{{ config('cargotrace.delay_threshold_hours') }} Hours</div>
                </div>
                <div class="p-3 bg-cloud-white rounded-lg border border-slate-100">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Primary Exception</div>
                    <div class="mt-1 font-semibold text-slate-900 font-mono">{{ config('cargotrace.primary_exception') }}</div>
                </div>
                <div class="p-3 bg-cloud-white rounded-lg border border-slate-100">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Primary KPI</div>
                    <div class="mt-1 font-semibold text-slate-900 font-mono">{{ config('cargotrace.primary_kpi') }}</div>
                </div>
            </div>
        </div>

        <!-- Recent Shipments Table Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
            <div class="p-5 flex items-center justify-between border-b border-slate-100">
                <div>
                    <h3 class="font-heading font-bold text-base text-midnight">Recent Shipments</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Latest shipments registered on SaniaTrace.</p>
                </div>
                <div class="flex items-center gap-3">
                    @can('create', App\Models\Shipment::class)
                        <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-3 py-1.5 bg-royal text-white text-xs font-semibold rounded-lg hover:bg-royal-700 transition shadow-xs">
                            + New Shipment
                        </a>
                    @endcan
                    <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-royal hover:underline">
                        View All &rarr;
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-5 py-3 text-left">Shipment Number</th>
                            <th class="px-5 py-3 text-left">Route</th>
                            <th class="px-5 py-3 text-left">Carrier</th>
                            @if (!Auth::user()->isCustomer())
                                <th class="px-5 py-3 text-left">Customer</th>
                            @endif
                            <th class="px-5 py-3 text-left">ETA</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($recentShipments as $shipment)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-3.5 font-mono font-bold text-royal">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="hover:underline">
                                        {{ $shipment->shipment_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-midnight">
                                        {{ $shipment->originLocation->code }} &rarr; {{ $shipment->destinationLocation->code }}
                                    </div>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $shipment->originLocation->country }} to {{ $shipment->destinationLocation->country }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-medium text-slate-700">
                                    {{ $shipment->carrier->name }}
                                </td>
                                @if (!Auth::user()->isCustomer())
                                    <td class="px-5 py-3.5 text-slate-600">
                                        {{ $shipment->customer->name }}
                                    </td>
                                @endif
                                <td class="px-5 py-3.5 font-mono text-slate-600">
                                    {{ $shipment->estimated_arrival->format('Y-m-d H:i') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-1.5">
                                        <x-status-badge :status="$shipment->current_status" />
                                        @if ($shipment->is_delayed)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-coral-red border border-red-200 font-mono">
                                                +{{ rtrim(rtrim(number_format((float) $shipment->delay_hours, 2), '0'), '.') }}h
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right font-medium">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="text-royal hover:underline">
                                        Details &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-slate-400">
                                    No shipments available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
