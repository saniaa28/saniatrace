@php
    $mode = in_array(($initialMode ?? 'login'), ['login', 'register', 'forgot'], true)
        ? $initialMode
        : 'login';
@endphp

<div id="stGlassStage" class="login-wrap" data-initial-mode="{{ $mode }}">
    <div id="stShockShakeWrap" class="st-shock-shake-wrap">
        <div id="stCard3D" class="login-tilt">
        <!-- Outer Elevation Shadow Layer -->
        <div class="shape-shadow" aria-hidden="true"></div>

        <!-- Layer A: Static 1px Glass Rim Base -->
        <div id="stRimBase" class="rim-base" aria-hidden="true"></div>

        <!-- Layer B/C: Cursor Border Proximity Specular Rim Glow (~220px) -->
        <div class="rim-glow" aria-hidden="true">
            <div id="stRimLight" class="rim-light"></div>
        </div>

        <!-- Continuous 360° Running SVG Path Beam (2 Pure Strokes Without feGaussianBlur = Zero ANGLE Readback) -->
        <svg id="mainCardSvg" class="st-card-outline-svg" fill="none" aria-hidden="true">
            <defs>
                <linearGradient id="stOrbitBeamGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#2563EB" stop-opacity="0"/>
                    <stop offset="38%" stop-color="#2563EB" stop-opacity="0.72"/>
                    <stop offset="72%" stop-color="#60A5FA" stop-opacity="0.96"/>
                    <stop offset="94%" stop-color="#E7F7FF" stop-opacity="1"/>
                    <stop offset="100%" stop-color="#60A5FA" stop-opacity="0.35"/>
                </linearGradient>
            </defs>
            <path id="mainBeamGlow" class="st-beam-orbit-glow" pathLength="100" stroke="#60A5FA" stroke-width="6" stroke-opacity="0.28" stroke-linecap="round"/>
            <path id="mainBeamCore" class="st-beam-orbit-core" pathLength="100" stroke="url(#stOrbitBeamGrad)" stroke-width="1.8" stroke-opacity="1" stroke-linecap="round"/>
        </svg>

        <!-- 100% iPhone Liquid Glass Surface (Optical Clarity blur(26px) saturate(210%) brightness(1.12) + Dynamic Specular Sheen) -->
        <div id="stGlassPanel" class="shape-glass" aria-hidden="true">
            <div class="glass-refract-layer">
                <div class="glass-refract-stage" data-refract-stage="card">
                    <div class="glass-refract-blur">
                        @include('auth._auth_ribbons_svg', ['uid' => 'card'])
                    </div>
                </div>
            </div>
            <div class="glass-tint-surface"></div>
            <div class="glass-tilt-sheen"></div>
        </div>
        <div id="stGlassNoise" class="glass-noise" aria-hidden="true"></div>

        <!-- Soft Cursor Spotlight Piercing Through iOS Frosted Glass -->
        <div id="stCursorGlow" class="cursor-glow" aria-hidden="true"></div>

        <!-- Center Volumetric Shockwave, Flash & Glowing Diagonal Seam Hub (z-index: 40, Unclipped) -->
        <div class="st-transition-hub" aria-hidden="true">
            <div id="stCenterFlash" class="st-center-flash"></div>
            <div id="shockwave-ring-2"></div>
            <div id="shockwave-ring-1"></div>
            <div id="shockwave-ring-1-core"></div>
            <div id="stEnergySeam" class="st-energy-seam"></div>
        </div>

        <!-- Form Content (Padding 36px 40px) -->
        <div id="stFormContent" class="login-content">
            <div class="mb-4 text-center">
                <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                    <x-application-logo variant="full" theme="light" class="h-8 w-auto mx-auto" />
                </a>
            </div>

            {{-- ==================== PANEL 1: LOGIN ==================== --}}
            <div id="stPanelLogin" class="@if ($mode !== 'login') hidden @endif">
                <div class="mb-5 text-center">
                    <h2 class="font-heading font-extrabold text-[24px] leading-tight text-[#F8FAFC] tracking-tight">
                        <span class="sr-only">Sign In to SaniaTrace</span>
                        <span aria-hidden="true">Sign In to <span class="text-[#60A5FA]">SaniaTrace</span></span>
                    </h2>
                    <p class="text-xs text-[#94A3B8] mt-1">
                        Access your shipments, operations board, or administration portal.
                    </p>
                </div>

                <x-auth-session-status class="mb-3" :status="session('status')" />

                <form id="stLoginForm" method="POST" action="{{ route('login') }}" class="space-y-3.5" novalidate>
                    @csrf

                    <div class="st-field-wrap">
                        <label for="email" class="st-field-label block text-xs font-semibold mb-1.5">
                            {{ __('Work Email Address') }}
                        </label>
                        <div class="st-input-box @if ($mode === 'login' && $errors->has('email')) has-error @endif">
                            <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                            </span>
                            <input
                                id="email"
                                class="st-input-control pl-10 pr-3.5"
                                type="email"
                                name="email"
                                value="{{ $mode === 'login' ? old('email') : '' }}"
                                required
                                autocomplete="username"
                                placeholder="name@company.com"
                            />
                        </div>
                        <p id="stLoginEmailErr" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'login' || !$errors->has('email')) hidden @endif" aria-live="polite">
                            @if ($mode === 'login') {{ $errors->first('email') }} @endif
                        </p>
                    </div>

                    <div class="st-field-wrap">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="st-field-label block text-xs font-semibold">
                                {{ __('Password') }}
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-xs text-[#60A5FA] hover:text-[#93C5FD] hover:underline font-medium transition"
                                   href="{{ route('password.request') }}"
                                   data-auth-switch="forgot">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div class="st-input-box @if ($mode === 'login' && $errors->has('password')) has-error @endif">
                            <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input
                                id="password"
                                class="st-input-control pl-10 pr-10"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                            />
                            <button
                                type="button"
                                data-toggle-pwd="password"
                                class="absolute inset-y-0 right-0 z-10 flex items-center pr-3 text-[#94A3B8] hover:text-[#F8FAFC] transition"
                                aria-label="Toggle password visibility"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <p id="stLoginPasswordErr" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'login' || !$errors->has('password')) hidden @endif" aria-live="polite">
                            @if ($mode === 'login') {{ $errors->first('password') }} @endif
                        </p>
                    </div>

                    <div class="block pt-0.5">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-[#93C5FD]/35 bg-[#040814]/65 text-[#2563EB] shadow-sm focus:ring-[#3B82F6]" name="remember">
                            <span class="ms-2 text-xs text-[#CBD5E1]">{{ __('Keep me signed in') }}</span>
                        </label>
                    </div>

                    <div id="stLoginBannerErr" class="hidden rounded-xl bg-coral-red/15 border border-coral-red/50 px-3.5 py-2 text-xs text-red-200" aria-live="polite"></div>

                    <div class="pt-1">
                        <button type="submit" class="st-royal-btn group w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-semibold text-xs text-[#F8FAFC] uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-[#60A5FA]/60">
                            <span>{{ __('Sign In to Account') }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m12 5 7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    @if (Route::has('register'))
                        <p class="text-center text-xs text-[#94A3B8] pt-1.5">
                            Don't have an account?
                            <a href="{{ route('register') }}" data-auth-switch="register" class="text-[#60A5FA] hover:text-[#93C5FD] font-semibold hover:underline transition">
                                Register as Customer
                            </a>
                        </p>
                    @endif
                </form>
            </div>

            {{-- ==================== PANEL 2: REGISTER ==================== --}}
            @if (Route::has('register'))
                <div id="stPanelRegister" class="@if ($mode !== 'register') hidden @endif">
                    <div class="mb-4 text-center">
                        <h2 class="font-heading font-extrabold text-[24px] leading-tight text-[#F8FAFC] tracking-tight">
                            Create <span class="text-[#60A5FA]">Account</span>
                        </h2>
                        <p class="text-xs text-[#94A3B8] mt-1">
                            Register to manage and track your international cargo consignments.
                        </p>
                    </div>

                    <form id="stRegisterForm" method="POST" action="{{ route('register') }}" class="space-y-3" novalidate>
                        @csrf

                        <div class="st-field-wrap">
                            <label for="reg_name" class="st-field-label block text-xs font-semibold mb-1">
                                {{ __('Full Name or Company Name') }}
                            </label>
                            <div class="st-input-box @if ($mode === 'register' && $errors->has('name')) has-error @endif">
                                <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                </span>
                                <input
                                    id="reg_name"
                                    class="st-input-control pl-10 pr-3.5"
                                    type="text"
                                    name="name"
                                    value="{{ $mode === 'register' ? old('name') : '' }}"
                                    required
                                    autocomplete="name"
                                    placeholder="PT Nusantara Export Co."
                                />
                            </div>
                            <p id="stRegNameErr" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'register' || !$errors->has('name')) hidden @endif" aria-live="polite">
                                @if ($mode === 'register') {{ $errors->first('name') }} @endif
                            </p>
                        </div>

                        <div class="st-field-wrap">
                            <label for="reg_email" class="st-field-label block text-xs font-semibold mb-1">
                                {{ __('Work Email Address') }}
                            </label>
                            <div class="st-input-box @if ($mode === 'register' && $errors->has('email')) has-error @endif">
                                <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                    </svg>
                                </span>
                                <input
                                    id="reg_email"
                                    class="st-input-control pl-10 pr-3.5"
                                    type="email"
                                    name="email"
                                    value="{{ $mode === 'register' ? old('email') : '' }}"
                                    required
                                    autocomplete="username"
                                    placeholder="logistics@company.com"
                                />
                            </div>
                            <p id="stRegEmailErr" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'register' || !$errors->has('email')) hidden @endif" aria-live="polite">
                                @if ($mode === 'register') {{ $errors->first('email') }} @endif
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="st-field-wrap">
                                <label for="reg_password" class="st-field-label block text-xs font-semibold mb-1">
                                    {{ __('Password') }}
                                </label>
                                <div class="st-input-box @if ($mode === 'register' && $errors->has('password')) has-error @endif">
                                    <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </span>
                                    <input
                                        id="reg_password"
                                        class="st-input-control pl-9 pr-8"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Min. 8 chars"
                                    />
                                    <button
                                        type="button"
                                        data-toggle-pwd="reg_password"
                                        class="absolute inset-y-0 right-0 z-10 flex items-center pr-2.5 text-[#94A3B8] hover:text-[#F8FAFC]"
                                        aria-label="Toggle password visibility"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="st-field-wrap">
                                <label for="reg_password_confirmation" class="st-field-label block text-xs font-semibold mb-1">
                                    {{ __('Confirm Password') }}
                                </label>
                                <div class="st-input-box @if ($mode === 'register' && $errors->has('password_confirmation')) has-error @endif">
                                    <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </span>
                                    <input
                                        id="reg_password_confirmation"
                                        class="st-input-control pl-9 pr-3"
                                        type="password"
                                        name="password_confirmation"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Re-type"
                                    />
                                </div>
                            </div>
                        </div>

                        <p id="stRegPasswordErr" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'register' || !$errors->has('password')) hidden @endif" aria-live="polite">
                            @if ($mode === 'register') {{ $errors->first('password') }} @endif
                        </p>

                        <div id="stRegisterBannerErr" class="hidden rounded-xl bg-coral-red/15 border border-coral-red/50 px-3.5 py-2 text-xs text-red-200" aria-live="polite"></div>

                        <div class="pt-1">
                            <button type="submit" class="st-royal-btn group w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-semibold text-xs text-[#F8FAFC] uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-[#60A5FA]/60">
                                <span>{{ __('Create Account') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        <p class="text-center text-xs text-[#94A3B8] pt-1.5">
                            Already have an account?
                            <a href="{{ route('login') }}" data-auth-switch="login" class="text-[#60A5FA] hover:text-[#93C5FD] font-semibold hover:underline transition">
                                Sign In
                            </a>
                        </p>
                    </form>
                </div>
            @endif

            {{-- ==================== PANEL 3: FORGOT PASSWORD ==================== --}}
            @if (Route::has('password.email'))
                <div id="stPanelForgot" class="@if ($mode !== 'forgot') hidden @endif">
                    <div class="mb-5 text-center">
                        <h2 class="font-heading font-extrabold text-[24px] leading-tight text-[#F8FAFC] tracking-tight">
                            Reset <span class="text-[#60A5FA]">Password</span>
                        </h2>
                        <p class="text-xs text-[#94A3B8] mt-1">
                            Forgot your password? Enter your email address and we will email you a password reset link.
                        </p>
                    </div>

                    <div id="stForgotStatusOk" class="hidden mb-3 rounded-xl bg-emerald-500/15 border border-emerald-400/40 px-3.5 py-2 text-xs text-emerald-200" aria-live="polite"></div>

                    <form id="stForgotForm" method="POST" action="{{ route('password.email') }}" class="space-y-4" novalidate>
                        @csrf

                        <div class="st-field-wrap">
                            <label for="forgot_email" class="st-field-label block text-xs font-semibold mb-1.5">
                                {{ __('Account Email') }}
                            </label>
                            <div class="st-input-box @if ($mode === 'forgot' && $errors->has('email')) has-error @endif">
                                <span class="st-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                    </svg>
                                </span>
                                <input
                                    id="forgot_email"
                                    class="st-input-control pl-10 pr-3.5"
                                    type="email"
                                    name="email"
                                    value="{{ $mode === 'forgot' ? old('email') : '' }}"
                                    required
                                    placeholder="name@company.com"
                                />
                            </div>
                            <p id="stForgotEmailErr" class="text-[11px] text-coral-red mt-1.5 @if ($mode !== 'forgot' || !$errors->has('email')) hidden @endif" aria-live="polite">
                                @if ($mode === 'forgot') {{ $errors->first('email') }} @endif
                            </p>
                        </div>

                        <div id="stForgotBannerErr" class="hidden rounded-xl bg-coral-red/15 border border-coral-red/50 px-3.5 py-2 text-xs text-red-200" aria-live="polite"></div>

                        <div class="pt-1">
                            <button type="submit" class="st-royal-btn group w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-semibold text-xs text-[#F8FAFC] uppercase tracking-wider focus:outline-none focus:ring-2 focus:ring-[#60A5FA]/60">
                                <span>{{ __('Email Password Reset Link') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        <p class="text-center text-xs text-[#94A3B8] pt-1.5">
                            Remember your credentials?
                            <a href="{{ route('login') }}" data-auth-switch="login" class="text-[#60A5FA] hover:text-[#93C5FD] font-semibold hover:underline transition">
                                Back to Sign In
                            </a>
                        </p>
                    </form>
                </div>
            @endif
        </div>

        <!-- 2 iOS Frosted Dark Glass Corner Triangles (Tightly Aligned Inside Bounding Box, ~9px Parallel Gap) -->
        <div id="stShardTL" class="tab tab-tl" aria-hidden="true">
            <div class="tab-backdrop">
                <div class="glass-refract-layer">
                    <div class="glass-refract-stage" data-refract-stage="tl">
                        <div class="glass-refract-blur">
                            @include('auth._auth_ribbons_svg', ['uid' => 'tl'])
                        </div>
                    </div>
                </div>
                <div class="glass-tint-surface"></div>
            </div>
            <div class="tab-energy"></div>
            <svg viewBox="0 0 64 64" fill="none">
                <path d="M12 0.5 L50 0.5 Q60 0.5 53 7.5 L7.5 53 Q0.5 60 0.5 50 L0.5 12 Q0.5 0.5 12 0.5 Z"
                      fill="none" stroke="rgba(255, 255, 255, 0.24)" stroke-width="1"/>
                <path class="tab-stroke-glow" d="M12 0.5 L50 0.5 Q60 0.5 53 7.5 L7.5 53 Q0.5 60 0.5 50 L0.5 12 Q0.5 0.5 12 0.5 Z"
                      fill="none" stroke="#E7F7FF" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
        </div>

        <div id="stShardBR" class="tab tab-br" aria-hidden="true">
            <div class="tab-backdrop">
                <div class="glass-refract-layer">
                    <div class="glass-refract-stage" data-refract-stage="br">
                        <div class="glass-refract-blur">
                            @include('auth._auth_ribbons_svg', ['uid' => 'br'])
                        </div>
                    </div>
                </div>
                <div class="glass-tint-surface"></div>
            </div>
            <div class="tab-energy"></div>
            <svg viewBox="0 0 64 64" fill="none">
                <path d="M52 63.5 L14 63.5 Q4 63.5 11 56.5 L56.5 11 Q63.5 4 63.5 14 L63.5 52 Q63.5 63.5 52 63.5 Z"
                      fill="none" stroke="rgba(255, 255, 255, 0.24)" stroke-width="1"/>
                <path class="tab-stroke-glow" d="M52 63.5 L14 63.5 Q4 63.5 11 56.5 L56.5 11 Q63.5 4 63.5 14 L63.5 52 Q63.5 63.5 52 63.5 Z"
                      fill="none" stroke="#E7F7FF" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
        </div>
        </div>
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', () => {
    const EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';
    const SPRING_EASE = 'cubic-bezier(0.34, 1.38, 0.64, 1)';
    const stage = document.getElementById('stGlassStage');
    const shakeWrap = document.getElementById('stShockShakeWrap');
    const card3D = document.getElementById('stCard3D');
    const rimBase = document.getElementById('stRimBase');
    const rimLight = document.getElementById('stRimLight');
    const mainSvg = document.getElementById('mainCardSvg');
    const mainBeamGlow = document.getElementById('mainBeamGlow');
    const mainBeamCore = document.getElementById('mainBeamCore');
    const glassPanel = document.getElementById('stGlassPanel');
    const glassNoise = document.getElementById('stGlassNoise');
    const cursorGlow = document.getElementById('stCursorGlow');
    const formContent = document.getElementById('stFormContent');
    const shardTL = document.getElementById('stShardTL');
    const shardBR = document.getElementById('stShardBR');
    const centerFlash = document.getElementById('stCenterFlash');
    const energySeam = document.getElementById('stEnergySeam');
    const shockwave1 = document.getElementById('shockwave-ring-1');
    const shockwaveCore = document.getElementById('shockwave-ring-1-core');
    const shockwave2 = document.getElementById('shockwave-ring-2');

    if (!stage || !card3D || !rimBase || !rimLight || !mainSvg || !glassPanel || !formContent || !shardTL || !shardBR) return;

    const ROUTES = {
        login: @json(route('login')),
        register: @json(Route::has('register') ? route('register') : route('login')),
        forgot: @json(Route::has('password.request') ? route('password.request') : route('login')),
    };

    const PANELS = {
        login: document.getElementById('stPanelLogin'),
        register: document.getElementById('stPanelRegister'),
        forgot: document.getElementById('stPanelForgot'),
    };

    const isCoarsePointer = window.matchMedia('(pointer: coarse)').matches;
    const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let currentMode = stage.dataset.initialMode || 'login';
    let isBusy = false;
    let activeInput = null;
    let pointerInsideProximity = false;

    const wait = (ms) => new Promise((r) => setTimeout(r, ms));

    // =========================================================================
    // 1. Rounded SVG Chamfer Path Generator & mask-image + Rim Clip Sync (Chromium Safe)
    // =========================================================================
    function buildSmokedGlassPath(w, h, r = 20, cut = 73, t = 16, pad = 0) {
        const x0 = pad, y0 = pad, x1 = w - pad, y1 = h - pad;
        const cutAdj = cut + pad * (Math.SQRT2 - 2);
        const rEff = Math.max(4, r - pad);
        const d = t * 0.7071;
        return [
            `M ${x0 + cutAdj + t} ${y0}`,
            `L ${x1 - rEff} ${y0}`,
            `Q ${x1} ${y0} ${x1} ${y0 + rEff}`,
            `L ${x1} ${y1 - cutAdj - t}`,
            `Q ${x1} ${y1 - cutAdj} ${x1 - d} ${y1 - cutAdj + d}`,
            `L ${x1 - cutAdj + d} ${y1 - d}`,
            `Q ${x1 - cutAdj} ${y1} ${x1 - cutAdj - t} ${y1}`,
            `L ${x0 + rEff} ${y1}`,
            `Q ${x0} ${y1} ${x0} ${y1 - rEff}`,
            `L ${x0} ${y0 + cutAdj + t}`,
            `Q ${x0} ${y0 + cutAdj} ${x0 + d} ${y0 + cutAdj - d}`,
            `L ${x0 + cutAdj - d} ${y0 + d}`,
            `Q ${x0 + cutAdj} ${y0} ${x0 + cutAdj + t} ${y0} Z`
        ].join(' ');
    }

    function syncCardShapeGeometry() {
        const w = card3D.offsetWidth;
        const h = card3D.offsetHeight;
        if (!w || !h) return;

        const rimThickness = 1;
        const outerD = buildSmokedGlassPath(w, h, 20, 73, 16, 0);
        const holeD = buildSmokedGlassPath(w, h, 20, 73, 16, rimThickness);
        const lightHoleD = buildSmokedGlassPath(w, h, 20, 73, 16, 1.5);
        const beamD = buildSmokedGlassPath(w, h, 20, 73, 16, 0.5);

        const glassW = w - rimThickness * 2;
        const glassH = h - rimThickness * 2;
        const glassLocalD = buildSmokedGlassPath(
            glassW,
            glassH,
            20 - rimThickness,
            73 + rimThickness * (Math.SQRT2 - 2),
            16,
            0
        );

        // Use clip-path: path(...) cleanly on outer wrappers (NO mask-image alongside backdrop-filter!)
        const cardClipPath = `path("${glassLocalD}")`;
        [glassPanel, glassNoise, cursorGlow].forEach((el) => {
            if (!el) return;
            el.style.webkitMaskImage = '';
            el.style.maskImage = '';
            el.style.clipPath = cardClipPath;
        });

        rimBase.style.clipPath = `path(evenodd, "${outerD} ${holeD}")`;
        rimLight.style.clipPath = `path(evenodd, "${outerD} ${lightHoleD}")`;

        mainSvg.setAttribute('viewBox', `0 0 ${w} ${h}`);
        mainBeamGlow.setAttribute('d', beamD);
        mainBeamCore.setAttribute('d', beamD);

        syncRefractionOffsets();
    }

    function syncRefractionOffsets() {
        const sr = stage.getBoundingClientRect();
        const cw = card3D.offsetWidth;
        const ch = card3D.offsetHeight;
        const cardStage = glassPanel.querySelector('[data-refract-stage="card"]');
        const tlStage = shardTL.querySelector('[data-refract-stage="tl"]');
        const brStage = shardBR.querySelector('[data-refract-stage="br"]');
        if (cardStage) {
            cardStage.style.left = `${-(sr.left + 1)}px`;
            cardStage.style.top = `${-(sr.top + 1)}px`;
        }
        if (tlStage) {
            tlStage.style.left = `${-sr.left}px`;
            tlStage.style.top = `${-sr.top}px`;
        }
        if (brStage) {
            brStage.style.left = `${-(sr.left + cw - 64)}px`;
            brStage.style.top = `${-(sr.top + ch - 64)}px`;
        }
    }

    window.addEventListener('resize', syncRefractionOffsets, { passive: true });
    window.addEventListener('scroll', syncRefractionOffsets, { passive: true });

    const shapeObserver = new ResizeObserver(syncCardShapeGeometry);
    shapeObserver.observe(card3D);
    syncCardShapeGeometry();

    // =========================================================================
    // 2. Super-Supple Global 60fps 3D Tilt (±11deg, ±7px, ease=0.085) + Cursor Spotlight
    // =========================================================================
    let tx = 0, ty = 0, cx = 0, cy = 0, vx = 0, vy = 0; // rotateX, rotateY & spring velocity
    let tShiftX = 0, tShiftY = 0, cShiftX = 0, cShiftY = 0; // ±7px subtle card follow
    let mx = 0, my = 0, smx = 0, smy = 0, near = 0.25, snear = 0.25;

    function focusSpotlightAtElement(el) {
        if (!el) return;
        const r = stage.getBoundingClientRect();
        const elRect = el.getBoundingClientRect();
        mx = (elRect.left + elRect.width * 0.45) - r.left;
        my = (elRect.top + elRect.height * 0.5) - r.top;
        near = 0.72;
    }

    if (!isReducedMotion && !isCoarsePointer) {
        const initialRect = stage.getBoundingClientRect();
        mx = smx = initialRect.width * 0.5;
        my = smy = initialRect.height * 0.35;

        window.addEventListener('mousemove', (e) => {
            if (isBusy) {
                tx = 0;
                ty = 0;
                tShiftX = 0;
                tShiftY = 0;
                near = 0.25;
                return;
            }
            const r = stage.getBoundingClientRect();
            const centerX = r.left + r.width / 2;
            const centerY = r.top + r.height / 2;
            const proximityRadius = 220;

            const distEdge = Math.max(
                0,
                r.left - e.clientX,
                e.clientX - r.right,
                r.top - e.clientY,
                e.clientY - r.bottom
            );
            const inProximity = distEdge <= proximityRadius;
            pointerInsideProximity = inProximity;

            if (inProximity) {
                const dx = Math.max(-1, Math.min(1, (e.clientX - centerX) / (r.width / 2 + proximityRadius * 0.35)));
                const dy = Math.max(-1, Math.min(1, (e.clientY - centerY) / (r.height / 2 + proximityRadius * 0.35)));
                const falloff = 1 - Math.min(distEdge / proximityRadius, 1);
                const strength = 0.42 + 0.58 * falloff;

                ty = dx * 11 * strength;        // ±11deg rotateY
                tx = -dy * 11 * strength;       // ±11deg rotateX
                tShiftX = dx * 7 * strength;    // ±7px horizontal follow
                tShiftY = dy * 7 * strength;    // ±7px vertical follow

                mx = e.clientX - r.left;
                my = e.clientY - r.top;
                near = 0.25 + 0.75 * falloff;
            } else {
                tx = 0;
                ty = 0;
                tShiftX = 0;
                tShiftY = 0;
                if (activeInput) {
                    focusSpotlightAtElement(activeInput);
                } else {
                    near = 0.25;
                }
            }
        }, { passive: true });

        const resetPointer = () => {
            pointerInsideProximity = false;
            tx = 0;
            ty = 0;
            tShiftX = 0;
            tShiftY = 0;
            if (activeInput) {
                focusSpotlightAtElement(activeInput);
            } else {
                near = 0.25;
            }
        };
        window.addEventListener('mouseleave', resetPointer);
        document.addEventListener('mouseleave', resetPointer);

        const ease = 0.085;
        let lastRx = 999, lastRy = 999, lastTx = 999, lastTy = 999;
        let lastMx = -1, lastMy = -1, lastNear = -1;

        (function loop() {
            // Spring-inertia physics with smooth ease=0.085 response
            vx += (tx - cx) * ease; vx *= 0.78; cx += vx;
            vy += (ty - cy) * ease; vy *= 0.78; cy += vy;
            cShiftX += (tShiftX - cShiftX) * ease;
            cShiftY += (tShiftY - cShiftY) * ease;
            smx += (mx - smx) * 0.16;
            smy += (my - smy) * 0.16;
            snear += (near - snear) * 0.12;

            const tiltChanged =
                Math.abs(cx - lastRx) > 0.01 ||
                Math.abs(cy - lastRy) > 0.01 ||
                Math.abs(cShiftX - lastTx) > 0.01 ||
                Math.abs(cShiftY - lastTy) > 0.01;

            if (tiltChanged) {
                lastRx = cx;
                lastRy = cy;
                lastTx = cShiftX;
                lastTy = cShiftY;

                const rxStr = cx.toFixed(2);
                const ryStr = cy.toFixed(2);
                const txStr = cShiftX.toFixed(2);
                const tyStr = cShiftY.toFixed(2);

                card3D.style.transform = `translate3d(${txStr}px, ${tyStr}px, 0px) rotateX(${rxStr}deg) rotateY(${ryStr}deg)`;
                stage.style.setProperty('--rx', `${rxStr}deg`);
                stage.style.setProperty('--ry', `${ryStr}deg`);
                stage.style.setProperty('--tx', `${txStr}px`);
                stage.style.setProperty('--ty', `${tyStr}px`);
                stage.style.setProperty('--sheen-x', `${(50 - cy * 3.2).toFixed(2)}%`);
                stage.style.setProperty('--sheen-y', `${(50 + cx * 3.2).toFixed(2)}%`);
                stage.style.setProperty('--parallax-x', `${(cy * -0.42).toFixed(2)}px`);
                stage.style.setProperty('--parallax-y', `${(cx * 0.42).toFixed(2)}px`);
            }

            const lightChanged =
                Math.abs(smx - lastMx) > 0.01 ||
                Math.abs(smy - lastMy) > 0.01 ||
                Math.abs(snear - lastNear) > 0.01;

            if (lightChanged) {
                lastMx = smx;
                lastMy = smy;
                lastNear = snear;

                stage.style.setProperty('--mx', `${smx.toFixed(2)}px`);
                stage.style.setProperty('--my', `${smy.toFixed(2)}px`);
                stage.style.setProperty('--near', snear.toFixed(2));
            }

            requestAnimationFrame(loop);
        })();
    }

    // Input Focus Shimmer Sweep + Glass Light Attraction
    formContent.querySelectorAll('.st-input-control').forEach((input) => {
        const attractLight = () => {
            activeInput = input;
            focusSpotlightAtElement(input);
        };

        input.addEventListener('focus', () => {
            const box = input.closest('.st-input-box');
            if (box) {
                box.classList.remove('is-sweeping');
                void box.offsetWidth;
                box.classList.add('is-sweeping');
            }
            attractLight();
        });

        input.addEventListener('input', () => {
            if (!pointerInsideProximity) {
                attractLight();
            }
        });

        input.addEventListener('blur', () => {
            if (activeInput === input) activeInput = null;
            setTimeout(() => {
                if (!activeInput && !pointerInsideProximity) {
                    near = 0.25;
                }
            }, 60);
        });
    });

    // =========================================================================
    // 3. Exact Height-Locked 88px Shards Collision + Volumetric Shockwaves (1150ms)
    // =========================================================================
    function lockCardDimensions() {
        const lockedH = card3D.offsetHeight;
        const lockedStr = `${lockedH}px`;
        stage.style.minHeight = lockedStr;
        if (shakeWrap) shakeWrap.style.minHeight = lockedStr;
        card3D.style.minHeight = lockedStr;
        card3D.style.height = lockedStr;
        return lockedH;
    }

    function unlockCardDimensions() {
        stage.style.minHeight = '';
        if (shakeWrap) shakeWrap.style.minHeight = '';
        card3D.style.minHeight = '';
        card3D.style.height = 'auto';
        card3D.style.transition = '';
    }

    function cancelTransitionAnimations() {
        [shardTL, shardBR, centerFlash, energySeam, shockwave1, shockwaveCore, shockwave2].forEach((el) =>
            el?.getAnimations().forEach((a) => a.cancel())
        );
    }

    function computeShardTravel() {
        const panelRect = card3D.getBoundingClientRect();
        const cardCx = panelRect.left + panelRect.width / 2;
        const cardCy = panelRect.top + panelRect.height / 2;
        const tlRect = shardTL.getBoundingClientRect();
        const brRect = shardBR.getBoundingClientRect();
        // Scale 1.375 (64 * 1.375 = 88px); +/-1.7px diagonal closure produces an exact 2px #E7F7FF diagonal gap
        return {
            tlX: cardCx - (tlRect.left + tlRect.width / 2) + 1.7,
            tlY: cardCy - (tlRect.top + tlRect.height / 2) + 1.7,
            brX: cardCx - (brRect.left + brRect.width / 2) - 1.7,
            brY: cardCy - (brRect.top + brRect.height / 2) - 1.7,
        };
    }

    function triggerCollisionImpact(d, shockwaveDuration = 560) {
        // 1) Damped Spring Recoil on Card Wrapper (520ms elastic micro-bounce)
        if (shakeWrap) {
            shakeWrap.classList.remove('is-impact-shaking');
            void shakeWrap.offsetWidth;
            shakeWrap.classList.add('is-impact-shaking');
            setTimeout(() => shakeWrap.classList.remove('is-impact-shaking'), 540);
        }

        // 2) Central 2px Glowing Diagonal Energy Seam (#E7F7FF)
        if (energySeam) {
            energySeam.animate(
                [
                    { transform: 'translate(-50%, -50%) rotate(-45deg) scaleX(0.45)', opacity: 0 },
                    { transform: 'translate(-50%, -50%) rotate(-45deg) scaleX(1.0)', opacity: 0.85, offset: 0.24 },
                    { transform: 'translate(-50%, -50%) rotate(-45deg) scaleX(0.92)', opacity: 0.55, offset: 0.65 },
                    { transform: 'translate(-50%, -50%) rotate(-45deg) scaleX(0.5)', opacity: 0 },
                ],
                { duration: Math.min(440, shockwaveDuration), easing: EASE, fill: 'forwards' }
            );
        }

        // 3) Soft Central Radial Light Bloom Across Smoked Glass
        if (centerFlash) {
            centerFlash.animate(
                [
                    { transform: 'translate(-50%, -50%) scale(0.4)', opacity: 0 },
                    { transform: 'translate(-50%, -50%) scale(0.85)', opacity: 0.60, offset: 0.22 },
                    { transform: 'translate(-50%, -50%) scale(1.28)', opacity: 0.28, offset: 0.60 },
                    { transform: 'translate(-50%, -50%) scale(1.65)', opacity: 0 },
                ],
                { duration: shockwaveDuration, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' }
            );
        }

        // 4) Soft Jelly Bounce on Unified Central Box (scale 0.92 -> 1.11 -> 0.97 -> 1.02 -> 1 relative to 1.375x, 380ms)
        const baseScale = 1.375;
        shardTL.animate(
            [
                { transform: `translate(${d.tlX}px, ${d.tlY}px) rotate(0deg) scale(${(baseScale * 0.92).toFixed(4)})` },
                { transform: `translate(${d.tlX}px, ${d.tlY}px) rotate(0deg) scale(${(baseScale * 1.11).toFixed(4)})`, offset: 0.28 },
                { transform: `translate(${d.tlX}px, ${d.tlY}px) rotate(0deg) scale(${(baseScale * 0.97).toFixed(4)})`, offset: 0.56 },
                { transform: `translate(${d.tlX}px, ${d.tlY}px) rotate(0deg) scale(${(baseScale * 1.02).toFixed(4)})`, offset: 0.78 },
                { transform: `translate(${d.tlX}px, ${d.tlY}px) rotate(0deg) scale(${baseScale})` },
            ],
            { duration: 380, easing: EASE, fill: 'forwards' }
        );
        shardBR.animate(
            [
                { transform: `translate(${d.brX}px, ${d.brY}px) rotate(0deg) scale(${(baseScale * 0.92).toFixed(4)})` },
                { transform: `translate(${d.brX}px, ${d.brY}px) rotate(0deg) scale(${(baseScale * 1.11).toFixed(4)})`, offset: 0.28 },
                { transform: `translate(${d.brX}px, ${d.brY}px) rotate(0deg) scale(${(baseScale * 0.97).toFixed(4)})`, offset: 0.56 },
                { transform: `translate(${d.brX}px, ${d.brY}px) rotate(0deg) scale(${(baseScale * 1.02).toFixed(4)})`, offset: 0.78 },
                { transform: `translate(${d.brX}px, ${d.brY}px) rotate(0deg) scale(${baseScale})` },
            ],
            { duration: 380, easing: EASE, fill: 'forwards' }
        );

        // 5) Soft Liquid Halo Rings (radial-gradient mist: scale 0.55 -> 3.6, opacity 0 -> 0.78 -> 0.35 -> 0 over 560ms)
        const haloDuration = Math.max(560, shockwaveDuration);
        const ring1Keyframes = [
            { transform: 'translate(-50%, -50%) scale(0.55)', opacity: 0 },
            { transform: 'translate(-50%, -50%) scale(1.48)', opacity: 0.78, offset: 0.22 },
            { transform: 'translate(-50%, -50%) scale(2.68)', opacity: 0.35, offset: 0.60 },
            { transform: 'translate(-50%, -50%) scale(3.6)', opacity: 0 },
        ];
        const ring1Timing = { duration: haloDuration, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' };

        if (shockwave1) shockwave1.animate(ring1Keyframes, ring1Timing);
        if (shockwaveCore) {
            shockwaveCore.animate(
                [
                    { transform: 'translate(-50%, -50%) scale(0.55)', opacity: 0 },
                    { transform: 'translate(-50%, -50%) scale(1.48)', opacity: 0.55, offset: 0.22 },
                    { transform: 'translate(-50%, -50%) scale(2.68)', opacity: 0.22, offset: 0.60 },
                    { transform: 'translate(-50%, -50%) scale(3.6)', opacity: 0 },
                ],
                ring1Timing
            );
        }
        if (shockwave2) {
            const ring2Delay = 100;
            shockwave2.animate(
                [
                    { transform: 'translate(-50%, -50%) scale(0.55)', opacity: 0 },
                    { transform: 'translate(-50%, -50%) scale(1.52)', opacity: 0.64, offset: 0.22 },
                    { transform: 'translate(-50%, -50%) scale(2.74)', opacity: 0.28, offset: 0.60 },
                    { transform: 'translate(-50%, -50%) scale(3.6)', opacity: 0 },
                ],
                { duration: Math.max(460, haloDuration - ring2Delay), delay: ring2Delay, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' }
            );
        }

        // 6) Gentle Outer Card Border Glow When Liquid Halo Reaches Rim
        setTimeout(() => {
            card3D.classList.add('is-border-surging');
            setTimeout(() => card3D.classList.remove('is-border-surging'), 320);
        }, 120);
    }

    async function shardsCollideAndExplode() {
        cancelTransitionAnimations();
        lockCardDimensions();
        formContent.classList.add('is-leaving');

        // 0ms -> 140ms: Form content fades & hides cleanly without altering locked card height
        await wait(140);

        // 140ms -> 500ms (360ms spring overshoot): Both corner shards swing smoothly to center
        const d = computeShardTravel();
        shardTL.classList.add('is-energized');
        shardBR.classList.add('is-energized');

        const glideInOpts = { duration: 360, easing: SPRING_EASE, fill: 'forwards' };
        const tlIn = shardTL.animate(
            [
                { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
                { transform: `translate(${d.tlX}px, ${d.tlY}px) rotate(0deg) scale(1.375)` },
            ],
            glideInOpts
        );
        const brIn = shardBR.animate(
            [
                { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
                { transform: `translate(${d.brX}px, ${d.brY}px) rotate(0deg) scale(1.375)` },
            ],
            glideInOpts
        );

        await Promise.all([tlIn.finished.catch(() => {}), brIn.finished.catch(() => {})]);

        // 500ms: COLLISION! Trigger damped spring + jelly bounce + 560ms soft liquid halos
        triggerCollisionImpact(d, 560);

        // Let liquid halo bloom smoothly before shards swing back out
        await wait(440);
        return d;
    }

    async function shardsReturnToCorners(deltas, nextMode) {
        const isSubmitting = nextMode === 'SUBMITTING';

        if (!isSubmitting && nextMode && nextMode !== currentMode) {
            currentMode = nextMode;
            Object.entries(PANELS).forEach(([key, panel]) => {
                if (panel) panel.classList.toggle('hidden', key !== nextMode);
            });
            if (window.history?.replaceState && ROUTES[nextMode]) {
                window.history.replaceState({}, '', ROUTES[nextMode]);
            }

            const prevH = card3D.offsetHeight;
            card3D.style.minHeight = '';
            card3D.style.height = 'auto';
            const targetH = card3D.offsetHeight;
            card3D.style.height = `${prevH}px`;
            void card3D.offsetWidth;
            card3D.style.transition = 'height 260ms cubic-bezier(0.22, 1, 0.36, 1)';
            card3D.style.height = `${targetH}px`;
        }

        // Spring overshoot opening back to corners (360ms)
        shardTL.classList.remove('is-energized');
        shardBR.classList.remove('is-energized');

        const returnOpts = { duration: 360, easing: SPRING_EASE, fill: 'forwards' };
        const tlOut = shardTL.animate(
            [
                { transform: `translate(${deltas.tlX}px, ${deltas.tlY}px) rotate(0deg) scale(1.375)` },
                { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
            ],
            returnOpts
        );
        const brOut = shardBR.animate(
            [
                { transform: `translate(${deltas.brX}px, ${deltas.brY}px) rotate(0deg) scale(1.375)` },
                { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
            ],
            returnOpts
        );

        if (!isSubmitting) {
            await wait(140);
            formContent.classList.remove('is-leaving');
        }

        await Promise.all([tlOut.finished.catch(() => {}), brOut.finished.catch(() => {})]);

        // 1050ms -> 1150ms (100ms): Let outer Ring 2 finish clearing card perimeter before redirect / unlock
        await wait(100);

        if (!isSubmitting) {
            cancelTransitionAnimations();
            unlockCardDimensions();
            syncCardShapeGeometry();
        }
    }

    async function switchMode(targetMode, e) {
        if (e) e.preventDefault();
        if (isBusy || targetMode === currentMode || !PANELS[targetMode]) return;

        isBusy = true;
        tx = 0;
        ty = 0;
        tShiftX = 0;
        tShiftY = 0;
        near = 0.25;

        if (isReducedMotion) {
            formContent.classList.add('is-leaving');
            await wait(140);
            currentMode = targetMode;
            Object.entries(PANELS).forEach(([key, panel]) => panel?.classList.toggle('hidden', key !== targetMode));
            if (window.history?.replaceState && ROUTES[targetMode]) window.history.replaceState({}, '', ROUTES[targetMode]);
            formContent.classList.remove('is-leaving');
            syncCardShapeGeometry();
            isBusy = false;
            return;
        }

        const deltas = await shardsCollideAndExplode();
        await shardsReturnToCorners(deltas, targetMode);
        isBusy = false;
    }

    document.querySelectorAll('[data-auth-switch]').forEach((link) => {
        link.addEventListener('click', (e) => {
            switchMode(link.getAttribute('data-auth-switch'), e);
        });
    });

    document.querySelectorAll('[data-toggle-pwd]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.getAttribute('data-toggle-pwd'));
            if (!target) return;
            target.type = target.type === 'password' ? 'text' : 'password';
        });
    });

    function shakeBox(inputEl) {
        const box = inputEl?.closest('.st-input-box');
        if (!box) return;
        box.classList.add('has-error');
        box.classList.remove('is-shaking');
        void box.offsetWidth;
        box.classList.add('is-shaking');
        setTimeout(() => box.classList.remove('is-shaking'), 340);
    }

    function resetErrors(panelEl) {
        panelEl?.querySelectorAll('.st-input-box').forEach((el) => el.classList.remove('has-error', 'is-shaking'));
        panelEl?.querySelectorAll('p[id$="Err"]').forEach((p) => { p.textContent = ''; p.classList.add('hidden'); });
        panelEl?.querySelectorAll('[id$="BannerErr"]').forEach((b) => { b.textContent = ''; b.classList.add('hidden'); });
        const okBox = document.getElementById('stForgotStatusOk');
        if (okBox) { okBox.textContent = ''; okBox.classList.add('hidden'); }
    }

    async function recoverFromAuthError(deltas, modeKey, submitBtn, errors) {
        if (deltas) {
            shardTL.classList.remove('is-energized');
            shardBR.classList.remove('is-energized');

            const returnOpts = { duration: 360, easing: SPRING_EASE, fill: 'forwards' };
            const tlOut = shardTL.animate(
                [
                    { transform: `translate(${deltas.tlX}px, ${deltas.tlY}px) rotate(0deg) scale(1.375)` },
                    { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
                ],
                returnOpts
            );
            const brOut = shardBR.animate(
                [
                    { transform: `translate(${deltas.brX}px, ${deltas.brY}px) rotate(0deg) scale(1.375)` },
                    { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
                ],
                returnOpts
            );

            await wait(80);
            formContent.classList.remove('is-leaving--fast');
            await Promise.all([tlOut.finished.catch(() => {}), brOut.finished.catch(() => {})]);
        } else {
            formContent.classList.remove('is-leaving--fast');
        }

        cancelTransitionAnimations();
        unlockCardDimensions();
        syncCardShapeGeometry();

        if (submitBtn) submitBtn.disabled = false;
        isBusy = false;

        if (!errors || typeof errors !== 'object') return;

        const fieldMap = modeKey === 'register'
            ? { name: ['reg_name', 'stRegNameErr'], email: ['reg_email', 'stRegEmailErr'], password: ['reg_password', 'stRegPasswordErr'] }
            : { email: ['email', 'stLoginEmailErr'], password: ['password', 'stLoginPasswordErr'] };

        let focused = false;
        Object.entries(errors).forEach(([field, messages]) => {
            const msg = Array.isArray(messages) ? messages[0] : String(messages);
            const mapped = fieldMap[field];
            if (mapped) {
                const inputEl = document.getElementById(mapped[0]);
                const errEl = document.getElementById(mapped[1]);
                if (inputEl) {
                    shakeBox(inputEl);
                    if (!focused) {
                        inputEl.focus();
                        focused = true;
                    }
                }
                if (errEl && msg) {
                    errEl.textContent = msg;
                    errEl.classList.remove('hidden');
                }
            } else if (modeKey === 'login') {
                const banner = document.getElementById('stLoginBannerErr');
                if (banner && msg) {
                    banner.textContent = msg;
                    banner.classList.remove('hidden');
                }
            }
        });
    }

    async function handleFormSubmit(e, form, modeKey) {
        e.preventDefault();
        if (isBusy) return;

        const panel = PANELS[modeKey];
        resetErrors(panel);

        const firstBad = Array.from(form.elements).find((el) => el.willValidate && !el.checkValidity());
        if (firstBad) {
            shakeBox(firstBad);
            firstBad.focus();
            const map = {
                email: 'stLoginEmailErr',
                password: 'stLoginPasswordErr',
                reg_name: 'stRegNameErr',
                reg_email: 'stRegEmailErr',
                reg_password: 'stRegPasswordErr',
                forgot_email: 'stForgotEmailErr',
            };
            const p = document.getElementById(map[firstBad.id]);
            if (p) {
                p.textContent = firstBad.validationMessage || 'Please complete this field.';
                p.classList.remove('hidden');
            }
            return;
        }

        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        isBusy = true;

        if (isReducedMotion) {
            HTMLFormElement.prototype.submit.call(form);
            return;
        }

        tx = 0;
        ty = 0;
        tShiftX = 0;
        tShiftY = 0;
        near = 0.25;

        // Forgot-password uses status flash redirect back to same view -> animate then submit once
        if (modeKey === 'forgot') {
            cancelTransitionAnimations();
            lockCardDimensions();
            formContent.classList.add('is-leaving--fast');
            await wait(110);
            const d = computeShardTravel();
            shardTL.classList.add('is-energized');
            shardBR.classList.add('is-energized');
            const glideOpts = { duration: 340, easing: SPRING_EASE, fill: 'forwards' };
            const tlIn = shardTL.animate([{ transform: 'translate(0px, 0px) rotate(0deg) scale(1)' }, { transform: `translate(${d.tlX}px, ${d.tlY}px) rotate(0deg) scale(1.375)` }], glideOpts);
            const brIn = shardBR.animate([{ transform: 'translate(0px, 0px) rotate(0deg) scale(1)' }, { transform: `translate(${d.brX}px, ${d.brY}px) rotate(0deg) scale(1.375)` }], glideOpts);
            await Promise.all([tlIn.finished.catch(() => {}), brIn.finished.catch(() => {})]);
            triggerCollisionImpact(d, 560);
            await wait(560);
            HTMLFormElement.prototype.submit.call(form);
            return;
        }

        // Parallel Execution at 0ms: Process B (POST Login/Register fetch) + Process A (Spring Overshoot + 560ms Soft Liquid Halo)
        const fetchPromise = fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new FormData(form),
            credentials: 'same-origin',
            redirect: 'follow',
        }).then(async (res) => {
            let data = null;
            const ct = res.headers.get('content-type') || '';
            if (ct.includes('application/json')) {
                data = await res.json().catch(() => null);
            }
            return { ok: true, res, data };
        }).catch((err) => ({ ok: false, err }));

        let deltas = null;
        const animPromise = (async () => {
            cancelTransitionAnimations();
            lockCardDimensions();
            formContent.classList.add('is-leaving--fast');

            // 0ms -> 110ms (fade completes smoothly over 0ms-150ms while card height remains locked)
            await wait(110);

            // 110ms -> 450ms (340ms spring overshoot): corner shards swing smoothly into center
            deltas = computeShardTravel();
            shardTL.classList.add('is-energized');
            shardBR.classList.add('is-energized');

            const glideOpts = { duration: 340, easing: SPRING_EASE, fill: 'forwards' };
            const tlIn = shardTL.animate(
                [
                    { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
                    { transform: `translate(${deltas.tlX}px, ${deltas.tlY}px) rotate(0deg) scale(1.375)` },
                ],
                glideOpts
            );
            const brIn = shardBR.animate(
                [
                    { transform: 'translate(0px, 0px) rotate(0deg) scale(1)' },
                    { transform: `translate(${deltas.brX}px, ${deltas.brY}px) rotate(0deg) scale(1.375)` },
                ],
                glideOpts
            );

            await Promise.all([tlIn.finished.catch(() => {}), brIn.finished.catch(() => {})]);

            // 450ms: COLLISION! Trigger damped spring + jelly bounce + 560ms radial-gradient Liquid Halos (450ms -> 1010ms)
            triggerCollisionImpact(deltas, 560);
            await wait(560);
        })();

        const [, fetchResult] = await Promise.all([animPromise, fetchPromise]);

        if (fetchResult.ok) {
            const { res, data } = fetchResult;
            const authUrls = ['/login', '/register', '/forgot-password'];
            const onAuthUrl = res.url && authUrls.some((u) => res.url.includes(u));

            if ((res.redirected && !onAuthUrl) || (res.ok && res.url && !onAuthUrl)) {
                window.location.replace(res.url);
                return;
            }

            if (res.status === 422 && data && data.errors) {
                await recoverFromAuthError(deltas, modeKey, submitBtn, data.errors);
                return;
            }

            if (onAuthUrl) {
                await recoverFromAuthError(deltas, modeKey, submitBtn, {
                    email: ['These credentials do not match our records.'],
                });
                return;
            }
        }

        // Fallback (e.g. expired CSRF 419 or transient network anomaly): submit natively cleanly
        HTMLFormElement.prototype.submit.call(form);
    }

    document.getElementById('stLoginForm')?.addEventListener('submit', (e) => {
        handleFormSubmit(e, e.currentTarget, 'login');
    });
    document.getElementById('stRegisterForm')?.addEventListener('submit', (e) => {
        handleFormSubmit(e, e.currentTarget, 'register');
    });
    document.getElementById('stForgotForm')?.addEventListener('submit', (e) => {
        handleFormSubmit(e, e.currentTarget, 'forgot');
    });
});
</script>
@endonce
