<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight flex items-center gap-2">
                    <svg class="w-6 h-6 text-royal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Operational SLA and Exception Reports</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Carrier service-level agreements, on-time delivery benchmarks, and incident occurrence statistics.
                </p>
            </div>

            <!-- Print & Export Action Controls -->
            <div class="flex items-center gap-2 print:hidden">
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Print Report</span>
                </button>

                <a href="{{ route('reports.export', request()->all()) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-royal hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Date Range Filter Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card p-4 print:hidden">
            <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-4">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Date From</label>
                    <input type="date"
                           name="date_from"
                           value="{{ $dateFrom }}"
                           class="w-full text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-royal focus:border-royal">
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Date To</label>
                    <input type="date"
                           name="date_to"
                           value="{{ $dateTo }}"
                           class="w-full text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-royal focus:border-royal">
                </div>

                <div class="sm:col-span-4 flex items-center gap-2">
                    <button type="submit"
                            class="w-full py-2 bg-midnight hover:bg-slate-800 text-white font-semibold text-xs rounded-lg transition shadow-xs">
                        Filter Report
                    </button>
                    @if ($dateFrom || $dateTo)
                        <a href="{{ route('reports.index') }}"
                           class="px-3 py-2 text-slate-500 hover:text-slate-800 border border-slate-300 rounded-lg text-xs font-semibold hover:bg-slate-50 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Executive Summary KPI Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Primary KPI Card: On-Time Delivery Rate -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">{{ $primaryKpiName }}</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold font-mono text-royal tabular-nums">{{ $onTimeRate }}%</span>
                    <span class="text-[11px] font-medium text-slate-500 font-mono">{{ $onTimeShipments }}/{{ $totalShipments }}</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                    <div class="bg-royal h-1.5 rounded-full" style="width: {{ min(100, $onTimeRate) }}%"></div>
                </div>
            </div>

            <!-- Total Shipments -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Volume Analyzed</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold font-mono text-midnight tabular-nums">{{ $totalShipments }}</span>
                    <span class="text-[11px] text-slate-400 font-medium">Consignments</span>
                </div>
                <p class="text-[10px] text-slate-400 mt-2">Active in selected report window</p>
            </div>

            <!-- Delayed Shipments -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-warning-amber"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-warning-amber">Delay Ratio</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold font-mono text-warning-amber tabular-nums">{{ $delayedShipments }}</span>
                    <span class="text-[11px] text-slate-500 font-mono font-medium">
                        {{ $totalShipments > 0 ? round(($delayedShipments / $totalShipments) * 100, 1) : 0 }}%
                    </span>
                </div>
                <p class="text-[10px] text-slate-400 mt-2">ETA exceeded threshold</p>
            </div>

            <!-- Incident Exceptions -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-coral-red"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-coral-red">Incident Exceptions</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold font-mono text-coral-red tabular-nums">{{ $totalExceptions }}</span>
                    <span class="text-[11px] text-coral-red font-mono font-medium">{{ $activeExceptions }} Active</span>
                </div>
                <p class="text-[10px] text-slate-400 mt-2">Customs, weather & port delays</p>
            </div>
        </div>

        <!-- Carrier Performance Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-heading font-bold text-sm text-midnight">
                        Carrier Performance and Reliability Benchmark
                    </h2>
                    <p class="text-[11px] text-slate-400">Carrier breakdown evaluating transit fidelity, delayed legs, and average delay hours.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4">Carrier</th>
                            <th class="py-3 px-4 text-center">Total Volume</th>
                            <th class="py-3 px-4 text-center">On-Time</th>
                            <th class="py-3 px-4 text-center">Delayed</th>
                            <th class="py-3 px-4 text-center">Avg Delay</th>
                            <th class="py-3 px-4 text-right">Reliability Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-sans">
                        @forelse ($carrierPerformance as $carrier)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4 font-semibold text-slate-900">
                                    {{ $carrier['name'] }}
                                    <span class="text-slate-400 font-mono text-[10px] ml-1">({{ $carrier['code'] }})</span>
                                </td>
                                <td class="py-3 px-4 text-center font-mono font-bold text-slate-800">
                                    {{ $carrier['total'] }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-sage-green font-semibold">
                                    {{ $carrier['on_time'] }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-coral-red font-semibold">
                                    {{ $carrier['delayed'] }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-slate-600">
                                    {{ $carrier['avg_delay_hours'] }}h
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold font-mono {{ $carrier['reliability_rate'] >= 80 ? 'bg-emerald-50 text-sage-green border border-emerald-200' : 'bg-amber-50 text-warning-amber border border-amber-200' }}">
                                        {{ $carrier['reliability_rate'] }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">No carrier data available in this date range.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Exception Frequency Breakdown -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100">
                <h2 class="font-heading font-bold text-sm text-midnight">
                    Exception Incidents by Category
                </h2>
                <p class="text-[11px] text-slate-400">Frequency breakdown of operational holds, customs verifications, and route anomalies.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4">Exception Category</th>
                            <th class="py-3 px-4 text-center">Total Incidents</th>
                            <th class="py-3 px-4 text-center">Open</th>
                            <th class="py-3 px-4 text-center">Investigating</th>
                            <th class="py-3 px-4 text-center">Resolved</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-sans">
                        @forelse ($exceptionStats as $type => $stats)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4 font-mono font-bold text-slate-900">
                                    {{ $type }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono font-bold text-slate-800">
                                    {{ $stats['total'] }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-coral-red font-semibold">
                                    {{ $stats['open'] }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-warning-amber font-semibold">
                                    {{ $stats['investigating'] }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-sage-green font-semibold">
                                    {{ $stats['resolved'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">Zero exceptions recorded for the selected window.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
