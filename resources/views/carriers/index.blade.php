<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    Freight Carriers
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Maritime container shipping lines operating along active sea corridors.</p>
            </div>
            @can('create', App\Models\Carrier::class)
                <a href="{{ route('carriers.create') }}" class="inline-flex items-center px-4 py-2 bg-royal text-white text-xs font-semibold rounded-lg hover:bg-royal-700 transition shadow-sm uppercase tracking-wider">
                    + New Carrier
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
                            <th class="px-5 py-3.5 text-left">Carrier Name</th>
                            <th class="px-5 py-3.5 text-left">Code (SCAC)</th>
                            <th class="px-5 py-3.5 text-left">Operations Email</th>
                            <th class="px-5 py-3.5 text-left">Booking Status</th>
                            <th class="px-5 py-3.5 text-left">Active Shipments</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($carriers as $carrier)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 font-bold text-slate-900">{{ $carrier->name }}</td>
                                <td class="px-5 py-4 font-mono font-bold text-royal">{{ $carrier->code }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $carrier->contact_email }}</td>
                                <td class="px-5 py-4">
                                    @if ($carrier->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-sage-green border border-emerald-200 uppercase font-mono">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200 uppercase font-mono">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-mono text-slate-700">{{ $carrier->shipments_count }}</td>
                                <td class="px-5 py-4 text-right space-x-2 font-medium whitespace-nowrap">
                                    @can('update', $carrier)
                                        <a href="{{ route('carriers.edit', $carrier) }}" class="text-royal hover:underline">
                                            Edit
                                        </a>
                                    @endcan
                                    @can('delete', $carrier)
                                        <form action="{{ route('carriers.destroy', $carrier) }}" method="POST" class="inline" onsubmit="return confirm('Delete carrier {{ $carrier->name }}?');">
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
                                <td colspan="6" class="px-5 py-8 text-center text-slate-400">
                                    No carriers registered.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($carriers->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $carriers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
