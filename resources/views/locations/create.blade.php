@php
    $backParams = ($defaultType ?? 'PORT') === 'WAREHOUSE' ? ['type' => 'WAREHOUSE'] : [];
    $isWarehouseCreate = ($defaultType ?? 'PORT') === 'WAREHOUSE';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('locations.index', $backParams) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                &larr;
            </a>
            <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                {{ $isWarehouseCreate ? 'Register Bonded Port Warehouse' : 'Register Maritime Port' }}
            </h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-card">
            <form action="{{ route('locations.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <div class="flex items-center justify-between">
                        <x-input-label for="name" :value="__('Hub / Port Name')" />
                        <button type="button"
                                id="lookup-coords-btn"
                                onclick="lookupLocationCoordinates()"
                                class="text-[11px] font-semibold text-royal hover:underline inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Lookup Coordinates
                        </button>
                    </div>
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-xs" :value="old('name')" required autofocus placeholder="e.g. Port of Rotterdam or Rotterdam" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                    <div id="lookup-feedback" class="text-[11px] mt-1 hidden"></div>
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
                                <option value="{{ $type }}" {{ old('type', $defaultType ?? 'PORT') === $type ? 'selected' : '' }}>{{ $type }}</option>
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
                    <a href="{{ route('locations.index', $backParams) }}" class="px-4 py-2.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-royal hover:bg-royal-700 text-white font-semibold text-xs rounded-lg uppercase tracking-wider transition shadow-sm">
                        Save Location
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        async function lookupLocationCoordinates() {
            const nameInput = document.getElementById('name');
            const feedback = document.getElementById('lookup-feedback');
            const btn = document.getElementById('lookup-coords-btn');

            let query = nameInput.value.replace(/^port\s+of\s+/i, '').trim();
            if (!query) {
                alert('Please enter a location or port name first to search coordinates.');
                nameInput.focus();
                return;
            }

            btn.disabled = true;
            btn.classList.add('opacity-50');
            feedback.className = 'text-[11px] mt-1 text-slate-500 font-medium block';
            feedback.innerText = 'Searching coordinates via Open-Meteo API...';

            try {
                const response = await fetch(`/internal/geocode?q=${encodeURIComponent(query)}`, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) throw new Error('Network error');

                const data = await response.json();
                if (data.results && data.results.length > 0) {
                    const match = data.results[0];
                    document.getElementById('latitude').value = match.latitude.toFixed(7);
                    document.getElementById('longitude').value = match.longitude.toFixed(7);
                    if (!document.getElementById('country').value && match.country) {
                        document.getElementById('country').value = match.country;
                    }

                    feedback.className = 'text-[11px] mt-1 text-sage-green font-semibold block';
                    feedback.innerText = `✓ Found coordinates for ${match.display} (${match.latitude.toFixed(4)}, ${match.longitude.toFixed(4)})`;
                } else {
                    feedback.className = 'text-[11px] mt-1 text-amber-600 font-medium block';
                    feedback.innerText = `No coordinates found for "${query}". Try searching with standard city name.`;
                }
            } catch (err) {
                feedback.className = 'text-[11px] mt-1 text-coral-red font-medium block';
                feedback.innerText = 'Geocoding service unavailable. You can enter coordinates manually.';
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-50');
            }
        }
    </script>
</x-app-layout>
