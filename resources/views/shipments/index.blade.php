<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    Shipment Visibility Portal
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    @if (Auth::user()->isCustomer())
                        Tracking international consignments assigned to {{ Auth::user()->name }}.
                    @else
                        Active international freight manifests across carriers, sea routes, and hub checkpoints.
                    @endif
                </p>
            </div>
            @can('create', App\Models\Shipment::class)
                <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-royal text-white text-xs font-semibold rounded-lg hover:bg-royal-700 transition shadow-xs uppercase tracking-wider">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>New Consignment</span>
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Sea Corridor Quick Filter Tabs -->
        <div class="flex flex-wrap items-center gap-2">
            @php
                $activeCorridor = strtolower((string) request('corridor', ''));
            @endphp
            <a href="{{ request()->fullUrlWithQuery(['corridor' => null]) }}"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border backdrop-blur-md"
               style="{{ $activeCorridor === '' ? 'background: linear-gradient(90deg, #3B82F6 0%, #2563EB 100%) !important; color: #ffffff !important; border-color: rgba(255,255,255,0.35) !important; box-shadow: 0 8px 20px -5px rgba(59,130,246,0.55);' : 'background-color: rgba(212, 222, 245, 0.72); color: #0F172A; border-color: rgba(255,255,255,0.6);' }}">
                <span>Semua Kapal Laut (Ocean Freight)</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold"
                      style="{{ $activeCorridor === '' ? 'background-color: rgba(255,255,255,0.22) !important; color: #ffffff !important;' : 'background-color: rgba(255,255,255,0.55); color: #1E293B;' }}">
                    {{ $allCount ?? $shipments->total() }}
                </span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['corridor' => 'international']) }}"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border backdrop-blur-md"
               style="{{ $activeCorridor === 'international' ? 'background: linear-gradient(90deg, #3B82F6 0%, #2563EB 100%) !important; color: #ffffff !important; border-color: rgba(255,255,255,0.35) !important; box-shadow: 0 8px 20px -5px rgba(59,130,246,0.55);' : 'background-color: rgba(212, 222, 245, 0.72); color: #0F172A; border-color: rgba(255,255,255,0.6);' }}">
                <span>Pelayaran Internasional</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold"
                      style="{{ $activeCorridor === 'international' ? 'background-color: rgba(255,255,255,0.22) !important; color: #ffffff !important;' : 'background-color: rgba(255,255,255,0.55); color: #1E293B;' }}">
                    {{ $internationalCount ?? 0 }}
                </span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['corridor' => 'domestic']) }}"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border backdrop-blur-md"
               style="{{ $activeCorridor === 'domestic' ? 'background: linear-gradient(90deg, #3B82F6 0%, #2563EB 100%) !important; color: #ffffff !important; border-color: rgba(255,255,255,0.35) !important; box-shadow: 0 8px 20px -5px rgba(59,130,246,0.55);' : 'background-color: rgba(212, 222, 245, 0.72); color: #0F172A; border-color: rgba(255,255,255,0.6);' }}">
                <span>Pelayaran Nusantara (Domestik)</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold"
                      style="{{ $activeCorridor === 'domestic' ? 'background-color: rgba(255,255,255,0.22) !important; color: #ffffff !important;' : 'background-color: rgba(255,255,255,0.55); color: #1E293B;' }}">
                    {{ $domesticCount ?? 0 }}
                </span>
            </a>
        </div>

        <!-- Multi-Criteria Search & Filter Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card p-5">
            <form method="GET" action="{{ route('shipments.index') }}" class="space-y-4">
                <!-- Row 1: Search & Core Filters -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <!-- Text Search -->
                    <div class="sm:col-span-5 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search by shipment # or cargo description..."
                               class="w-full pl-9 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-royal focus:border-royal">
                    </div>

                    <!-- Status Filter -->
                    <div class="sm:col-span-3">
                        <select name="status" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal">
                            <option value="">All Statuses</option>
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Carrier Filter -->
                    <div class="sm:col-span-2">
                        <select name="carrier_id" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal">
                            <option value="">All Carriers</option>
                            @foreach ($carriers as $carrier)
                                <option value="{{ $carrier->id }}" {{ (string) request('carrier_id') === (string) $carrier->id ? 'selected' : '' }}>
                                    {{ $carrier->name }} ({{ $carrier->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Delay Status -->
                    <div class="sm:col-span-2">
                        <select name="delay_status" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal">
                            <option value="">Any Schedule</option>
                            <option value="on_time" {{ request('delay_status') === 'on_time' ? 'selected' : '' }}>On Schedule</option>
                            <option value="delayed" {{ request('delay_status') === 'delayed' ? 'selected' : '' }}>Delayed Only</option>
                        </select>
                    </div>
                </div>

                <!-- Row 2: Origin, Destination, Dates, Sort & Actions -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center pt-2 border-t border-slate-100 text-xs">
                    <!-- Origin Port -->
                    <div class="sm:col-span-3">
                        <select name="origin_location_id" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-royal focus:border-royal">
                            <option value="">Any Origin Hub</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" {{ (string) request('origin_location_id') === (string) $loc->id ? 'selected' : '' }}>
                                    From: {{ $loc->name }} ({{ $loc->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Destination Port -->
                    <div class="sm:col-span-3">
                        <select name="destination_location_id" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-royal focus:border-royal">
                            <option value="">Any Destination</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" {{ (string) request('destination_location_id') === (string) $loc->id ? 'selected' : '' }}>
                                    To: {{ $loc->name }} ({{ $loc->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Departure Date From -->
                    <div class="sm:col-span-2">
                        <input type="date"
                               name="date_from"
                               value="{{ request('date_from') }}"
                               title="Expected Departure From"
                               class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5 focus:ring-royal focus:border-royal">
                    </div>

                    <!-- Departure Date To -->
                    <div class="sm:col-span-2">
                        <input type="date"
                               name="date_to"
                               value="{{ request('date_to') }}"
                               title="Expected Departure To"
                               class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5 focus:ring-royal focus:border-royal">
                    </div>

                    <!-- Sorting -->
                    <div class="sm:col-span-2">
                        <select name="sort" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-royal focus:border-royal">
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Sort: Newest</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Sort: Oldest</option>
                            <option value="expected_arrival" {{ request('sort') === 'expected_arrival' ? 'selected' : '' }}>Sort: ETA</option>
                            <option value="delay_hours" {{ request('sort') === 'delay_hours' ? 'selected' : '' }}>Sort: Delay</option>
                        </select>
                    </div>
                </div>

                <!-- Submit / Reset Action Buttons -->
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <span class="text-slate-400 font-medium">
                        Found <strong class="text-midnight font-mono">{{ $shipments->total() }}</strong> matching consignments
                    </span>

                    <div class="flex items-center gap-2">
                        @if (request()->hasAny(['search', 'status', 'carrier_id', 'delay_status', 'exception', 'origin_location_id', 'destination_location_id', 'date_from', 'date_to', 'sort', 'corridor']))
                            <a href="{{ route('shipments.index') }}"
                               class="px-3 py-1.5 text-slate-500 hover:text-slate-800 border border-slate-300 rounded-lg font-semibold hover:bg-slate-50 transition">
                                Clear Filters
                            </a>
                        @endif

                        <button type="submit"
                                class="px-5 py-1.5 bg-midnight hover:bg-slate-800 text-white font-semibold rounded-lg transition shadow-xs">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Shipments Table Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-5 py-3.5 text-left">Shipment Number</th>
                            <th class="px-5 py-3.5 text-left">Corridor Route</th>
                            @if (!Auth::user()->isCustomer())
                                <th class="px-5 py-3.5 text-left">Customer</th>
                            @endif
                            <th class="px-5 py-3.5 text-left">Moda & Carrier</th>
                            <th class="px-5 py-3.5 text-left">Arrival ETA</th>
                            <th class="px-5 py-3.5 text-left">Status & Alerts</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($shipments as $shipment)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-mono font-bold text-royal select-none no-copy-resi">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="hover:underline select-none no-copy-resi">
                                        {{ $shipment->shipment_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-midnight">
                                        {{ $shipment->originLocation->name }} ({{ $shipment->originLocation->code }})
                                        &rarr;
                                        {{ $shipment->destinationLocation->name }} ({{ $shipment->destinationLocation->code }})
                                    </div>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $shipment->cargo_type }} &bull; {{ number_format((float) $shipment->weight_kg, 2) }} kg
                                    </div>
                                </td>
                                @if (!Auth::user()->isCustomer())
                                    <td class="px-5 py-4 text-slate-700 font-medium">
                                        {{ $shipment->customer->name }}
                                    </td>
                                @endif
                                <td class="px-5 py-4">
                                    <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $shipment->transport_mode_details['class'] }}">
                                        <span>{{ $shipment->transport_mode_details['badge'] }}</span>
                                    </div>
                                    <div class="font-medium text-slate-900 mt-1">{{ $shipment->carrier->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $shipment->carrier->code }} &bull; {{ $shipment->transport_mode_details['vehicle_type'] }}</div>
                                </td>
                                <td class="px-5 py-4 font-mono text-slate-600">
                                    <div>{{ $shipment->estimated_arrival->format('Y-m-d H:i') }}</div>
                                    <div class="text-[10px] text-slate-400">SLA: {{ $shipment->expected_arrival->format('Y-m-d') }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <x-status-badge :status="$shipment->current_status" />
                                        @if ($shipment->is_delayed)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-coral-red border border-red-200 font-mono">
                                                DELAYED +{{ rtrim(rtrim(number_format((float) $shipment->delay_hours, 2), '0'), '.') }}h
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap font-medium">
                                    @can('view', $shipment)
                                        <a href="{{ route('shipments.show', $shipment) }}" class="text-royal hover:underline">
                                            View
                                        </a>
                                    @endcan
                                    @can('update', $shipment)
                                        <a href="{{ route('shipments.edit', $shipment) }}" class="text-slate-600 hover:text-midnight">
                                            Edit
                                        </a>
                                    @endcan
                                    @can('delete', $shipment)
                                        <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" class="inline" onsubmit="return confirm('Delete shipment {{ $shipment->shipment_number }} permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-coral-red hover:text-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->isCustomer() ? 6 : 7 }}" class="px-5 py-12 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <p class="font-medium text-slate-600">No shipments found matching the specified search criteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($shipments->hasPages())
                <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $shipments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
