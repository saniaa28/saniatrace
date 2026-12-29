<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight flex items-center gap-2">
                    <svg class="w-6 h-6 text-royal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Operations Analytics Dashboard</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Real-time operational overview, SLA indicators, and fleet performance metrics for {{ Auth::user()->name }}.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <x-role-badge :role="Auth::user()->role" />
            </div>
        </div>
    </x-slot>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <div class="space-y-6">

        <!-- Top Metric KPI Cards (V20 Frosted Periwinkle Glass + Mini Sparkline Waves, Clickable) -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            <!-- Total Shipments -->
            <a href="{{ route('shipments.index') }}" class="block cursor-pointer bg-white p-4 pb-2 rounded-2xl border border-slate-200 shadow-card hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200 overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Total Volume</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-indigo-500/15 text-indigo-800">Fleet</span>
                </div>
                <div class="mt-1.5 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-midnight tabular-nums">{{ $totalShipments }}</span>
                    <span class="text-[10px] text-slate-600 font-medium">Vessels</span>
                </div>
                <svg class="w-full h-5 mt-2 -mb-1 text-indigo-600/35 pointer-events-none" viewBox="0 0 120 24" fill="none" preserveAspectRatio="none">
                    <path d="M0 18 Q 18 8, 36 14 T 72 10 T 108 6 L 120 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>

            <!-- In Transit -->
            <a href="{{ route('shipments.index', ['status' => 'IN_TRANSIT']) }}" class="block cursor-pointer bg-white p-4 pb-2 rounded-2xl border border-slate-200 shadow-card hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200 overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-royal">In Transit</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-blue-500/15 text-blue-800">At Sea</span>
                </div>
                <div class="mt-1.5 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-royal tabular-nums">{{ $inTransitCount }}</span>
                    <span class="text-[10px] text-slate-600 font-medium">Sailing</span>
                </div>
                <svg class="w-full h-5 mt-2 -mb-1 text-blue-600/40 pointer-events-none" viewBox="0 0 120 24" fill="none" preserveAspectRatio="none">
                    <path d="M0 16 Q 22 20, 42 12 T 84 14 T 120 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>

            <!-- Delivered -->
            <a href="{{ route('shipments.index', ['status' => 'DELIVERED']) }}" class="block cursor-pointer bg-white p-4 pb-2 rounded-2xl border border-slate-200 shadow-card hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200 overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Delivered</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/15 text-emerald-800">POD</span>
                </div>
                <div class="mt-1.5 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-emerald-700 tabular-nums">{{ $deliveredCount }}</span>
                    <span class="text-[10px] text-slate-600 font-medium">Arrived</span>
                </div>
                <svg class="w-full h-5 mt-2 -mb-1 text-emerald-600/45 pointer-events-none" viewBox="0 0 120 24" fill="none" preserveAspectRatio="none">
                    <path d="M0 20 Q 25 16, 48 11 T 90 9 T 120 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>

            <!-- Delayed Alerts -->
            <a href="{{ route('shipments.index', ['delay_status' => 'delayed']) }}" class="block cursor-pointer bg-white p-4 pb-2 rounded-2xl border border-slate-200 shadow-card hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200 overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Delayed</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-amber-500/20 text-amber-800 font-mono">{{ $delayRate }}%</span>
                </div>
                <div class="mt-1.5 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-amber-700 tabular-nums">{{ $delayedCount }}</span>
                    <span class="text-[10px] text-amber-800 font-medium">&gt;12h SLA</span>
                </div>
                <svg class="w-full h-5 mt-2 -mb-1 text-amber-600/45 pointer-events-none" viewBox="0 0 120 24" fill="none" preserveAspectRatio="none">
                    <path d="M0 10 Q 24 18, 48 9 T 92 15 T 120 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>

            <!-- Open Exceptions -->
            <a href="{{ route('shipments.index', ['exception' => 'open']) }}" class="block cursor-pointer bg-white p-4 pb-2 rounded-2xl border border-slate-200 shadow-card hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200 overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-red-700">Incidents</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-red-500/15 text-red-800">Holds</span>
                </div>
                <div class="mt-1.5 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-red-700 tabular-nums">{{ $openExceptionsCount }}</span>
                    <span class="text-[10px] text-red-700 font-medium">Open</span>
                </div>
                <svg class="w-full h-5 mt-2 -mb-1 text-red-600/40 pointer-events-none" viewBox="0 0 120 24" fill="none" preserveAspectRatio="none">
                    <path d="M0 14 Q 20 6, 46 16 T 88 10 T 120 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>

            <!-- Group Scenario Primary KPI -->
            <a href="{{ route('reports.index') }}" class="block cursor-pointer bg-white p-4 pb-2 rounded-2xl border border-slate-200 shadow-card hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200 overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-royal">On-Time SLA</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/15 text-emerald-800">Target 95%</span>
                </div>
                <div class="mt-1.5 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-midnight tabular-nums">{{ $onTimeRate }}%</span>
                    <span class="text-[10px] text-slate-600 font-medium">Rate</span>
                </div>
                <svg class="w-full h-5 mt-2 -mb-1 text-blue-600/45 pointer-events-none" viewBox="0 0 120 24" fill="none" preserveAspectRatio="none">
                    <path d="M0 17 Q 25 11, 52 13 T 92 7 T 120 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>
        </div>

        <!-- Scenario Information Banner (V20 Deep Sapphire Dark Glass) -->
        <div class="glass-dark-card rounded-2xl p-4 text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                <span class="p-2 rounded-xl bg-white/10 border border-white/15 text-royal-300">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <div>
                    <span class="font-bold text-white uppercase tracking-wider text-[11px] block">
                        Corridor: {{ config('cargotrace.primary_route') }}
                    </span>
                    <span class="text-slate-300 text-[11px]">
                        Primary KPI: <strong class="text-white">{{ $primaryKpi }}</strong> &bull; Delay Threshold: <strong class="text-white">{{ config('cargotrace.delay_threshold_hours') }} Hours</strong> &bull; Primary Exception: <strong class="text-amber-300">{{ config('cargotrace.primary_exception') }}</strong>
                    </span>
                </div>
            </div>
            <a href="{{ route('global-map.index') }}" class="px-3.5 py-1.5 rounded-xl bg-royal/90 hover:bg-blue-500 border border-white/20 text-white font-semibold text-xs transition shadow-sm shrink-0">
                Live Fleet Map &rarr;
            </a>
        </div>

        <!-- Maritime Sea Freight Breakdown Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Total Ocean Vessels -->
            <div class="bg-gradient-to-br from-indigo-900/90 via-midnight/90 to-slate-900/90 backdrop-blur-xl rounded-2xl p-4 text-white border border-white/20 shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5 text-indigo-300 text-[11px] font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                        <span>Laut / Ocean Freight</span>
                    </div>
                    <div class="mt-2 text-2xl font-mono font-extrabold text-white">
                        {{ $oceanShipmentsCount ?? 0 }} <span class="text-xs font-normal text-indigo-200">Kargo Kapal</span>
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1">Armada Kapal Kontainer FCL / LCL</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-indigo-500/80 text-white text-xs font-semibold border border-white/20 transition">
                    Semua Kapal &rarr;
                </a>
            </div>

            <!-- International Deep-Sea Corridor -->
            <div class="bg-gradient-to-br from-sky-900/90 via-slate-900/90 to-midnight/90 backdrop-blur-xl rounded-2xl p-4 text-white border border-white/20 shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5 text-sky-300 text-[11px] font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                        <span>Pelayaran Internasional</span>
                    </div>
                    <div class="mt-2 text-2xl font-mono font-extrabold text-white">
                        {{ $internationalOceanCount ?? 0 }} <span class="text-xs font-normal text-sky-200">Kapal Ekspor/Impor</span>
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1">Koridor Asia Tenggara &harr; Eropa</p>
                </div>
                <a href="{{ route('shipments.index', ['corridor' => 'international']) }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-sky-500/80 text-white text-xs font-semibold border border-white/20 transition">
                    Filter Global &rarr;
                </a>
            </div>

            <!-- Domestic Nusantara Sea Freight -->
            <div class="bg-gradient-to-br from-teal-900/90 via-slate-900/90 to-midnight/90 backdrop-blur-xl rounded-2xl p-4 text-white border border-white/20 shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5 text-teal-300 text-[11px] font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                        <span>Pelayaran Nusantara</span>
                    </div>
                    <div class="mt-2 text-2xl font-mono font-extrabold text-white">
                        {{ $domesticOceanCount ?? 0 }} <span class="text-xs font-normal text-teal-200">Kapal Domestik</span>
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1">Jalur Pelabuhan Antar-Pulau ID</p>
                </div>
                <a href="{{ route('shipments.index', ['corridor' => 'domestic']) }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-teal-500/80 text-white text-xs font-semibold border border-white/20 transition">
                    Filter Domestik &rarr;
                </a>
            </div>
        </div>

        <!-- Chart.js Visualizations (2 Columns) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Chart 1: Status Distribution (Doughnut) -->
            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 shadow-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                        <h2 class="font-heading font-bold text-sm text-midnight flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-royal"></span>
                            <span>Fleet Status Distribution</span>
                        </h2>
                        <span class="text-[10px] font-mono text-slate-400">Lifecycle Breakdown</span>
                    </div>
                    <div class="h-64 relative flex items-center justify-center">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between text-[11px] text-slate-500 gap-2">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-600"></span> In Transit</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Delivered</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Booked</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-400"></span> Created</span>
                </div>
            </div>

            <!-- Chart 2: Volume by Carrier (Bar) -->
            <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                        <h2 class="font-heading font-bold text-sm text-midnight flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-midnight"></span>
                            <span>Consignments by Carrier</span>
                        </h2>
                        <span class="text-[10px] font-mono text-slate-400">Volume Allocation</span>
                    </div>
                    <div class="h-64 relative">
                        <canvas id="carrierChart"></canvas>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Maritime Ocean Freight Allocations</span>
                    <a href="{{ route('reports.index') }}" class="text-royal hover:underline font-semibold">View Detailed SLA Report &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Recent Activity: Latest Shipments & Active Exceptions -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Latest Shipments Table (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-heading font-bold text-sm text-midnight">
                        Recent Consignments
                    </h2>
                    <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-royal hover:underline">
                        View All ({{ $totalShipments }}) &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-2.5 px-4">Shipment #</th>
                                <th class="py-2.5 px-4">Corridor</th>
                                <th class="py-2.5 px-4">Carrier</th>
                                <th class="py-2.5 px-4">Status</th>
                                <th class="py-2.5 px-4 text-right">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-sans">
                            @forelse ($recentShipments as $shipment)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4 font-mono font-bold text-slate-900 select-none no-copy-resi">
                                        {{ $shipment->shipment_number }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-600">
                                        {{ $shipment->originLocation->code }} &rarr; {{ $shipment->destinationLocation->code }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-600 font-medium">
                                        {{ $shipment->carrier->code }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <x-status-badge :status="$shipment->current_status" />
                                        @if ($shipment->is_delayed)
                                            <span class="ml-1 inline-flex items-center px-1.5 py-0.2 rounded text-[9px] font-bold font-mono bg-red-100 text-coral-red">
                                                +{{ (int) $shipment->delay_hours }}h
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="{{ route('shipments.show', $shipment) }}" class="text-royal hover:underline font-semibold text-xs">
                                            Track &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400">No shipments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Active Exceptions Table (5 cols - V20 Deep Sapphire Dark Glass Panel) -->
            <div class="lg:col-span-5 glass-dark-card rounded-2xl overflow-hidden text-white">
                <div class="px-5 py-3.5 border-b border-white/15 flex items-center justify-between">
                    <h2 class="font-heading font-bold text-sm text-white flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-coral-red animate-pulse"></span>
                        <span>Active Exceptions</span>
                    </h2>
                    <span class="text-xs font-mono font-bold text-red-200 bg-red-500/20 border border-red-400/30 px-2.5 py-0.5 rounded-full">
                        {{ $openExceptionsCount }} Active
                    </span>
                </div>
                <div class="divide-y divide-white/10 text-xs">
                    @forelse ($recentExceptions as $exception)
                        <div class="p-3.5 hover:bg-white/5 transition space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-white font-mono">{{ $exception->type }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ $exception->severity === 'HIGH' ? 'bg-red-500/25 text-red-200 border border-red-400/30' : 'bg-amber-500/25 text-amber-200 border border-amber-400/30' }}">
                                    {{ $exception->severity }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-300 line-clamp-2">{{ $exception->description }}</p>
                            <div class="flex items-center justify-between text-[10px] text-slate-400 pt-1">
                                <span>Detected: {{ $exception->detected_at->diffForHumans() }}</span>
                                <a href="{{ route('shipments.show', $exception->shipment_id) }}" class="text-sky-300 hover:text-white hover:underline font-semibold">
                                    View Consignment &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-300 space-y-1">
                            <svg class="w-8 h-8 mx-auto text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="font-semibold text-white text-xs">Zero active incident holds</p>
                            <p class="text-[11px] text-slate-300/80">All consignments are moving under nominal operational parameters.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Chart.js Initialization Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Chart 1: Status Distribution (Doughnut)
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($statusLabels),
                        datasets: [{
                            data: @json($statusCounts),
                            backgroundColor: [
                                '#64748B', // CREATED
                                '#F59E0B', // BOOKED
                                '#3B82F6', // PICKED_UP
                                '#2563EB', // IN_TRANSIT
                                '#10B981', // DELIVERED
                                '#EF4444', // CANCELLED
                            ],
                            borderWidth: 2,
                            borderColor: 'rgba(226, 232, 248, 0.75)',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        cutout: '65%'
                    }
                });
            }

            // Chart 2: Shipments by Carrier (Bar)
            const carrierCtx = document.getElementById('carrierChart');
            if (carrierCtx) {
                new Chart(carrierCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($carrierLabels),
                        datasets: [{
                            label: 'Consignments',
                            data: @json($carrierCounts),
                            backgroundColor: '#2563EB',
                            hoverBackgroundColor: '#1D4ED8',
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    font: { size: 10 },
                                    color: '#334155'
                                },
                                grid: {
                                    color: 'rgba(15, 23, 42, 0.08)'
                                }
                            },
                            x: {
                                ticks: {
                                    font: { size: 10, weight: 'bold' },
                                    color: '#1E293B'
                                },
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
