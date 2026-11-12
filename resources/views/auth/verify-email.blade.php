<x-guest-layout>
    <div class="mb-6">
        <h2 class="font-heading font-extrabold text-2xl text-midnight">
            Verify Email Address
        </h2>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-xs text-sage-green bg-emerald-50 p-3 rounded-lg border border-emerald-200">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-royal rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-royal-700 transition shadow-sm">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="w-full text-center text-xs text-slate-500 hover:text-midnight underline font-medium">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
