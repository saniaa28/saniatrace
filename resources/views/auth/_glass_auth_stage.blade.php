@php
    $mode = ($initialMode ?? 'login') === 'register' ? 'register' : 'login';
@endphp

<div class="auth-stage" data-initial-mode="{{ $mode }}">
    {{-- LAYER 1: CARD BESAR (Sudut Kanan-Atas & Kiri-Bawah Terpotong) --}}
    <div id="st-big-card" class="big-card-border is-hidden">
        <div class="big-card-inner">
            {{-- LOGIN PANEL --}}
            <div id="st-panel-login" @if ($mode !== 'login') hidden @endif>
                <div class="mb-6 text-center">
                    <h2 class="font-heading font-extrabold text-[26px] leading-tight text-white tracking-tight">
                        Sign In to SaniaTrace
                    </h2>
                    <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                        Access your shipments, operations board, or administration portal.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form id="st-login-form" method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('Work Email Address')" />
                        <div class="st-input-wrap mt-1.5">
                            <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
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
                                <a class="text-xs text-[#3B82F6] hover:text-blue-400 hover:underline font-medium transition" href="{{ route('password.request') }}">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div class="st-input-wrap mt-1.5">
                            <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="block w-full pl-10 pr-10 py-2.5 text-sm rounded-xl"
                            />
                            <button
                                type="button"
                                data-toggle-password="password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#3B82F6] transition"
                                aria-label="Toggle password visibility"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        @if ($mode === 'login')
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        @endif
                    </div>

                    <div class="block pt-0.5">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-blue-500/40 text-[#2563EB] shadow-sm focus:ring-[#3B82F6]" name="remember">
                            <span class="ms-2 text-xs text-slate-300">{{ __('Keep me signed in') }}</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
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
                        <p class="text-center text-xs text-slate-400 pt-2">
                            Don't have an account?
                            <a
                                href="{{ route('register') }}"
                                data-switch-auth="register"
                                class="text-[#3B82F6] font-semibold hover:text-blue-400 hover:underline transition"
                            >
                                Register as Customer
                            </a>
                        </p>
                    @endif
                </form>
            </div>

            {{-- REGISTER PANEL --}}
            @if (Route::has('register'))
                <div id="st-panel-register" @if ($mode !== 'register') hidden @endif>
                    <div class="mb-5 text-center">
                        <h2 class="font-heading font-extrabold text-[26px] leading-tight text-white tracking-tight">
                            Create Customer Account
                        </h2>
                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                            Register to manage and track your international cargo consignments.
                        </p>
                    </div>

                    <form id="st-register-form" method="POST" action="{{ route('register') }}" class="space-y-3.5">
                        @csrf

                        <div>
                            <x-input-label for="reg_name" :value="__('Full Name or Company Name')" />
                            <div class="st-input-wrap mt-1">
                                <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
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
                                />
                            </div>
                            @if ($mode === 'register')
                                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                            @endif
                        </div>

                        <div>
                            <x-input-label for="reg_email" :value="__('Work Email Address')" />
                            <div class="st-input-wrap mt-1">
                                <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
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
                                />
                            </div>
                            @if ($mode === 'register')
                                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <x-input-label for="reg_password" :value="__('Password')" />
                                <div class="st-input-wrap mt-1">
                                    <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </span>
                                    <input
                                        id="reg_password"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Min. 8 chars"
                                        class="block w-full pl-9 pr-8 py-2.5 text-sm rounded-xl"
                                    />
                                    <button
                                        type="button"
                                        data-toggle-password="reg_password"
                                        class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-[#3B82F6] transition"
                                        aria-label="Toggle password visibility"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <x-input-label for="reg_password_confirmation" :value="__('Confirm Password')" />
                                <div class="st-input-wrap mt-1">
                                    <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                            <path d="m9 12 2 2 4-4"/>
                                        </svg>
                                    </span>
                                    <input
                                        id="reg_password_confirmation"
                                        type="password"
                                        name="password_confirmation"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Re-type"
                                        class="block w-full pl-9 pr-3 py-2.5 text-sm rounded-xl"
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
                                class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#2563EB] to-[#3B82F6] hover:from-[#1D4ED8] hover:to-[#2563EB] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-[0_10px_26px_rgba(37,99,235,0.42)] hover:shadow-[0_12px_32px_rgba(59,130,246,0.58)] active:scale-[0.99] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3B82F6]/60"
                            >
                                <span>{{ __('Create Account') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        <p class="text-center text-xs text-slate-400 pt-2">
                            Already have an account?
                            <a
                                href="{{ route('login') }}"
                                data-switch-auth="login"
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

    {{-- LAYER 2: CARD KECIL / GLASS SHIELD (Sudut Berlawanan + 2 Balok Biru Menyatu & Membelah) --}}
    <div class="shield-overlay" aria-hidden="true">
        <div id="st-small-shield" class="small-shield-border state-active state-merged">
            <div class="small-shield-inner">
                <div class="shield-block block-tl"></div>
                <div class="shield-block block-br"></div>
                <x-application-logo variant="mark" theme="light" class="relative z-10 opacity-95 drop-shadow-[0_0_16px_rgba(59,130,246,0.75)]" />
            </div>
        </div>
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bigCard = document.getElementById('st-big-card');
    const smallShield = document.getElementById('st-small-shield');
    const loginPanel = document.getElementById('st-panel-login');
    const registerPanel = document.getElementById('st-panel-register');
    const ribbonLayer = document.getElementById('sania-ribbon-layer');

    if (!bigCard || !smallShield) return;

    let currentMode = document.querySelector('.auth-stage')?.dataset.initialMode || 'login';
    let isAnimating = false;
    let typingTimer = null;

    function applyFormMode(targetMode) {
        currentMode = targetMode;
        if (loginPanel) loginPanel.hidden = (targetMode !== 'login');
        if (registerPanel) registerPanel.hidden = (targetMode !== 'register');

        const nextUrl = targetMode === 'register'
            ? @json(Route::has('register') ? route('register') : route('login'))
            : @json(route('login'));

        if (window.history && window.history.replaceState) {
            window.history.replaceState({}, '', nextUrl);
        }
    }

    function playIntroReveal() {
        isAnimating = true;
        bigCard.classList.add('is-hidden');
        smallShield.classList.remove('state-opening');
        smallShield.classList.add('state-active', 'state-merged');

        setTimeout(() => {
            smallShield.classList.remove('state-merged');
            smallShield.classList.add('state-opening');
            bigCard.classList.remove('is-hidden');
        }, 300);

        setTimeout(() => {
            smallShield.classList.remove('state-active', 'state-merged', 'state-opening');
            isAnimating = false;
        }, 750);
    }

    function playShieldTransition(targetForm) {
        if (isAnimating || currentMode === targetForm) return;
        isAnimating = true;

        // 0ms: Tutup Card Besar, munculkan Card Kecil (.state-active) dengan balok di sudut
        bigCard.classList.add('is-hidden');
        smallShield.classList.remove('state-opening', 'state-merged', 'state-active');
        void smallShield.offsetWidth;
        smallShield.classList.add('state-active');

        // 60ms: Kedua balok meluncur diagonal menyatu ke titik tengah card kecil
        setTimeout(() => {
            smallShield.classList.add('state-merged');
        }, 60);

        // 480ms: Tukar form Login <-> Register di belakang saat card kecil menutup penuh
        setTimeout(() => {
            applyFormMode(targetForm);
        }, 480);

        // 620ms: Card kecil & 2 balok membelah keluar bersaman dengan munculnya Card Besar
        setTimeout(() => {
            smallShield.classList.remove('state-merged');
            smallShield.classList.add('state-opening');
            bigCard.classList.remove('is-hidden');
        }, 620);

        // 1050ms: Reset class agar siap dipakai ulang
        setTimeout(() => {
            smallShield.classList.remove('state-active', 'state-merged', 'state-opening');
            isAnimating = false;
        }, 1050);
    }

    window.playIntroReveal = playIntroReveal;
    window.playShieldTransition = playShieldTransition;

    // Bind tombol Register as Customer & Sign In
    document.querySelectorAll('[data-switch-auth]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            playShieldTransition(link.getAttribute('data-switch-auth'));
        });
    });

    // Submit transition (Login & Register): tutup card kecil 450ms sebelum form.submit()
    [document.getElementById('st-login-form'), document.getElementById('st-register-form')].forEach(function (form) {
        if (!form) return;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (isAnimating) return;
            isAnimating = true;

            bigCard.classList.add('is-hidden');
            smallShield.classList.remove('state-opening', 'state-merged', 'state-active');
            void smallShield.offsetWidth;
            smallShield.classList.add('state-active');

            setTimeout(() => {
                smallShield.classList.add('state-merged');
            }, 50);

            setTimeout(() => {
                form.submit();
            }, 450);
        });
    });

    // Toggle Password Visibility
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    // Background curved ribbons parallax & glow boost saat fokus/mengetik input
    if (ribbonLayer) {
        bigCard.addEventListener('focusin', function (e) {
            if (e.target.matches('input[type="email"], input[type="password"], input[type="text"]')) {
                ribbonLayer.classList.add('is-ribbon-focused');
            }
        });
        bigCard.addEventListener('focusout', function () {
            setTimeout(() => {
                if (!bigCard.contains(document.activeElement)) {
                    ribbonLayer.classList.remove('is-ribbon-focused', 'is-ribbon-typing');
                }
            }, 40);
        });
        bigCard.addEventListener('input', function (e) {
            if (e.target.matches('input[type="email"], input[type="password"], input[type="text"]')) {
                ribbonLayer.classList.add('is-ribbon-typing');
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => {
                    ribbonLayer.classList.remove('is-ribbon-typing');
                }, 500);
            }
        });
    }

    // Jalankan animasi pembukaan saat halaman dimuat
    playIntroReveal();
});
</script>
@endonce
