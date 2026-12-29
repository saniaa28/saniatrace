<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('shipments.show', $shipment) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                    &larr;
                </a>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight font-mono">
                    Edit <span class="select-none no-copy-resi">{{ $shipment->shipment_number }}</span>
                </h1>
            </div>
            <x-status-badge :status="$shipment->current_status" />
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-card">
            <form action="{{ route('shipments.update', $shipment) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Row 1: Customer & Carrier -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="customer_id" :value="__('Customer Consignee')" />
                        <select id="customer_id" name="customer_id" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" required>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ (string) old('customer_id', $shipment->customer_id) === (string) $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('customer_id')" />
                    </div>

                    <div>
                        <x-input-label for="carrier_id" :value="__('Freight Carrier')" />
                        <select id="carrier_id" name="carrier_id" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" required>
                            @foreach ($carriers as $carrier)
                                <option value="{{ $carrier->id }}" {{ (string) old('carrier_id', $shipment->carrier_id) === (string) $carrier->id ? 'selected' : '' }}>
                                    {{ $carrier->name }} ({{ $carrier->code }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('carrier_id')" />
                    </div>
                </div>

                <!-- Row 2: Origin & Destination -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="origin_location_id" :value="__('Origin Hub / Port')" />
                        <select id="origin_location_id" name="origin_location_id" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" required>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" {{ (string) old('origin_location_id', $shipment->origin_location_id) === (string) $location->id ? 'selected' : '' }}>
                                    {{ $location->name }} ({{ $location->code }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('origin_location_id')" />
                    </div>

                    <div>
                        <x-input-label for="destination_location_id" :value="__('Destination Hub / Port')" />
                        <select id="destination_location_id" name="destination_location_id" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" required>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" {{ (string) old('destination_location_id', $shipment->destination_location_id) === (string) $location->id ? 'selected' : '' }}>
                                    {{ $location->name }} ({{ $location->code }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('destination_location_id')" />
                    </div>
                </div>

                <!-- Row 3: Cargo Specifications -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <x-input-label for="cargo_type" :value="__('Cargo Type')" />
                        <x-text-input id="cargo_type" name="cargo_type" type="text" class="mt-1 block w-full text-xs" :value="old('cargo_type', $shipment->cargo_type)" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('cargo_type')" />
                    </div>

                    <div>
                        <x-input-label for="weight_kg" :value="__('Gross Weight (kg)')" />
                        <x-text-input id="weight_kg" name="weight_kg" type="number" step="0.01" min="0.01" class="mt-1 block w-full text-xs font-mono" :value="old('weight_kg', $shipment->weight_kg)" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('weight_kg')" />
                    </div>

                    <div>
                        <x-input-label for="volume_cbm" :value="__('Total Volume (CBM)')" />
                        <x-text-input id="volume_cbm" name="volume_cbm" type="number" step="0.01" min="0.01" class="mt-1 block w-full text-xs font-mono" :value="old('volume_cbm', $shipment->volume_cbm)" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('volume_cbm')" />
                    </div>
                </div>

                <!-- Row 4: Dates & ETA -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <x-input-label for="expected_departure" :value="__('Scheduled Departure')" />
                        <x-text-input id="expected_departure" name="expected_departure" type="datetime-local" class="mt-1 block w-full text-xs" :value="old('expected_departure', $shipment->expected_departure->format('Y-m-d\TH:i'))" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('expected_departure')" />
                    </div>

                    <div>
                        <x-input-label for="expected_arrival" :value="__('SLA Expected Arrival')" />
                        <x-text-input id="expected_arrival" name="expected_arrival" type="datetime-local" class="mt-1 block w-full text-xs" :value="old('expected_arrival', $shipment->expected_arrival->format('Y-m-d\TH:i'))" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('expected_arrival')" />
                    </div>

                    <div>
                        <x-input-label for="estimated_arrival" :value="__('Estimated Arrival (ETA)')" />
                        <x-text-input id="estimated_arrival" name="estimated_arrival" type="datetime-local" class="mt-1 block w-full text-xs" :value="old('estimated_arrival', $shipment->estimated_arrival->format('Y-m-d\TH:i'))" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('estimated_arrival')" />
                    </div>
                </div>

                <!-- Lifecycle Status & Admin Override -->
                <div class="p-5 bg-cloud-white border border-slate-200 rounded-xl space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="current_status" :value="__('Lifecycle Status')" />
                            @php
                                $selectableStatuses = array_unique(array_merge([$shipment->current_status], $allowedNextStatuses));
                            @endphp
                            <select id="current_status" name="current_status" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs font-mono">
                                @foreach ($selectableStatuses as $status)
                                    <option value="{{ $status }}" {{ old('current_status', $shipment->current_status) === $status ? 'selected' : '' }}>
                                        {{ $status }}{{ $status === $shipment->current_status ? ' (Current)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-1.5" :messages="$errors->get('current_status')" />
                        </div>

                        <div>
                            <x-input-label for="status_description" :value="__('Status Transition Note (Optional)')" />
                            <x-text-input id="status_description" name="status_description" type="text" class="mt-1 block w-full text-xs" :value="old('status_description')" placeholder="Reason or milestone observation..." />
                            <x-input-error class="mt-1.5" :messages="$errors->get('status_description')" />
                        </div>
                    </div>

                    @if ($shipment->current_status === 'DELIVERED')
                        @can('overrideTerminalStatus', $shipment)
                            <div class="flex items-start gap-3 pt-3 border-t border-slate-200">
                                <input type="checkbox" id="admin_override" name="admin_override" value="1" class="mt-0.5 rounded border-slate-300 text-coral-red shadow-xs focus:ring-coral-red" {{ old('admin_override') ? 'checked' : '' }}>
                                <label for="admin_override" class="text-xs text-red-900 leading-relaxed">
                                    <span class="font-bold">Admin Status Override:</span>
                                    Reopen or modify terminal <code>DELIVERED</code> status. This operational override will be logged in the immutable Audit Trail.
                                </label>
                            </div>
                        @else
                            <p class="text-xs text-slate-500">
                                This shipment has reached terminal status <strong>DELIVERED</strong>. Reopening requires Administrator permissions.
                            </p>
                        @endcan
                    @endif
                </div>

                @include('shipments._items_editor', ['existingItems' => $shipment->items->toArray()])

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-200">
                    <a href="{{ route('shipments.show', $shipment) }}" class="px-4 py-2.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-royal hover:bg-royal-700 text-white font-semibold text-xs rounded-lg uppercase tracking-wider transition shadow-sm">
                        Update Consignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
