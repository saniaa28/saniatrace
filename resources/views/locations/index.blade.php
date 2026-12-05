@php
    $isWarehouseView = ($activeType ?? 'PORT') === 'WAREHOUSE';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    {{ $isWarehouseView ? 'Bonded Port Warehouses' : 'Maritime Ports & Hubs' }}
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isWarehouseView
                        ? 'Gudang penyimpanan kontainer dan kawasan berikat di area pelabuhan laut.'
                        : 'Daftar pelabuhan laut internasional dan domestik beserta titik koordinat GPS.' }}
                </p>
            </div>
            @can('create', App\Models\Location::class)
                <a href="{{ route('locations.create', $isWarehouseView ? ['type' => 'WAREHOUSE'] : ['type' => 'PORT']) }}" class="inline-flex items-center px-4 py-2 bg-royal text-white text-xs font-semibold rounded-lg hover:bg-royal-700 transition shadow-sm uppercase tracking-wider">
                    {{ $isWarehouseView ? '+ New Warehouse' : '+ New Port' }}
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
                            <th class="px-5 py-3.5 text-left">{{ $isWarehouseView ? 'Warehouse Name' : 'Port Name' }}</th>
                            <th class="px-5 py-3.5 text-left">Code (UN/LOCODE)</th>
                            <th class="px-5 py-3.5 text-left">Facility Type</th>
                            <th class="px-5 py-3.5 text-left">Country</th>
                            <th class="px-5 py-3.5 text-left">Geographic Coordinates</th>
                            <th class="px-5 py-3.5 text-left">Origin / Destination Link</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($locations as $location)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-bold text-slate-900">{{ $location->name }}</td>
                                <td class="px-5 py-4 font-mono font-bold text-royal">{{ $location->code }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $location->type }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-600 font-medium">{{ $location->country }}</td>
                                <td class="px-5 py-4 font-mono text-[11px] text-slate-500">
                                    {{ number_format((float) $location->latitude, 4) }}, {{ number_format((float) $location->longitude, 4) }}
                                </td>
                                <td class="px-5 py-4 font-mono text-slate-600">
                                    {{ $location->origin_shipments_count }} orig / {{ $location->destination_shipments_count }} dest
                                </td>
                                <td class="px-5 py-4 text-right space-x-2 font-medium whitespace-nowrap">
                                    @can('update', $location)
                                        <a href="{{ route('locations.edit', $location) }}" class="text-royal hover:underline">
                                            Edit
                                        </a>
                                    @endcan
                                    @can('delete', $location)
                                        <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline" onsubmit="return confirm('Delete location {{ $location->name }}?');">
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
                                <td colspan="7" class="px-5 py-8 text-center text-slate-400">
                                    {{ $isWarehouseView ? 'No bonded port warehouses recorded yet.' : 'No maritime ports recorded yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($locations->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
