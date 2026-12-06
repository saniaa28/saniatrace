<x-guest-layout>
    <div class="mb-6">
        <h2 class="font-heading font-extrabold text-2xl text-white">
            Create Customer Account
        </h2>
        <p class="text-xs text-slate-300 mt-1">
            Register to manage and track your international cargo consignments.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-200 mb-1.5">{{ __('Full Name or Company Name') }}</label>
            <div class="st-login-input-shell">
                <input id="name" class="st-login-input px-3.5" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="PT Nusantara Export Co." />
                <span class="st-input-sweep-line"></span>
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-200 mb-1.5">{{ __('Work Email Address') }}</label>
            <div class="st-login-input-shell">
                <input id="email" class="st-login-input px-3.5" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="logistics@company.com" />
                <span class="st-input-sweep-line"></span>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-200 mb-1.5">{{ __('Password') }}</label>
            <div class="st-login-input-shell">
                <input id="password" class="st-login-input px-3.5" type="password" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters" />
                <span class="st-input-sweep-line"></span>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-200 mb-1.5">{{ __('Confirm Password') }}</label>
            <div class="st-login-input-shell">
                <input id="password_confirmation" class="st-login-input px-3.5" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Re-type password" />
                <span class="st-input-sweep-line"></span>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="st-signin-btn w-full inline-flex items-center justify-center px-4 py-3 rounded-xl font-semibold text-xs text-white uppercase tracking-wider">
                {{ __('Create Account') }}
            </button>
        </div>

        <p class="text-center text-xs text-slate-300 pt-2">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#60A5FA] font-semibold hover:underline">
                Sign In
            </a>
        </p>
    </form>
</x-guest-layout>
