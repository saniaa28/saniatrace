<x-guest-layout>
    <div class="mb-6">
        <h2 class="font-heading font-extrabold text-2xl text-midnight">
            Reset Password
        </h2>
        <p class="text-xs text-slate-500 mt-1">
            Forgot your password? Enter your email address and we will email you a password reset link.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Account Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="name@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-royal border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-royal-700 focus:bg-royal-700 active:bg-royal-800 transition shadow-sm">
                {{ __('Email Password Reset Link') }}
            </button>
        </div>

        <p class="text-center text-xs text-slate-500 pt-2">
            Remember your credentials?
            <a href="{{ route('login') }}" class="text-royal font-semibold hover:underline">
                Back to Sign In
            </a>
        </p>
    </form>
</x-guest-layout>
