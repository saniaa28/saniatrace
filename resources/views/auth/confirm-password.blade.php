<x-guest-layout>
    <div class="mb-6">
        <h2 class="font-heading font-extrabold text-2xl text-midnight">
            Confirm Secure Access
        </h2>
        <p class="text-xs text-slate-500 mt-1">
            This is a secure area of SaniaTrace. Please confirm your password before continuing.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-royal border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-royal-700 transition shadow-sm">
                {{ __('Confirm') }}
            </button>
        </div>
    </form>
</x-guest-layout>
