<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    Shipment Visibility Portal
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    @if (Auth::user()->isCustomer())
                        Tracking consignments assigned to {{ Auth::user()->name }}.
                    @else
                        Active international freight manifests across carriers and hubs.
                    @endif
                </p>
            </div>
            @can('create', App\Models\Shipment::class)
                <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-4 py-2 bg-royal text-white text-xs font-semibold rounded-lg hover:bg-royal-700 transition shadow-sm uppercase tracking-wider">
                    + New Shipment
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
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
                            <th class="px-5 py-3.5 text-left">Carrier</th>
                            <th class="px-5 py-3.5 text-left">Arrival ETA</th>
                            <th class="px-5 py-3.5 text-left">Status & Alerts</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($shipments as $shipment)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-mono font-bold text-royal">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="hover:underline">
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
                                <td class="px-5 py-4 text-slate-700">
                                    <div class="font-medium text-slate-900">{{ $shipment->carrier->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $shipment->carrier->code }}</div>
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
                                <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <div class="font-bold text-slate-700 text-sm">No Shipments Found</div>
                                    <div class="text-xs text-slate-400 mt-1">Create a new shipment or adjust your search filters.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($shipments->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $shipments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
