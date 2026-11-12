<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('locations.index') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                &larr;
            </a>
            <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                Register Logistics Hub / Port
            </h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-card">
            <form action="{{ route('locations.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" :value="__('Hub / Port Name')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-xs" :value="old('name')" required autofocus placeholder="e.g. Port of Rotterdam" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="code" :value="__('UN/LOCODE or Port Code')" />
                        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full uppercase text-xs font-mono" :value="old('code')" required placeholder="e.g. NLRTM" />
                        <x-input-error class="mt-1.5" :messages="$errors->get('code')" />
                    </div>

                    <div>
                        <x-input-label for="type" :value="__('Facility Type')" />
                        <select id="type" name="type" class="mt-1 block w-full border-slate-300 focus:border-royal focus:ring-royal rounded-lg shadow-xs text-xs font-mono" required>
                            <option value="">Select Type</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('type')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="country" :value="__('Country')" />
                    <x-text-input id="country" name="country" type="text" class="mt-1 block w-full text-xs" :value="old('country')" required placeholder="e.g. Netherlands" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('country')" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="latitude" :value="__('Latitude (-90 to +90)')" />
                        <x-text-input id="latitude" name="latitude" type="number" step="0.0000001" class="mt-1 block w-full text-xs font-mono" :value="old('latitude')" required placeholder="51.9244000" />
                        <x-input-error class="mt-1.5" :messages="$errors->get('latitude')" />
                    </div>

                    <div>
                        <x-input-label for="longitude" :value="__('Longitude (-180 to +180)')" />
                        <x-text-input id="longitude" name="longitude" type="number" step="0.0000001" class="mt-1 block w-full text-xs font-mono" :value="old('longitude')" required placeholder="4.4777000" />
                        <x-input-error class="mt-1.5" :messages="$errors->get('longitude')" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-200">
                    <a href="{{ route('locations.index') }}" class="px-4 py-2.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-royal hover:bg-royal-700 text-white font-semibold text-xs rounded-lg uppercase tracking-wider transition shadow-sm">
                        Save Location
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
