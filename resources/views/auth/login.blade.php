<x-guest-layout>
    <div class="mb-6">
        <h2 class="font-heading font-extrabold text-2xl text-midnight">
            Sign In to SaniaTrace
        </h2>
        <p class="text-xs text-slate-500 mt-1">
            Access your shipments, operations board, or administration portal.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Subtle Demo Accounts One-Click Fill Panel -->
    <div class="mb-6 p-3 bg-slate-50 border border-slate-200 rounded-lg">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-600">
                Demo Accounts (1-Click Fill)
            </span>
            <span class="text-[10px] text-slate-400">Password: password</span>
        </div>
        <div class="grid grid-cols-3 gap-1.5 text-xs">
            <button type="button"
                    onclick="fillCredentials('admin@saniatrace.test', 'password')"
                    class="px-2 py-1.5 rounded bg-white border border-slate-200 hover:border-royal hover:text-royal text-slate-700 font-semibold transition text-center shadow-xs">
                Admin
            </button>
            <button type="button"
                    onclick="fillCredentials('operator@saniatrace.test', 'password')"
                    class="px-2 py-1.5 rounded bg-white border border-slate-200 hover:border-royal hover:text-royal text-slate-700 font-semibold transition text-center shadow-xs">
                Operator
            </button>
            <button type="button"
                    onclick="fillCredentials('customer@saniatrace.test', 'password')"
                    class="px-2 py-1.5 rounded bg-white border border-slate-200 hover:border-royal hover:text-royal text-slate-700 font-semibold transition text-center shadow-xs">
                Customer
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Work Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-xs text-royal hover:underline font-medium" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-royal shadow-sm focus:ring-royal" name="remember">
                <span class="ms-2 text-xs text-slate-600">{{ __('Keep me signed in') }}</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-royal border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-royal-700 focus:bg-royal-700 active:bg-royal-800 transition shadow-sm">
                {{ __('Sign In to Account') }}
            </button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-xs text-slate-500 pt-2">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-royal font-semibold hover:underline">
                    Register as Customer
                </a>
            </p>
        @endif
    </form>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</x-guest-layout>
