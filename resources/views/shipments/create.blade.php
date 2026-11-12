<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('shipments.index') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                &larr;
            </a>
            <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                Register New Shipment
            </h1>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-card">
            <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Row 1: Customer & Carrier -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="customer_id" :value="__('Customer Consignee')" />
                        <select id="customer_id" name="customer_id" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" required>
                            <option value="">Select Verified Customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('customer_id')" />
                    </div>

                    <div>
                        <x-input-label for="carrier_id" :value="__('Freight Carrier')" />
                        <select id="carrier_id" name="carrier_id" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" required>
                            <option value="">Select Freight Carrier</option>
                            @foreach ($carriers as $carrier)
                                <option value="{{ $carrier->id }}" {{ (string) old('carrier_id') === (string) $carrier->id ? 'selected' : '' }}>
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
                            <option value="">Select Origin Hub</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" {{ (string) old('origin_location_id') === (string) $location->id ? 'selected' : '' }}>
                                    {{ $location->name }} ({{ $location->code }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('origin_location_id')" />
                    </div>

                    <div>
                        <x-input-label for="destination_location_id" :value="__('Destination Hub / Port')" />
                        <select id="destination_location_id" name="destination_location_id" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs" required>
                            <option value="">Select Destination Hub</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" {{ (string) old('destination_location_id') === (string) $location->id ? 'selected' : '' }}>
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
                        <x-text-input id="cargo_type" name="cargo_type" type="text" class="mt-1 block w-full text-xs" :value="old('cargo_type')" required placeholder="e.g. Industrial Electronics" />
                        <x-input-error class="mt-1.5" :messages="$errors->get('cargo_type')" />
                    </div>

                    <div>
                        <x-input-label for="weight_kg" :value="__('Gross Weight (kg)')" />
                        <x-text-input id="weight_kg" name="weight_kg" type="number" step="0.01" min="0.01" class="mt-1 block w-full text-xs font-mono" :value="old('weight_kg')" required placeholder="14500.00" />
                        <x-input-error class="mt-1.5" :messages="$errors->get('weight_kg')" />
                    </div>

                    <div>
                        <x-input-label for="volume_cbm" :value="__('Total Volume (CBM)')" />
                        <x-text-input id="volume_cbm" name="volume_cbm" type="number" step="0.01" min="0.01" class="mt-1 block w-full text-xs font-mono" :value="old('volume_cbm')" required placeholder="42.50" />
                        <x-input-error class="mt-1.5" :messages="$errors->get('volume_cbm')" />
                    </div>
                </div>

                <!-- Row 4: Dates & ETA -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <x-input-label for="expected_departure" :value="__('Scheduled Departure')" />
                        <x-text-input id="expected_departure" name="expected_departure" type="datetime-local" class="mt-1 block w-full text-xs" :value="old('expected_departure', now()->addDay()->format('Y-m-d\TH:i'))" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('expected_departure')" />
                    </div>

                    <div>
                        <x-input-label for="expected_arrival" :value="__('SLA Expected Arrival')" />
                        <x-text-input id="expected_arrival" name="expected_arrival" type="datetime-local" class="mt-1 block w-full text-xs" :value="old('expected_arrival', now()->addDays(20)->format('Y-m-d\TH:i'))" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('expected_arrival')" />
                    </div>

                    <div>
                        <x-input-label for="estimated_arrival" :value="__('Estimated Arrival (ETA)')" />
                        <x-text-input id="estimated_arrival" name="estimated_arrival" type="datetime-local" class="mt-1 block w-full text-xs" :value="old('estimated_arrival', now()->addDays(20)->format('Y-m-d\TH:i'))" required />
                        <x-input-error class="mt-1.5" :messages="$errors->get('estimated_arrival')" />
                    </div>
                </div>

                @include('shipments._items_editor')

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-200">
                    <a href="{{ route('shipments.index') }}" class="px-4 py-2.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-royal hover:bg-royal-700 text-white font-semibold text-xs rounded-lg uppercase tracking-wider transition shadow-sm">
                        Create Consignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
