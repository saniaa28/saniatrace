<div id="stGlassStage" class="st-glass-stage">
    <div id="stCard3D" class="st-card-3d st-card-entrance">
        <!-- Non-clipped outer shadow & blurred rotating border glow that bleeds outside card edges -->
        <div class="st-card-shadow-wrap" aria-hidden="true">
            <div class="st-card-outer-shadow"></div>
        </div>
        <div class="st-border-glow-wrap" aria-hidden="true">
            <div class="st-border-glow-blur"></div>
        </div>

        <!-- Separate Glass Corner Tab at Top-Left 44px Diagonal Cut -->
        <div id="stCornerTab" class="st-tl-corner-tab" aria-hidden="true">
            <svg viewBox="0 0 44 44" class="w-full h-full" fill="none">
                <path d="M12 2 L41 2 Q42 2 39 5 L5 39 Q2 42 2 41 L2 12 Q2 2 12 2 Z"
                      fill="rgba(11, 31, 68, 0.58)"
                      stroke="rgba(96, 165, 250, 0.52)"
                      stroke-width="1.2"/>
            </svg>
        </div>

        <!-- Bottom-Right Luminous L-Bracket Accent (28px lines) -->
        <div class="st-br-bracket" aria-hidden="true"></div>

        <!-- Main Frosted Navy Glass Panel -->
        <div id="stGlassPanel" class="st-glass-panel p-7 sm:p-9">
            <!-- Subtle 0.04 Noise Grain Layer -->
            <svg class="st-glass-noise" aria-hidden="true" width="100%" height="100%">
                <filter id="stGlassGrainFilter">
                    <feTurbulence type="fractalNoise" baseFrequency="0.82" numOctaves="3" stitchTiles="stitch"/>
                </filter>
                <rect width="100%" height="100%" filter="url(#stGlassGrainFilter)"/>
            </svg>

            <!-- Penetrating Cursor Blue Light Layer (mix-blend-mode: screen) -->
            <div class="st-cursor-penetrate" aria-hidden="true"></div>

            <!-- Proximity Intensified Border Glow Layer -->
            <div class="st-border-cursor-boost" aria-hidden="true"></div>

            <!-- Login Form Content Layer -->
            <div id="stFormLayer" class="st-form-layer">
                <div class="st-parallax-layer st-stagger-item mb-5 text-center" style="--pz: 24px; --p-xy: -5px; --st-delay: 0ms;">
                    <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                        <x-application-logo variant="full" theme="light" class="h-9 w-auto mx-auto" />
                    </a>
                </div>

                <div class="st-parallax-layer st-stagger-item mb-6" style="--pz: 22px; --p-xy: -5px; --st-delay: 60ms;">
                    <h2 class="font-heading font-extrabold text-2xl text-white">
                        Sign In to SaniaTrace
                    </h2>
                    <p class="text-xs text-slate-300 mt-1">
                        Access your shipments, operations board, or administration portal.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
                    @csrf

                    <!-- Email Address -->
                    <div class="st-parallax-layer st-stagger-item st-login-field" style="--pz: 16px; --p-xy: -3.5px; --st-delay: 120ms;">
                        <label for="email" class="st-login-label block text-xs font-semibold mb-1.5">
                            {{ __('Work Email Address') }}
                        </label>
                        <div class="st-login-input-shell @error('email') has-error @enderror">
                            <span class="st-login-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                            </span>
                            <input
                                id="email"
                                class="st-login-input pl-10 pr-3.5"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="name@company.com"
                            />
                            <span class="st-input-sweep-line"></span>
                        </div>
                        <p id="stEmailError" class="text-[11px] text-coral-red mt-1.5 @unless($errors->has('email')) hidden @endunless" aria-live="polite">
                            {{ $errors->first('email') }}
                        </p>
                    </div>

                    <!-- Password -->
                    <div class="st-parallax-layer st-stagger-item st-login-field" style="--pz: 16px; --p-xy: -3.5px; --st-delay: 180ms;">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="st-login-label block text-xs font-semibold">
                                {{ __('Password') }}
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-xs text-[#60A5FA] hover:underline font-medium transition" href="{{ route('password.request') }}">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div class="st-login-input-shell @error('password') has-error @enderror">
                            <span class="st-login-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input
                                id="password"
                                class="st-login-input pl-10 pr-10"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                            />
                            <button
                                type="button"
                                id="stTogglePassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-white transition"
                                aria-label="Toggle password visibility"
                            >
                                <svg id="stEyeOpen" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="stEyeClosed" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                    <line x1="2" x2="22" y1="2" y2="22"/>
                                </svg>
                            </button>
                            <span class="st-input-sweep-line"></span>
                        </div>
                        <p id="stPasswordError" class="text-[11px] text-coral-red mt-1.5 @unless($errors->has('password')) hidden @endunless" aria-live="polite">
                            {{ $errors->first('password') }}
                        </p>
                    </div>

                    <!-- Remember Me -->
                    <div class="st-parallax-layer st-stagger-item block pt-0.5" style="--pz: 12px; --p-xy: -2px; --st-delay: 240ms;">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-blue-400/40 bg-[#0B1F44]/60 text-[#2563EB] shadow-sm focus:ring-[#3B82F6]" name="remember">
                            <span class="ms-2 text-xs text-slate-300">{{ __('Keep me signed in') }}</span>
                        </label>
                    </div>

                    <div id="stLoginErrorBox" class="hidden rounded-xl bg-coral-red/15 border border-coral-red/50 px-3.5 py-2.5 text-xs text-red-200" aria-live="polite"></div>

                    <div class="st-parallax-layer st-stagger-item pt-1" style="--pz: 28px; --p-xy: -6px; --st-delay: 300ms;">
                        <button type="submit" id="stSignInBtn" class="st-signin-btn group w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-semibold text-xs text-white uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-[#60A5FA]/60">
                            <span>{{ __('Sign In to Account') }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m12 5 7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    @if (Route::has('register'))
                        <p class="st-parallax-layer st-stagger-item text-center text-xs text-slate-300 pt-2" style="--pz: 14px; --p-xy: -3px; --st-delay: 360ms;">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="text-[#60A5FA] font-semibold hover:underline">
                                Register as Customer
                            </a>
                        </p>
                    @endif
                </form>
            </div>
        </div>

        <!-- Loading State Overlay: 2 Merging Shards -> 56px Rounded Glowing Blue Box + Expanding Pulse Rings -->
        <div id="stSubmitLoader" class="st-submit-loader" aria-hidden="true">
            <div class="st-ring-success-fill"></div>
            <div class="st-ring-wave st-ring-wave-1"></div>
            <div class="st-ring-wave st-ring-wave-2"></div>

            <!-- Two Blue Glass Shards Coming From TL and BR -->
            <svg class="st-loader-shard shard-tl" viewBox="0 0 56 56" fill="none">
                <defs>
                    <linearGradient id="stBlueShardA" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#93AFED"/>
                        <stop offset="50%" stop-color="#3B82F6"/>
                        <stop offset="100%" stop-color="#2563EB"/>
                    </linearGradient>
                </defs>
                <path d="M16 4 L46 4 Q50 4 46.5 7.5 L7.5 46.5 Q4 50 4 46 L4 16 Q4 4 16 4 Z"
                      fill="url(#stBlueShardA)" stroke="rgba(255,255,255,0.75)" stroke-width="1.2"/>
            </svg>

            <svg class="st-loader-shard shard-br" viewBox="0 0 56 56" fill="none">
                <defs>
                    <linearGradient id="stBlueShardB" x1="100%" y1="100%" x2="0%" y2="0%">
                        <stop offset="0%" stop-color="#93AFED"/>
                        <stop offset="50%" stop-color="#3B82F6"/>
                        <stop offset="100%" stop-color="#2563EB"/>
                    </linearGradient>
                </defs>
                <path d="M40 52 L10 52 Q6 52 9.5 48.5 L48.5 9.5 Q52 6 52 10 L52 40 Q52 52 40 52 Z"
                      fill="url(#stBlueShardB)" stroke="rgba(255,255,255,0.75)" stroke-width="1.2"/>
            </svg>

            <!-- Merged 56px Rounded Glowing Blue Square with Diagonal Thin White Seam -->
            <div class="st-merged-box-56">
                <svg viewBox="0 0 56 56" class="w-full h-full" fill="none">
                    <defs>
                        <linearGradient id="stBoxGlowGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#60A5FA"/>
                            <stop offset="50%" stop-color="#3B82F6"/>
                            <stop offset="100%" stop-color="#2563EB"/>
                        </linearGradient>
                    </defs>
                    <rect x="2" y="2" width="52" height="52" rx="14" fill="url(#stBoxGlowGrad)" stroke="rgba(255,255,255,0.45)" stroke-width="1.4"/>
                    <line x1="11" y1="45" x2="45" y2="11" stroke="rgba(255,255,255,0.88)" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', () => {
    const card3D = document.getElementById('stCard3D');
    const glassPanel = document.getElementById('stGlassPanel');
    const formLayer = document.getElementById('stFormLayer');
    const cornerTab = document.getElementById('stCornerTab');
    const loader = document.getElementById('stSubmitLoader');
    const loginForm = document.getElementById('loginForm');
    const signInBtn = document.getElementById('stSignInBtn');

    if (!card3D || !glassPanel || !formLayer || !loginForm) return;

    const isCoarsePointer = window.matchMedia('(pointer: coarse)').matches;
    const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let isSubmitting = false;

    // -------------------------------------------------------------------------
    // 1. Cursor Proximity Physics (Window pointermove + rAF Lerp/Spring 0.08 / 0.85)
    // -------------------------------------------------------------------------
    if (!isCoarsePointer && !isReducedMotion) {
        let targetRotX = 0, targetRotY = 0;
        let curRotX = 0, curRotY = 0;
        let velX = 0, velY = 0;

        let targetMx = 220, targetMy = 220;
        let curMx = 220, curMy = 220;
        let targetNx = 0, targetNy = 0;
        let curNx = 0, curNy = 0;
        let targetBoost = 0.4, curBoost = 0.4;

        const clamp = (val, min, max) => Math.max(min, Math.min(max, val));

        window.addEventListener('pointermove', (e) => {
            if (isSubmitting) {
                targetRotX = 0;
                targetRotY = 0;
                targetNx = 0;
                targetNy = 0;
                targetBoost = 0.4;
                return;
            }

            const rect = card3D.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            const dx = e.clientX - cx;
            const dy = e.clientY - cy;
            const dist = Math.hypot(dx, dy);
            const maxRadius = 560;
            const proximity = 1 - Math.min(dist / maxRadius, 1);

            const nx = clamp(dx / (rect.width * 0.75), -1, 1);
            const ny = clamp(dy / (rect.height * 0.75), -1, 1);

            targetRotY = nx * 8 * proximity;
            targetRotX = -ny * 8 * proximity;
            targetNx = nx * proximity;
            targetNy = ny * proximity;

            targetMx = e.clientX - rect.left;
            targetMy = e.clientY - rect.top;
            targetBoost = 0.4 + 0.6 * proximity;
        }, { passive: true });

        window.addEventListener('pointerleave', () => {
            targetRotX = 0;
            targetRotY = 0;
            targetNx = 0;
            targetNy = 0;
            targetBoost = 0.4;
        });

        function animateTiltFrame() {
            const stiffness = 0.08;
            const damping = 0.85;

            velX = (velX + (targetRotX - curRotX) * stiffness) * damping;
            velY = (velY + (targetRotY - curRotY) * stiffness) * damping;
            curRotX += velX;
            curRotY += velY;

            curMx += (targetMx - curMx) * 0.14;
            curMy += (targetMy - curMy) * 0.14;
            curNx += (targetNx - curNx) * 0.10;
            curNy += (targetNy - curNy) * 0.10;
            curBoost += (targetBoost - curBoost) * 0.12;

            card3D.style.transform = `perspective(1000px) rotateX(${curRotX.toFixed(3)}deg) rotateY(${curRotY.toFixed(3)}deg)`;
            card3D.style.setProperty('--mx', `${curMx.toFixed(1)}px`);
            card3D.style.setProperty('--my', `${curMy.toFixed(1)}px`);
            card3D.style.setProperty('--nx', curNx.toFixed(3));
            card3D.style.setProperty('--ny', curNy.toFixed(3));
            card3D.style.setProperty('--border-boost', curBoost.toFixed(3));

            requestAnimationFrame(animateTiltFrame);
        }

        requestAnimationFrame(animateTiltFrame);
    }

    // -------------------------------------------------------------------------
    // 2. Password Visibility Toggle
    // -------------------------------------------------------------------------
    const toggleBtn = document.getElementById('stTogglePassword');
    const pwdInput = document.getElementById('password');
    const eyeOpen = document.getElementById('stEyeOpen');
    const eyeClosed = document.getElementById('stEyeClosed');
    if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', () => {
            const show = pwdInput.type === 'password';
            pwdInput.type = show ? 'text' : 'password';
            eyeOpen?.classList.toggle('hidden', show);
            eyeClosed?.classList.toggle('hidden', !show);
        });
    }

    // -------------------------------------------------------------------------
    // 3. Submit / Loading Morph Transition (Section 6) + Real Laravel Auth Fetch
    // -------------------------------------------------------------------------
    const wait = (ms) => new Promise((r) => setTimeout(r, ms));

    function shakeInput(inputEl) {
        const shell = inputEl?.closest('.st-login-input-shell');
        if (!shell) return;
        shell.classList.add('has-error');
        shell.classList.remove('is-shaking');
        void shell.offsetWidth;
        shell.classList.add('is-shaking');
        setTimeout(() => shell.classList.remove('is-shaking'), 340);
    }

    function clearErrors() {
        loginForm.querySelectorAll('.st-login-input-shell').forEach((el) => el.classList.remove('has-error', 'is-shaking'));
        ['stEmailError', 'stPasswordError', 'stLoginErrorBox'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) {
                el.textContent = '';
                el.classList.add('hidden');
            }
        });
    }

    loginForm.addEventListener('submit', async (e) => {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }
        e.preventDefault();
        clearErrors();

        const emailEl = document.getElementById('email');
        const passwordEl = document.getElementById('password');
        const invalidEl = [emailEl, passwordEl].find((el) => el && !el.checkValidity());
        if (invalidEl) {
            shakeInput(invalidEl);
            invalidEl.focus();
            const errTarget = document.getElementById(invalidEl.id === 'password' ? 'stPasswordError' : 'stEmailError');
            if (errTarget) {
                errTarget.textContent = invalidEl.validationMessage || 'This field is required.';
                errTarget.classList.remove('hidden');
            }
            return;
        }

        if (isReducedMotion) {
            loginForm.submit();
            return;
        }

        isSubmitting = true;
        if (signInBtn) signInBtn.disabled = true;

        const formData = new FormData(loginForm);
        const authFetch = fetch(loginForm.action, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).catch(() => null);

        // 1) Form blur(10px) -> fade out (350ms)
        formLayer.classList.add('is-fading-out');
        await wait(220);

        // 2) Card morphs to full Octagon (500ms) + Top-Left glass tab detaches toward center
        card3D.classList.add('is-octagon');
        cornerTab?.classList.add('is-detached');

        // 3) Two blue shards enter from TL & BR and glide together to form glowing 56px rounded square
        loader?.classList.add('is-active');
        await wait(60);
        loader?.classList.add('is-merged');
        await wait(440);

        // 4) Switch to pulsing 56px merged box + infinite expanding blue pulse rings during API response
        loader?.classList.add('is-pulsing');

        const [, res] = await Promise.all([wait(950), authFetch]);

        if (!res || res.status === 419) {
            loginForm.submit();
            return;
        }

        // 5a) Auth success: expand ring to fill card, fade page, redirect to /dashboard
        if (res.ok) {
            loader?.classList.add('is-success');
            await wait(340);
            document.body.classList.add('st-redirect-fade');
            await wait(280);
            window.location.assign(res.redirected && res.url ? res.url : '/dashboard');
            return;
        }

        // 5b) Auth failed: reverse octagon morph, return TL tab, fade form in from blur, shake & show error
        let payload = {};
        try { payload = await res.json(); } catch (_) {}
        const errors = payload.errors || {};

        if (errors.email?.length) {
            const el = document.getElementById('stEmailError');
            if (el) { el.textContent = errors.email[0]; el.classList.remove('hidden'); }
        }
        if (errors.password?.length) {
            const el = document.getElementById('stPasswordError');
            if (el) { el.textContent = errors.password[0]; el.classList.remove('hidden'); }
        }
        const errorBox = document.getElementById('stLoginErrorBox');
        if (errorBox) {
            errorBox.textContent = errors.email?.[0] || errors.password?.[0] || payload.message || 'These credentials do not match our records.';
            errorBox.classList.remove('hidden');
        }

        loader?.classList.remove('is-pulsing', 'is-merged', 'is-active');
        card3D.classList.remove('is-octagon');
        cornerTab?.classList.remove('is-detached');
        await wait(240);

        formLayer.classList.remove('is-fading-out');
        await wait(260);

        shakeInput(errors.password?.length && !errors.email?.length ? passwordEl : emailEl);
        if (signInBtn) signInBtn.disabled = false;
        isSubmitting = false;
    });
});
</script>
@endonce
