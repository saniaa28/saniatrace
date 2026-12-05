@php
    $mode = ($initialMode ?? 'login') === 'register' ? 'register' : 'login';
@endphp

<div class="st-auth-stage">
    <!-- LAYER 1: CARD BESAR (Form Login & Register — Chamfer Kanan-Atas & Kiri-Bawah, Sudut Membulat) -->
    <div id="bigCard" class="st-big-card is-hidden">
        <div id="bigCardGlass" class="st-glass-body">
            <!-- PANEL LOGIN -->
            <div id="loginPanel" class="st-form-panel @if ($mode !== 'login') hidden @endif">
                <div class="mb-6 text-center">
                    <h2 class="font-heading font-extrabold text-[26px] leading-tight text-white tracking-tight">
                        <span class="sr-only">Sign In to SaniaTrace</span>
                        <span aria-hidden="true">Sign In to <span class="text-[#3B82F6]">SaniaTrace</span></span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                        Access your shipments, operations board, or administration portal.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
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
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#60A5FA] transition"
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
                            class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#3B82F6] to-[#2563EB] hover:from-[#2563EB] hover:to-[#1D4ED8] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-[0_10px_26px_rgba(37,99,235,0.42)] hover:shadow-[0_12px_32px_rgba(59,130,246,0.58)] active:scale-[0.99] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3B82F6]/60"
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
                                onclick="switchAuthMode('register', event)"
                                class="text-[#3B82F6] font-semibold hover:text-blue-400 hover:underline transition"
                            >
                                Register as Customer
                            </a>
                        </p>
                    @endif
                </form>
            </div>

            <!-- PANEL REGISTER -->
            @if (Route::has('register'))
                <div id="registerPanel" class="st-form-panel @if ($mode !== 'register') hidden @endif">
                    <div class="mb-5 text-center">
                        <h2 class="font-heading font-extrabold text-[26px] leading-tight text-white tracking-tight">
                            Create <span class="text-[#3B82F6]">Account</span>
                        </h2>
                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                            Register to manage and track your international cargo consignments.
                        </p>
                    </div>

                    <form id="registerForm" method="POST" action="{{ route('register') }}" class="space-y-3.5">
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
                                        class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-[#60A5FA] transition"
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
                                class="group w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#3B82F6] to-[#2563EB] hover:from-[#2563EB] hover:to-[#1D4ED8] text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-[0_10px_26px_rgba(37,99,235,0.42)] hover:shadow-[0_12px_32px_rgba(59,130,246,0.58)] active:scale-[0.99] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3B82F6]/60"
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
                                onclick="switchAuthMode('login', event)"
                                class="text-[#3B82F6] font-semibold hover:text-blue-400 hover:underline transition"
                            >
                                Sign In
                            </a>
                        </p>
                    </form>
                </div>
            @endif
        </div>

        <svg id="bigCardSvg" class="st-card-border-svg" fill="none">
            <defs>
                <linearGradient id="stBorderGradBig" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#93C5FD" stop-opacity="0.78"/>
                    <stop offset="35%" stop-color="#3B82F6" stop-opacity="0.22"/>
                    <stop offset="65%" stop-color="#2563EB" stop-opacity="0.22"/>
                    <stop offset="100%" stop-color="#60A5FA" stop-opacity="0.78"/>
                </linearGradient>
            </defs>
            <path id="bigCardPath" stroke="url(#stBorderGradBig)" stroke-width="1.5"/>
        </svg>
    </div>

    <!-- LAYER 2: CARD SHIELD TENGAH (Chamfer Kiri-Atas & Kanan-Bawah + 2 Segitiga Membulat) -->
    <div id="shieldWrap" class="st-shield-wrap">
        <div id="shieldCard" class="st-shield-card">
            <div id="shieldGlass" class="st-glass-body st-shield-glass"></div>
            <svg id="shieldSvg" class="st-card-border-svg" fill="none">
                <defs>
                    <linearGradient id="stBorderGradShield" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#93C5FD" stop-opacity="0.88"/>
                        <stop offset="50%" stop-color="#3B82F6" stop-opacity="0.3"/>
                        <stop offset="100%" stop-color="#60A5FA" stop-opacity="0.88"/>
                    </linearGradient>
                </defs>
                <path id="shieldPath" stroke="url(#stBorderGradShield)" stroke-width="1.6"/>
            </svg>
        </div>

        <!-- Segitiga Siku-Siku Kiri-Atas -->
        <svg class="st-tri st-tri-tl" viewBox="0 0 76 76" fill="none">
            <defs>
                <linearGradient id="triGradTL" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#93C5FD"/>
                    <stop offset="48%" stop-color="#3B82F6"/>
                    <stop offset="100%" stop-color="#1D4ED8"/>
                </linearGradient>
            </defs>
            <path d="M16 4 L58 4 Q68 4 61 11 L11 61 Q4 68 4 58 L4 16 Q4 4 16 4 Z"
                  fill="url(#triGradTL)" stroke="rgba(191,219,254,0.9)" stroke-width="1.2"/>
        </svg>

        <!-- Segitiga Siku-Siku Kanan-Bawah -->
        <svg class="st-tri st-tri-br" viewBox="0 0 76 76" fill="none">
            <defs>
                <linearGradient id="triGradBR" x1="100%" y1="100%" x2="0%" y2="0%">
                    <stop offset="0%" stop-color="#93C5FD"/>
                    <stop offset="48%" stop-color="#3B82F6"/>
                    <stop offset="100%" stop-color="#1D4ED8"/>
                </linearGradient>
            </defs>
            <path d="M60 72 L18 72 Q8 72 15 65 L65 15 Q72 8 72 18 L72 60 Q72 72 60 72 Z"
                  fill="url(#triGradBR)" stroke="rgba(191,219,254,0.9)" stroke-width="1.2"/>
        </svg>
    </div>
</div>

@once
<script>
const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

function buildRoundedChamferPath(w, h, r, cut, t, mode, pad = 0) {
    const x0 = pad, y0 = pad, x1 = w - pad, y1 = h - pad;
    const d = t * 0.7071;
    if (mode === 'tr-bl') {
        return [
            `M ${x0 + r} ${y0}`,
            `L ${x1 - cut - t} ${y0}`,
            `Q ${x1 - cut} ${y0} ${x1 - cut + d} ${y0 + d}`,
            `L ${x1 - d} ${y0 + cut - d}`,
            `Q ${x1} ${y0 + cut} ${x1} ${y0 + cut + t}`,
            `L ${x1} ${y1 - r}`,
            `Q ${x1} ${y1} ${x1 - r} ${y1}`,
            `L ${x0 + cut + t} ${y1}`,
            `Q ${x0 + cut} ${y1} ${x0 + cut - d} ${y1 - d}`,
            `L ${x0 + d} ${y1 - cut + d}`,
            `Q ${x0} ${y1 - cut} ${x0} ${y1 - cut - t}`,
            `L ${x0} ${y0 + r}`,
            `Q ${x0} ${y0} ${x0 + r} ${y0} Z`
        ].join(' ');
    } else {
        return [
            `M ${x0 + cut + t} ${y0}`,
            `L ${x1 - r} ${y0}`,
            `Q ${x1} ${y0} ${x1} ${y0 + r}`,
            `L ${x1} ${y1 - cut - t}`,
            `Q ${x1} ${y1 - cut} ${x1 - d} ${y1 - cut + d}`,
            `L ${x1 - cut + d} ${y1 - d}`,
            `Q ${x1 - cut} ${y1} ${x1 - cut - t} ${y1}`,
            `L ${x0 + r} ${y1}`,
            `Q ${x0} ${y1} ${x0} ${y1 - r}`,
            `L ${x0} ${y0 + cut + t}`,
            `Q ${x0} ${y0 + cut} ${x0 + d} ${y0 + cut - d}`,
            `L ${x0 + cut - d} ${y0 + d}`,
            `Q ${x0 + cut} ${y0} ${x0 + cut + t} ${y0} Z`
        ].join(' ');
    }
}

function syncShapes() {
    const bigCard = document.getElementById('bigCard');
    const bigGlass = document.getElementById('bigCardGlass');
    const bigSvg = document.getElementById('bigCardSvg');
    const bigPath = document.getElementById('bigCardPath');
    if (bigCard && bigGlass && bigSvg && bigPath && bigCard.offsetWidth > 0) {
        const w = bigCard.offsetWidth, h = bigCard.offsetHeight;
        bigGlass.style.clipPath = `path("${buildRoundedChamferPath(w, h, 26, 66, 16, 'tr-bl', 0)}")`;
        bigSvg.setAttribute('viewBox', `0 0 ${w} ${h}`);
        bigPath.setAttribute('d', buildRoundedChamferPath(w, h, 26, 66, 16, 'tr-bl', 1));
    }

    const shieldCard = document.getElementById('shieldCard');
    const shieldGlass = document.getElementById('shieldGlass');
    const shieldSvg = document.getElementById('shieldSvg');
    const shieldPath = document.getElementById('shieldPath');
    if (shieldCard && shieldGlass && shieldSvg && shieldPath && shieldCard.offsetWidth > 0) {
        const w = shieldCard.offsetWidth, h = shieldCard.offsetHeight;
        shieldGlass.style.clipPath = `path("${buildRoundedChamferPath(w, h, 28, 88, 18, 'tl-br', 0)}")`;
        shieldSvg.setAttribute('viewBox', `0 0 ${w} ${h}`);
        shieldPath.setAttribute('d', buildRoundedChamferPath(w, h, 28, 88, 18, 'tl-br', 1));
    }
}

const bigCardEl = document.getElementById('bigCard');
const shieldWrapEl = document.getElementById('shieldWrap');
const ro = new ResizeObserver(syncShapes);
ro.observe(bigCardEl);
ro.observe(document.getElementById('shieldCard'));

let isAnimating = false;

function setShieldPhase(phaseName) {
    shieldWrapEl.classList.remove('phase-enter', 'phase-merge', 'phase-split', 'phase-fadeout');
    void shieldWrapEl.offsetWidth; // Force reflow agar animasi ulang selalu mulus
    if (phaseName) shieldWrapEl.classList.add(phaseName);
}

// Menjalankan 1 atau beberapa siklus buka-tutup secara SLOW (~2.2 detik per siklus)
async function runShieldCycles({ cycles = 1, onCenter = null, endRevealed = true } = {}) {
    for (let i = 0; i < cycles; i++) {
        // 1. Card besar menutup pelan, Shield + 2 Segitiga muncul di pojok
        bigCardEl.classList.add('is-hidden');
        setShieldPhase('phase-enter');
        await sleep(360);

        // 2. 2 Segitiga meluncur pelan menyatu ke tengah (kotak terbelah '/')
        setShieldPhase('phase-merge');
        await sleep(900);

        // 3. Tahan di tengah agar bentuk kotak terbelah terlihat jelas
        if (i === 0 && typeof onCenter === 'function') onCenter();
        await sleep(420);

        // 4. 2 Segitiga meluncur pelan kembali ke pojok sambil Card besar mulai terbuka (2 bingkai bersilangan!)
        setShieldPhase('phase-split');
        await sleep(220);

        const isLast = (i === cycles - 1);
        if (!isLast || endRevealed) {
            bigCardEl.classList.remove('is-hidden');
        }
        await sleep(660);

        // 5. Shield memudar halus setelah membuka penuh
        setShieldPhase('phase-fadeout');
        await sleep(520);
    }
    setShieldPhase(null);
}

// Pindah Login <-> Register (bisa diklik berkali-kali, slow & tanpa reload)
async function switchAuthMode(target, e) {
    if (e) e.preventDefault();
    if (isAnimating) return;
    isAnimating = true;

    const loginPanel = document.getElementById('loginPanel');
    const registerPanel = document.getElementById('registerPanel');

    await runShieldCycles({
        cycles: 1,
        onCenter: () => {
            if (target === 'register') {
                if (loginPanel) loginPanel.classList.add('hidden');
                if (registerPanel) registerPanel.classList.remove('hidden');
            } else {
                if (registerPanel) registerPanel.classList.add('hidden');
                if (loginPanel) loginPanel.classList.remove('hidden');
            }

            const nextUrl = target === 'register'
                ? @json(Route::has('register') ? route('register') : route('login'))
                : @json(route('login'));
            if (window.history && window.history.replaceState) {
                window.history.replaceState({}, '', nextUrl);
            }

            syncShapes();
        },
        endRevealed: true
    });

    isAnimating = false;
}

// Intro Slow saat halaman pertama kali dibuka + handler submit & fokus
document.addEventListener('DOMContentLoaded', async () => {
    syncShapes();
    isAnimating = true;
    setShieldPhase('phase-merge');
    await sleep(550);
    setShieldPhase('phase-split');
    await sleep(220);
    bigCardEl.classList.remove('is-hidden');
    await sleep(680);
    setShieldPhase('phase-fadeout');
    await sleep(520);
    setShieldPhase(null);
    isAnimating = false;

    // SAAT TOMBOL "SIGN IN TO ACCOUNT" DITEKAN:
    // Jalankan animasi buka-tutup BERKALI-KALI (3 siklus slow penuh) sebelum submit ke Laravel!
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async function (e) {
            if (loginForm.dataset.submitted === 'true') return;
            if (!loginForm.checkValidity()) return;
            e.preventDefault();
            if (isAnimating) return;
            isAnimating = true;

            await runShieldCycles({ cycles: 3, endRevealed: false });

            bigCardEl.classList.add('is-hidden');
            setShieldPhase('phase-merge');
            await sleep(350);

            loginForm.dataset.submitted = 'true';
            loginForm.submit();
        });
    }

    // Toggle Password Visibility
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    // Subtle background ribbon boost saat input fokus / mengetik
    const ribbonLayer = document.getElementById('sania-ribbon-layer');
    if (ribbonLayer) {
        let typingTimer = null;
        bigCardEl.addEventListener('focusin', (e) => {
            if (e.target.matches('input[type="email"], input[type="password"], input[type="text"]')) {
                ribbonLayer.classList.add('is-ribbon-focused');
            }
        });
        bigCardEl.addEventListener('focusout', () => {
            setTimeout(() => {
                if (!bigCardEl.contains(document.activeElement)) {
                    ribbonLayer.classList.remove('is-ribbon-focused', 'is-ribbon-typing');
                }
            }, 40);
        });
        bigCardEl.addEventListener('input', (e) => {
            if (e.target.matches('input[type="email"], input[type="password"], input[type="text"]')) {
                ribbonLayer.classList.add('is-ribbon-typing');
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => {
                    ribbonLayer.classList.remove('is-ribbon-typing');
                }, 480);
            }
        });
    }
});
</script>
@endonce
