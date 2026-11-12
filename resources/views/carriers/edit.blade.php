<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('carriers.index') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                &larr;
            </a>
            <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                Edit Carrier: {{ $carrier->name }}
            </h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-slate-200 shadow-card">
            <form action="{{ route('carriers.update', $carrier) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" :value="__('Carrier Legal Name')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-xs" :value="old('name', $carrier->name)" required autofocus />
                    <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="code" :value="__('SCAC / Carrier Code')" />
                    <x-text-input id="code" name="code" type="text" class="mt-1 block w-full uppercase text-xs font-mono" :value="old('code', $carrier->code)" required />
                    <x-input-error class="mt-1.5" :messages="$errors->get('code')" />
                </div>

                <div>
                    <x-input-label for="contact_email" :value="__('Operations Contact Email')" />
                    <x-text-input id="contact_email" name="contact_email" type="email" class="mt-1 block w-full text-xs" :value="old('contact_email', $carrier->contact_email)" required />
                    <x-input-error class="mt-1.5" :messages="$errors->get('contact_email')" />
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded border-slate-300 text-royal shadow-xs focus:ring-royal" {{ old('is_active', $carrier->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="text-xs font-medium text-slate-700">Enable carrier for active cargo bookings</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-200">
                    <a href="{{ route('carriers.index') }}" class="px-4 py-2.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-royal hover:bg-royal-700 text-white font-semibold text-xs rounded-lg uppercase tracking-wider transition shadow-sm">
                        Update Carrier
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
