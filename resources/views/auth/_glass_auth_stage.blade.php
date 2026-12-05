@php
    $mode = ($initialMode ?? 'login') === 'register' ? 'register' : 'login';
@endphp

<div
    x-data="saniaTwoLayerAuth(@js($mode))"
    id="sania-tilt-wrapper"
    @mousemove="handleTilt($event)"
    @mouseleave="resetTilt()"
    class="sania-tilt-wrapper w-full"
>
    {{-- 2-LAYER CHAMFERED CONTAINER: LAYER 1 (MAIN FORM CARD) + LAYER 2 (GLASS TRANSITION SHIELD) --}}
    <div id="sania-stage-layers" class="sania-stage-layers phase-intro-closed relative w-full">

        {{-- LAYER 1: CARD BESAR (MAIN CHAMFERED GLASS FORM CARD) --}}
        <div
            id="sania-main-card"
            class="sania-main-card sania-glass-chamfer-face p-8 sm:p-9"
            :class="(isTransitioning || isSubmitting) ? 'pointer-events-none' : 'pointer-events-auto'"
        >
            <div id="sania-form-content" class="sania-form-content">
                {{-- SIGN IN FORM --}}
                <div x-show="mode === 'login'" @if ($mode !== 'login') style="display: none;" @endif>
                    <div class="mb-6 text-center">
                        <h2 class="font-heading font-extrabold text-[26px] leading-tight text-white tracking-tight">
                            Sign In to SaniaTrace
                        </h2>
                        <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                            Access your shipments, operations board, or administration portal.
                        </p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form
                        method="POST"
                        action="{{ route('login') }}"
                        @submit.prevent="submitWithShield($event, 'login')"
                        class="space-y-4"
                    >
                        @csrf

                        <div class="sania-field-group">
                            <x-input-label for="email" :value="__('Work Email Address')" class="sania-field-label" />
                            <div class="sania-input-shell mt-1.5">
                                <div class="sania-input-inner relative flex items-center">
                                    <span class="sania-input-icon pointer-events-none absolute left-3.5 text-[#94A3B8]">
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
                                        @focus="moveOrb(-24)"
                                        @blur="resetOrb()"
                                        @input="pulseTyping($event)"
                                        x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                    />
                                </div>
                            </div>
                            @if ($mode === 'login')
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            @endif
                        </div>

                        <div class="sania-field-group">
                            <div class="flex items-center justify-between">
                                <x-input-label for="password" :value="__('Password')" class="sania-field-label" />
                                @if (Route::has('password.request'))
                                    <a
                                        class="text-xs text-[#3B82F6] hover:text-blue-400 hover:underline font-medium transition"
                                        href="{{ route('password.request') }}"
                                        x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                    >
                                        Forgot password?
                                    </a>
                                @endif
                            </div>

                            <div class="sania-input-shell mt-1.5">
                                <div class="sania-input-inner relative flex items-center">
                                    <span class="sania-input-icon pointer-events-none absolute left-3.5 text-[#94A3B8]">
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
                                        @focus="moveOrb(20)"
                                        @blur="resetOrb()"
                                        @input="pulseTyping($event)"
                                        x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                        class="block w-full pl-10 pr-10 py-2.5 text-sm"
                                    />
                                    <button
                                        type="button"
                                        @click="showLoginPassword = !showLoginPassword"
                                        x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                        class="absolute right-0 inset-y-0 flex items-center pr-3 text-[#94A3B8] hover:text-[#3B82F6] transition"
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
                                    class="rounded border-[#3B82F6]/40 text-[#2563EB] shadow-sm focus:ring-[#3B82F6]"
                                    name="remember"
                                    x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                >
                                <span class="ms-2 text-xs text-[#CBD5E1]">{{ __('Keep me signed in') }}</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button
                                type="submit"
                                x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#2563EB] to-[#3B82F6] hover:from-[#1D4ED8] hover:to-[#2563EB] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-[0_10px_26px_rgba(37,99,235,0.42)] hover:shadow-[0_12px_32px_rgba(59,130,246,0.58)] active:scale-[0.99] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3B82F6]/60"
                            >
                                <span>{{ __('Sign In to Account') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        @if (Route::has('register'))
                            <p class="text-center text-xs text-[#94A3B8] pt-2">
                                Don't have an account?
                                <a
                                    href="{{ route('register') }}"
                                    @click.prevent="switchMode('register')"
                                    x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                    class="text-[#3B82F6] font-semibold hover:text-blue-400 hover:underline transition"
                                >
                                    Register as Customer
                                </a>
                            </p>
                        @endif
                    </form>
                </div>

                {{-- REGISTER FORM --}}
                @if (Route::has('register'))
                    <div x-show="mode === 'register'" @if ($mode !== 'register') style="display: none;" @endif>
                        <div class="mb-5 text-center">
                            <h2 class="font-heading font-extrabold text-[26px] leading-tight text-white tracking-tight">
                                Create Customer Account
                            </h2>
                            <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                                Register to manage and track your international cargo consignments.
                            </p>
                        </div>

                        <form
                            method="POST"
                            action="{{ route('register') }}"
                            @submit.prevent="submitWithShield($event, 'register')"
                            class="space-y-3.5"
                        >
                            @csrf

                            <div class="sania-field-group">
                                <x-input-label for="reg_name" :value="__('Full Name or Company Name')" class="sania-field-label" />
                                <div class="sania-input-shell mt-1">
                                    <div class="sania-input-inner relative flex items-center">
                                        <span class="sania-input-icon pointer-events-none absolute left-3.5 text-[#94A3B8]">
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
                                            @focus="moveOrb(-28)"
                                            @blur="resetOrb()"
                                            @input="pulseTyping($event)"
                                            x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                        />
                                    </div>
                                </div>
                                @if ($mode === 'register')
                                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                                @endif
                            </div>

                            <div class="sania-field-group">
                                <x-input-label for="reg_email" :value="__('Work Email Address')" class="sania-field-label" />
                                <div class="sania-input-shell mt-1">
                                    <div class="sania-input-inner relative flex items-center">
                                        <span class="sania-input-icon pointer-events-none absolute left-3.5 text-[#94A3B8]">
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
                                            @focus="moveOrb(-4)"
                                            @blur="resetOrb()"
                                            @input="pulseTyping($event)"
                                            x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                        />
                                    </div>
                                </div>
                                @if ($mode === 'register')
                                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="sania-field-group">
                                    <x-input-label for="reg_password" :value="__('Password')" class="sania-field-label" />
                                    <div class="sania-input-shell mt-1">
                                        <div class="sania-input-inner relative flex items-center">
                                            <span class="sania-input-icon pointer-events-none absolute left-3 text-[#94A3B8]">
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
                                                @focus="moveOrb(24)"
                                                @blur="resetOrb()"
                                                @input="pulseTyping($event)"
                                                x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                                class="block w-full pl-9 pr-8 py-2.5 text-sm"
                                            />
                                            <button
                                                type="button"
                                                @click="showRegPassword = !showRegPassword"
                                                x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                                class="absolute right-0 inset-y-0 flex items-center pr-2.5 text-[#94A3B8] hover:text-[#3B82F6] transition"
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
                                </div>

                                <div class="sania-field-group">
                                    <x-input-label for="reg_password_confirmation" :value="__('Confirm Password')" class="sania-field-label" />
                                    <div class="sania-input-shell mt-1">
                                        <div class="sania-input-inner relative flex items-center">
                                            <span class="sania-input-icon pointer-events-none absolute left-3 text-[#94A3B8]">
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
                                                @focus="moveOrb(24)"
                                                @blur="resetOrb()"
                                                @input="pulseTyping($event)"
                                                x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                                class="block w-full pl-9 pr-3 py-2.5 text-sm"
                                            />
                                        </div>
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
                                    x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                    class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#2563EB] to-[#3B82F6] hover:from-[#1D4ED8] hover:to-[#2563EB] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-[0_10px_26px_rgba(37,99,235,0.42)] hover:shadow-[0_12px_32px_rgba(59,130,246,0.58)] active:scale-[0.99] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3B82F6]/60"
                                >
                                    <span>{{ __('Create Account') }}</span>
                                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14"/>
                                        <path d="m12 5 7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>

                            <p class="text-center text-xs text-[#94A3B8] pt-2">
                                Already have an account?
                                <a
                                    href="{{ route('login') }}"
                                    @click.prevent="switchMode('login')"
                                    x-bind:tabindex="(isTransitioning || isSubmitting) ? '-1' : '0'"
                                    class="text-[#3B82F6] font-semibold hover:text-blue-400 hover:underline transition"
                                >
                                    Sign In
                                </a>
                            </p>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        {{-- LAYER 2: CARD KECIL (COMPACT GLASS TRANSITION SHIELD OVERLAYING CENTER OF CARD BESAR) --}}
        <div id="sania-shield-wrap" class="sania-shield-wrap" aria-hidden="true">
            <div id="sania-shield-card" class="sania-shield-card relative flex flex-col items-center justify-center p-6 text-center">
                <div class="sania-seal-pulse mb-4">
                    <x-application-logo variant="full" theme="light" class="h-12 w-auto mx-auto" />
                </div>

                <div class="w-32 h-1 rounded-full bg-slate-800/80 overflow-hidden mb-3">
                    <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-[#2563EB] via-[#3B82F6] to-[#10B981] animate-pulse"></div>
                </div>

                <p class="text-[11px] font-semibold tracking-wider uppercase text-[#CBD5E1]" x-text="shieldMessage"></p>
            </div>
        </div>
    </div>
</div>

@once
<script>
    window.saniaTwoLayerAuth = function (initialMode) {
        return {
            mode: initialMode,
            isTransitioning: true,
            isSubmitting: false,
            showLoginPassword: false,
            showRegPassword: false,
            shieldMessage: 'Initializing Portal...',
            typingTimers: new WeakMap(),

            init() {
                const layers = document.getElementById('sania-stage-layers');
                if (!layers) {
                    this.isTransitioning = false;
                    return;
                }

                // Step 2 Intro Reveal: Card Kecil (Shield) opens & fades outward while Card Besar reveals beneath
                setTimeout(() => {
                    layers.classList.remove('phase-intro-closed');
                    layers.classList.add('phase-opening');
                }, 260);

                setTimeout(() => {
                    layers.classList.remove('phase-opening');
                    this.isTransitioning = false;
                }, 800);
            },

            handleTilt(event) {
                if (this.isTransitioning || this.isSubmitting || window.matchMedia('(pointer: coarse)').matches) {
                    return;
                }
                const wrapper = document.getElementById('sania-tilt-wrapper');
                const orb = document.getElementById('sania-focus-orb');
                if (!wrapper) return;

                wrapper.classList.remove('is-resetting');
                const rect = wrapper.getBoundingClientRect();
                const normX = ((event.clientX - rect.left) / rect.width) * 2 - 1;
                const normY = ((event.clientY - rect.top) / rect.height) * 2 - 1;

                wrapper.style.setProperty('--tilt-x', `${(-normY * 4.5).toFixed(2)}deg`);
                wrapper.style.setProperty('--tilt-y', `${(normX * 5.5).toFixed(2)}deg`);
                if (orb) {
                    orb.style.setProperty('--orb-x', `${(normX * 14).toFixed(1)}px`);
                }
            },

            resetTilt() {
                const wrapper = document.getElementById('sania-tilt-wrapper');
                const orb = document.getElementById('sania-focus-orb');
                if (!wrapper) return;
                wrapper.classList.add('is-resetting');
                wrapper.style.setProperty('--tilt-x', '0deg');
                wrapper.style.setProperty('--tilt-y', '0deg');
                if (orb) {
                    orb.style.setProperty('--orb-x', '0px');
                }
            },

            moveOrb(offsetY) {
                const orb = document.getElementById('sania-focus-orb');
                if (!orb) return;
                orb.style.setProperty('--orb-y', `${offsetY}px`);
                orb.style.setProperty('--orb-scale', '1.12');
            },

            resetOrb() {
                const orb = document.getElementById('sania-focus-orb');
                if (!orb) return;
                orb.style.setProperty('--orb-y', '0px');
                orb.style.setProperty('--orb-scale', '1');
            },

            pulseTyping(event) {
                const shell = event.target.closest('.sania-input-shell');
                if (!shell) return;
                shell.classList.add('is-typing');
                const prevTimer = this.typingTimers.get(shell);
                if (prevTimer) clearTimeout(prevTimer);
                this.typingTimers.set(shell, setTimeout(() => {
                    shell.classList.remove('is-typing');
                }, 480));
            },

            switchMode(target) {
                if (this.mode === target || this.isTransitioning || this.isSubmitting) {
                    return;
                }
                const layers = document.getElementById('sania-stage-layers');
                if (!layers) {
                    this.mode = target;
                    return;
                }

                this.isTransitioning = true;
                this.resetTilt();
                this.resetOrb();
                this.shieldMessage = target === 'register'
                    ? 'Switching to Registration...'
                    : 'Switching to Sign In...';

                // Prepare Card Kecil Shield at scale(0.8) / opacity 0 before Step 1
                layers.classList.remove('phase-intro-closed', 'phase-opening', 'phase-closing');
                layers.classList.add('phase-shield-prep');
                void layers.offsetWidth;

                // Step 1 (Menutup / Morphing): Form memudar + Card Kecil Shield membesar (0.8 -> 1.05) menutupi tengah
                layers.classList.remove('phase-shield-prep');
                layers.classList.add('phase-closing');

                // Midpoint (~350ms): Swap form state & update browser URL silently
                setTimeout(() => {
                    this.mode = target;
                    const nextUrl = target === 'register'
                        ? @json(Route::has('register') ? route('register') : route('login'))
                        : @json(route('login'));
                    if (window.history && window.history.replaceState) {
                        window.history.replaceState({}, '', nextUrl);
                    }
                }, 350);

                // Step 2 (Membuka / Reveal, ~370ms): Card Kecil membuka (1.05 -> 1.16, opacity -> 0) sementara Card Besar terbuka di belakang
                setTimeout(() => {
                    layers.classList.remove('phase-closing');
                    layers.classList.add('phase-opening');
                }, 370);

                // Clean up after ~520ms reveal completes
                setTimeout(() => {
                    layers.classList.remove('phase-opening');
                    this.isTransitioning = false;
                }, 910);
            },

            submitWithShield(event, type) {
                if (this.isTransitioning || this.isSubmitting) {
                    return;
                }
                this.isSubmitting = true;
                this.resetTilt();
                this.resetOrb();
                this.shieldMessage = type === 'register'
                    ? 'Creating Account...'
                    : 'Authenticating Portal...';

                const layers = document.getElementById('sania-stage-layers');
                if (layers) {
                    layers.classList.remove('phase-intro-closed', 'phase-opening', 'phase-closing');
                    layers.classList.add('phase-shield-prep');
                    void layers.offsetWidth;
                    layers.classList.remove('phase-shield-prep');
                    layers.classList.add('phase-closing');
                }

                setTimeout(() => {
                    event.target.submit();
                }, 400);
            }
        };
    };
</script>
@endonce
