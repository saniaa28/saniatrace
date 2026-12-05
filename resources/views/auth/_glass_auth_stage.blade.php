@php
    $mode = ($initialMode ?? 'login') === 'register' ? 'register' : 'login';
@endphp

<div x-data="glassAuthSwitcher(@js($mode))" class="w-full">
    <div
        id="glass-v3-rotator"
        class="glass-v3-rotator"
        :class="{ 'is-flipped': mode === 'register' }"
        @if ($mode === 'register') data-initial-flipped="true" @endif
    >
        {{-- FRONT FACE: SIGN IN --}}
        <div
            class="glass-v3-face glass-v3-face-front p-8 sm:p-9 rounded-3xl"
            :class="mode === 'login' ? 'pointer-events-auto' : 'pointer-events-none'"
            :aria-hidden="mode !== 'login'"
        >
            <div class="mb-6 text-center">
                <h2 class="font-heading font-extrabold text-2xl text-white tracking-tight">
                    Sign In to SaniaTrace
                </h2>
                <p class="text-xs text-slate-300/80 mt-1.5 leading-relaxed">
                    Access your shipments, operations board, or administration portal.
                </p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Work Email Address')" />
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                        </span>
                        <x-text-input
                            id="email"
                            class="block w-full pl-10 pr-3.5 py-2.5 text-sm"
                            type="email"
                            name="email"
                            :value="$mode === 'login' ? old('email') : ''"
                            required
                            autocomplete="username"
                            placeholder="name@company.com"
                            x-bindx-bind:tabindex="mode === 'login' ? '0' : '-1'"
                        />
                    </div>
                    @if ($mode === 'login')
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <x-input-label for="password" :value="__('Password')" />
                        @if (Route::has('password.request'))
                            <a
                                class="text-xs text-sky-400 hover:text-sky-300 hover:underline font-medium transition"
                                href="{{ route('password.request') }}"
                                x-bind:tabindex="mode === 'login' ? '0' : '-1'"
                            >
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            id="password"
                            :type="showLoginPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            x-bind:tabindex="mode === 'login' ? '0' : '-1'"
                            class="block w-full pl-10 pr-10 py-2.5 text-sm rounded-xl shadow-sm"
                        />
                        <button
                            type="button"
                            @click="showLoginPassword = !showLoginPassword"
                            x-bind:tabindex="mode === 'login' ? '0' : '-1'"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-sky-300 transition"
                            :aria-label="showLoginPassword ? 'Hide password' : 'Show password'"
                        >
                            <svg x-show="!showLoginPassword" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg x-show="showLoginPassword" style="display: none;" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                    @if ($mode === 'login')
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    @endif
                </div>

                <div class="block pt-0.5">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input
                            id="remember_me"
                            type="checkbox"
                            class="rounded border-slate-500/40 bg-white/10 text-sky-500 shadow-sm focus:ring-sky-400"
                            name="remember"
                            x-bind:tabindex="mode === 'login' ? '0' : '-1'"
                        >
                        <span class="ms-2 text-xs text-slate-300">{{ __('Keep me signed in') }}</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        x-bind:tabindex="mode === 'login' ? '0' : '-1'"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-[0_10px_28px_rgba(14,165,233,0.42)] hover:shadow-[0_12px_34px_rgba(56,189,248,0.58)] active:scale-[0.99] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-sky-400/60"
                    >
                        <span>{{ __('Sign In to Account') }}</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </div>

                @if (Route::has('register'))
                    <p class="text-center text-xs text-slate-300/80 pt-2">
                        Don't have an account?
                        <a
                            href="{{ route('register') }}"
                            @click.prevent="switchMode('register')"
                            x-bind:tabindex="mode === 'login' ? '0' : '-1'"
                            class="text-sky-400 font-semibold hover:text-sky-300 hover:underline transition"
                        >
                            Register as Customer
                        </a>
                    </p>
                @endif
            </form>
        </div>

        {{-- BACK FACE: CREATE ACCOUNT --}}
        @if (Route::has('register'))
            <div
                class="glass-v3-face glass-v3-face-back p-8 sm:p-9 rounded-3xl"
                :class="mode === 'register' ? 'pointer-events-auto' : 'pointer-events-none'"
                :aria-hidden="mode !== 'register'"
            >
                <div class="mb-5 text-center">
                    <h2 class="font-heading font-extrabold text-2xl text-white tracking-tight">
                        Create Customer Account
                    </h2>
                    <p class="text-xs text-slate-300/80 mt-1.5 leading-relaxed">
                        Register to manage and track your international cargo consignments.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                    @csrf

                    <div>
                        <x-input-label for="reg_name" :value="__('Full Name or Company Name')" />
                        <div class="relative mt-1">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            <x-text-input
                                id="reg_name"
                                class="block w-full pl-10 pr-3.5 py-2.5 text-sm"
                                type="text"
                                name="name"
                                :value="$mode === 'register' ? old('name') : ''"
                                required
                                autocomplete="name"
                                placeholder="PT Nusantara Export Co."
                                x-bind:tabindex="mode === 'register' ? '0' : '-1'"
                            />
                        </div>
                        @if ($mode === 'register')
                            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                        @endif
                    </div>

                    <div>
                        <x-input-label for="reg_email" :value="__('Work Email Address')" />
                        <div class="relative mt-1">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                            </span>
                            <x-text-input
                                id="reg_email"
                                class="block w-full pl-10 pr-3.5 py-2.5 text-sm"
                                type="email"
                                name="email"
                                :value="$mode === 'register' ? old('email') : ''"
                                required
                                autocomplete="username"
                                placeholder="logistics@company.com"
                                x-bind:tabindex="mode === 'register' ? '0' : '-1'"
                            />
                        </div>
                        @if ($mode === 'register')
                            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <x-input-label for="reg_password" :value="__('Password')" />
                            <div class="relative mt-1">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                </span>
                                <input
                                    id="reg_password"
                                    :type="showRegPassword ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Min. 8 chars"
                                    x-bind:tabindex="mode === 'register' ? '0' : '-1'"
                                    class="block w-full pl-9 pr-8 py-2.5 text-sm rounded-xl shadow-sm"
                                />
                                <button
                                    type="button"
                                    @click="showRegPassword = !showRegPassword"
                                    x-bind:tabindex="mode === 'register' ? '0' : '-1'"
                                    class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-sky-300 transition"
                                    :aria-label="showRegPassword ? 'Hide password' : 'Show password'"
                                >
                                    <svg x-show="!showRegPassword" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg x-show="showRegPassword" style="display: none;" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                        <line x1="1" y1="1" x2="23" y2="23"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="reg_password_confirmation" :value="__('Confirm Password')" />
                            <div class="relative mt-1">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                        <path d="m9 12 2 2 4-4"/>
                                    </svg>
                                </span>
                                <input
                                    id="reg_password_confirmation"
                                    :type="showRegPassword ? 'text' : 'password'"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Re-type"
                                    x-bind:tabindex="mode === 'register' ? '0' : '-1'"
                                    class="block w-full pl-9 pr-3 py-2.5 text-sm rounded-xl shadow-sm"
                                />
                            </div>
                        </div>
                    </div>

                    @if ($mode === 'register')
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    @endif

                    <div class="pt-2">
                        <button
                            type="submit"
                            x-bind:tabindex="mode === 'register' ? '0' : '-1'"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-[0_10px_28px_rgba(14,165,233,0.42)] hover:shadow-[0_12px_34px_rgba(56,189,248,0.58)] active:scale-[0.99] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-sky-400/60"
                        >
                            <span>{{ __('Create Account') }}</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m12 5 7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    <p class="text-center text-xs text-slate-300/80 pt-2">
                        Already have an account?
                        <a
                            href="{{ route('login') }}"
                            @click.prevent="switchMode('login')"
                            x-bind:tabindex="mode === 'register' ? '0' : '-1'"
                            class="text-sky-400 font-semibold hover:text-sky-300 hover:underline transition"
                        >
                            Sign In
                        </a>
                    </p>
                </form>
            </div>
        @endif
    </div>
</div>

@once
<script>
    window.glassAuthSwitcher = function (initialMode) {
        return {
            mode: initialMode,
            isFlipping: false,
            showLoginPassword: false,
            showRegPassword: false,
            init() {
                const rotator = document.getElementById('glass-v3-rotator');
                if (rotator && initialMode === 'register') {
                    rotator.classList.add('is-flipped');
                }
                setTimeout(() => {
                    const stage = document.getElementById('glass-v3-stage');
                    stage?.classList.remove('entrance-ready');
                }, 950);
            },
            switchMode(target) {
                if (this.mode === target || this.isFlipping) {
                    return;
                }
                const stage = document.getElementById('glass-v3-stage');
                this.isFlipping = true;

                if (stage) {
                    stage.classList.remove('entrance-ready', 'is-flipping');
                    void stage.offsetWidth;
                    stage.classList.add('is-flipping');
                }

                this.mode = target;

                const nextUrl = target === 'register'
                    ? @json(Route::has('register') ? route('register') : route('login'))
                    : @json(route('login'));
                if (window.history && window.history.replaceState) {
                    window.history.replaceState({}, '', nextUrl);
                }

                setTimeout(() => {
                    stage?.classList.remove('is-flipping');
                    this.isFlipping = false;
                }, 880);
            }
        };
    };
</script>
@endonce
