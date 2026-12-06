@php
    $mode = ($initialMode ?? 'login') === 'register' ? 'register' : 'login';
@endphp

<div id="stAuthCardWrap" class="st-v3-card-wrap" data-initial-mode="{{ $mode }}">
    <!-- Corner Glass Tab / Flying Shard: Top-Left -->
    <div id="stShardTL" class="st-corner-shard tl" aria-hidden="true">
        <svg class="st-shard-glass" viewBox="0 0 46 46" fill="none">
            <path d="M12 3 L41 3 Q43 3 40 6 L6 40 Q3 43 3 41 L3 12 Q3 3 12 3 Z"
                  fill="rgba(60, 72, 133, 0.36)" stroke="rgba(147, 175, 237, 0.42)" stroke-width="1.2"/>
        </svg>
        <svg class="st-shard-solid" viewBox="0 0 46 46" fill="none">
            <defs>
                <linearGradient id="stShardGradTL" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#93AFED"/>
                    <stop offset="45%" stop-color="#4E8AFF"/>
                    <stop offset="100%" stop-color="#2563EB"/>
                </linearGradient>
            </defs>
            <path d="M13 3 L37 3 Q41.5 3 38.2 6.3 L6.3 38.2 Q3 41.5 3 37 L3 13 Q3 3 13 3 Z"
                  fill="url(#stShardGradTL)" stroke="#93AFED" stroke-width="1"/>
        </svg>
    </div>

    <!-- Corner Glass Tab / Flying Shard: Bottom-Right (slightly brighter glass highlight) -->
    <div id="stShardBR" class="st-corner-shard br" aria-hidden="true">
        <svg class="st-shard-glass" viewBox="0 0 46 46" fill="none">
            <path d="M34 43 L5 43 Q3 43 6 40 L40 6 Q43 3 43 5 L43 34 Q43 43 34 43 Z"
                  fill="rgba(78, 138, 255, 0.24)" stroke="rgba(147, 175, 237, 0.62)" stroke-width="1.2"/>
        </svg>
        <svg class="st-shard-solid" viewBox="0 0 46 46" fill="none">
            <defs>
                <linearGradient id="stShardGradBR" x1="100%" y1="100%" x2="0%" y2="0%">
                    <stop offset="0%" stop-color="#93AFED"/>
                    <stop offset="45%" stop-color="#4E8AFF"/>
                    <stop offset="100%" stop-color="#2563EB"/>
                </linearGradient>
            </defs>
            <path d="M33 43 L9 43 Q4.5 43 7.8 39.7 L39.7 7.8 Q43 4.5 43 9 L43 33 Q43 43 33 43 Z"
                  fill="url(#stShardGradBR)" stroke="#93AFED" stroke-width="1"/>
        </svg>
    </div>

    <!-- Center Merged Rounded Square + Concentric Pulse Rings + Mist -->
    <div id="stLoaderHub" class="st-loader-hub" aria-hidden="true">
        <div id="stLoaderMist" class="st-loader-mist"></div>
        <div id="stRingOuter" class="st-pulse-ring st-pulse-ring-outer"></div>
        <div id="stRingInner" class="st-pulse-ring st-pulse-ring-inner"></div>
        <div id="stMergedSquare" class="st-merged-square">
            <svg viewBox="0 0 46 46" class="w-full h-full" fill="none">
                <defs>
                    <linearGradient id="stMergedGradA" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#93AFED"/>
                        <stop offset="50%" stop-color="#4E8AFF"/>
                        <stop offset="100%" stop-color="#2563EB"/>
                    </linearGradient>
                    <linearGradient id="stMergedGradB" x1="100%" y1="100%" x2="0%" y2="0%">
                        <stop offset="0%" stop-color="#93AFED"/>
                        <stop offset="50%" stop-color="#4E8AFF"/>
                        <stop offset="100%" stop-color="#2563EB"/>
                    </linearGradient>
                </defs>
                <path d="M13 3 L37 3 Q41.5 3 38.2 6.3 L6.3 38.2 Q3 41.5 3 37 L3 13 Q3 3 13 3 Z"
                      fill="url(#stMergedGradA)" stroke="#93AFED" stroke-width="1"/>
                <path d="M33 43 L9 43 Q4.5 43 7.8 39.7 L39.7 7.8 Q43 4.5 43 9 L43 33 Q43 43 33 43 Z"
                      fill="url(#stMergedGradB)" stroke="#93AFED" stroke-width="1"/>
            </svg>
        </div>
    </div>

    <!-- Outer Beveled Chamfer Border + Frosted Glass Card Shell -->
    <div id="stAuthCardBorder" class="st-v3-card-border">
        <div id="stAuthCardGlass" class="st-v3-card-glass">
            <div class="st-v3-empty-sheen" aria-hidden="true"></div>

            <div id="stFormContent" class="st-form-content">
                {{-- ==================== SIGN IN FORM ==================== --}}
                <div id="stLoginFormPanel" class="@if ($mode !== 'login') hidden @endif">
                    <div data-stagger class="text-center mb-3.5">
                        <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                            <x-application-logo variant="full" theme="light" class="h-8 w-auto mx-auto" />
                        </a>
                    </div>

                    <div data-stagger class="text-center mb-5">
                        <h2 class="font-heading font-extrabold text-[22px] leading-tight text-[#EEEFF2] tracking-tight">
                            <span class="sr-only">Sign In to SaniaTrace</span>
                            <span aria-hidden="true">Welcome <span class="bg-gradient-to-r from-[#8FB4FF] to-[#4E8AFF] bg-clip-text text-transparent">Back</span></span>
                        </h2>
                        <p class="text-xs text-[#AEB8D7] mt-1">
                            Enter your credentials to access your secure account
                        </p>
                    </div>

                    <x-auth-session-status class="mb-3" :status="session('status')" />

                    <form id="stLoginForm" method="POST" action="{{ route('login') }}" class="space-y-3.5" novalidate>
                        @csrf

                        <div data-stagger class="st-v3-field-group">
                            <label for="email" class="block text-xs font-medium text-[#EEEFF2] mb-1.5">
                                {{ __('Work Email Address') }}
                            </label>
                            <div class="st-v3-input-box @if ($mode === 'login' && $errors->has('email')) has-error @endif">
                                <span class="st-v3-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    class="st-v3-input pl-10 pr-3.5"
                                    type="email"
                                    name="email"
                                    value="{{ $mode === 'login' ? old('email') : '' }}"
                                    required
                                    autocomplete="username"
                                    placeholder="name@company.com"
                                />
                            </div>
                            <p id="stLoginEmailError" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'login' || !$errors->has('email')) hidden @endif" aria-live="polite">
                                @if ($mode === 'login') {{ $errors->first('email') }} @endif
                            </p>
                        </div>

                        <div data-stagger class="st-v3-field-group">
                            <label for="password" class="block text-xs font-medium text-[#EEEFF2] mb-1.5">
                                {{ __('Password') }}
                            </label>
                            <div class="st-v3-input-box @if ($mode === 'login' && $errors->has('password')) has-error @endif">
                                <span class="st-v3-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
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
                                    class="st-v3-input pl-10 pr-10"
                                />
                                <button
                                    type="button"
                                    data-eye-toggle="password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#AEB8D7]/80 hover:text-[#EEEFF2] transition-opacity duration-150"
                                    aria-label="Toggle password visibility"
                                >
                                    <svg data-eye-open class="w-4 h-4 transition-opacity duration-150 opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg data-eye-closed class="w-4 h-4 absolute right-3 transition-opacity duration-150 opacity-0 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                        <line x1="2" x2="22" y1="2" y2="22"/>
                                    </svg>
                                </button>
                            </div>
                            <p id="stLoginPasswordError" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'login' || !$errors->has('password')) hidden @endif" aria-live="polite">
                                @if ($mode === 'login') {{ $errors->first('password') }} @endif
                            </p>
                        </div>

                        <div data-stagger class="flex items-center justify-between pt-0.5">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                <input id="remember_me" type="checkbox" class="rounded border-[#93AFED]/35 bg-[#14233A] text-[#2563EB] focus:ring-[#4E8AFF]" name="remember">
                                <span class="ms-2 text-xs text-[#AEB8D7]">Remember me</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-xs text-[#AEB8D7] hover:text-[#EEEFF2] hover:underline transition" href="{{ route('password.request') }}">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div id="stLoginErrorBanner" class="hidden rounded-lg bg-coral-red/15 border border-coral-red/50 px-3 py-2 text-xs text-red-200" aria-live="polite"></div>

                        <div data-stagger class="pt-1">
                            <button
                                type="submit"
                                class="st-v3-btn-primary group w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[10px] font-semibold text-sm text-[#EEEFF2] focus:outline-none focus:ring-2 focus:ring-[#4E8AFF]/60"
                            >
                                <span>{{ __('Sign In to Account') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        <div data-stagger class="pt-1">
                            <div class="relative flex items-center justify-center my-2.5">
                                <div class="border-t border-[#93AFED]/15 w-full"></div>
                                <span class="px-2.5 text-[10px] uppercase tracking-[0.16em] text-[#AEB8D7]/65 whitespace-nowrap">Or continue with</span>
                                <div class="border-t border-[#93AFED]/15 w-full"></div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" disabled aria-disabled="true" title="Enterprise SSO not enabled"
                                        class="flex items-center justify-center gap-2 py-2 px-3 rounded-[10px] bg-[#14233A]/75 border border-[#93AFED]/15 text-xs font-medium text-[#EEEFF2]/75 opacity-60 cursor-not-allowed">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27 3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10 5.35 0 9.25-3.67 9.25-9.09 0-1.15-.15-1.81-.15-1.81z"/>
                                    </svg>
                                    Google
                                </button>
                                <button type="button" disabled aria-disabled="true" title="Apple SSO not enabled"
                                        class="flex items-center justify-center gap-2 py-2 px-3 rounded-[10px] bg-[#14233A]/75 border border-[#93AFED]/15 text-xs font-medium text-[#EEEFF2]/75 opacity-60 cursor-not-allowed">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z"/>
                                    </svg>
                                    Apple
                                </button>
                            </div>
                        </div>

                        @if (Route::has('register'))
                            <p data-stagger class="text-center text-xs text-[#AEB8D7] pt-1">
                                Don't have an account?
                                <a
                                    href="{{ route('register') }}"
                                    data-switch-mode="signup"
                                    class="text-[#EEEFF2] font-bold hover:underline transition"
                                >
                                    Sign Up
                                </a>
                            </p>
                        @endif
                    </form>
                </div>

                {{-- ==================== SIGN UP FORM ==================== --}}
                @if (Route::has('register'))
                    <div id="stSignupFormPanel" class="@if ($mode !== 'register') hidden @endif">
                        <div data-stagger class="text-center mb-3">
                            <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                                <x-application-logo variant="full" theme="light" class="h-8 w-auto mx-auto" />
                            </a>
                        </div>

                        <div data-stagger class="text-center mb-4">
                            <h2 class="font-heading font-extrabold text-[22px] leading-tight text-[#EEEFF2] tracking-tight">
                                Create <span class="bg-gradient-to-r from-[#8FB4FF] to-[#4E8AFF] bg-clip-text text-transparent">Account</span>
                            </h2>
                            <p class="text-xs text-[#AEB8D7] mt-1">
                                Join us today to access your secure workspace
                            </p>
                        </div>

                        <form id="stSignupForm" method="POST" action="{{ route('register') }}" class="space-y-3" novalidate>
                            @csrf

                            <div data-stagger class="st-v3-field-group">
                                <label for="reg_name" class="block text-xs font-medium text-[#EEEFF2] mb-1">
                                    Full Name
                                </label>
                                <div class="st-v3-input-box @if ($mode === 'register' && $errors->has('name')) has-error @endif">
                                    <span class="st-v3-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </span>
                                    <input
                                        id="reg_name"
                                        class="st-v3-input pl-10 pr-3.5"
                                        type="text"
                                        name="name"
                                        value="{{ $mode === 'register' ? old('name') : '' }}"
                                        required
                                        autocomplete="name"
                                        placeholder="PT Nusantara Export Co."
                                    />
                                </div>
                                <p id="stSignupNameError" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'register' || !$errors->has('name')) hidden @endif" aria-live="polite">
                                    @if ($mode === 'register') {{ $errors->first('name') }} @endif
                                </p>
                            </div>

                            <div data-stagger class="st-v3-field-group">
                                <label for="reg_email" class="block text-xs font-medium text-[#EEEFF2] mb-1">
                                    Work Email Address
                                </label>
                                <div class="st-v3-input-box @if ($mode === 'register' && $errors->has('email')) has-error @endif">
                                    <span class="st-v3-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                    </span>
                                    <input
                                        id="reg_email"
                                        class="st-v3-input pl-10 pr-3.5"
                                        type="email"
                                        name="email"
                                        value="{{ $mode === 'register' ? old('email') : '' }}"
                                        required
                                        autocomplete="username"
                                        placeholder="logistics@company.com"
                                    />
                                </div>
                                <p id="stSignupEmailError" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'register' || !$errors->has('email')) hidden @endif" aria-live="polite">
                                    @if ($mode === 'register') {{ $errors->first('email') }} @endif
                                </p>
                            </div>

                            <div data-stagger class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div class="st-v3-field-group">
                                    <label for="reg_password" class="block text-xs font-medium text-[#EEEFF2] mb-1">
                                        Password
                                    </label>
                                    <div class="st-v3-input-box @if ($mode === 'register' && $errors->has('password')) has-error @endif">
                                        <span class="st-v3-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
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
                                            placeholder="••••••••"
                                            class="st-v3-input pl-9 pr-8"
                                        />
                                        <button
                                            type="button"
                                            data-eye-toggle="reg_password"
                                            class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-[#AEB8D7]/80 hover:text-[#EEEFF2]"
                                            aria-label="Toggle password visibility"
                                        >
                                            <svg data-eye-open class="w-3.5 h-3.5 transition-opacity duration-150 opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            <svg data-eye-closed class="w-3.5 h-3.5 absolute right-2.5 transition-opacity duration-150 opacity-0 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                                <line x1="2" x2="22" y1="2" y2="22"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="st-v3-field-group">
                                    <label for="reg_password_confirmation" class="block text-xs font-medium text-[#EEEFF2] mb-1">
                                        Confirm Password
                                    </label>
                                    <div class="st-v3-input-box @if ($mode === 'register' && $errors->has('password_confirmation')) has-error @endif">
                                        <span class="st-v3-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                            </svg>
                                        </span>
                                        <input
                                            id="reg_password_confirmation"
                                            type="password"
                                            name="password_confirmation"
                                            required
                                            autocomplete="new-password"
                                            placeholder="••••••••"
                                            class="st-v3-input pl-9 pr-3"
                                        />
                                    </div>
                                </div>
                            </div>

                            <p id="stSignupPasswordError" class="text-[11px] text-coral-red mt-1 @if ($mode !== 'register' || !$errors->has('password')) hidden @endif" aria-live="polite">
                                @if ($mode === 'register') {{ $errors->first('password') }} @endif
                            </p>

                            <div data-stagger class="block pt-0.5">
                                <label for="reg_terms" class="inline-flex items-center cursor-pointer">
                                    <input id="reg_terms" type="checkbox" checked class="rounded border-[#93AFED]/35 bg-[#14233A] text-[#2563EB] focus:ring-[#4E8AFF]">
                                    <span class="ms-2 text-xs text-[#AEB8D7]">I agree to the Terms &amp; Privacy Policy</span>
                                </label>
                            </div>

                            <div id="stSignupErrorBanner" class="hidden rounded-lg bg-coral-red/15 border border-coral-red/50 px-3 py-2 text-xs text-red-200" aria-live="polite"></div>

                            <div data-stagger class="pt-1">
                                <button
                                    type="submit"
                                    class="st-v3-btn-primary group w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[10px] font-semibold text-sm text-[#EEEFF2] focus:outline-none focus:ring-2 focus:ring-[#4E8AFF]/60"
                                >
                                    <span>{{ __('Create Account') }}</span>
                                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14"/>
                                        <path d="m12 5 7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>

                            <div data-stagger class="pt-1">
                                <div class="relative flex items-center justify-center my-2">
                                    <div class="border-t border-[#93AFED]/15 w-full"></div>
                                    <span class="px-2.5 text-[10px] uppercase tracking-[0.16em] text-[#AEB8D7]/65 whitespace-nowrap">Or continue with</span>
                                    <div class="border-t border-[#93AFED]/15 w-full"></div>
                                </div>

                                <div class="grid grid-cols-2 gap-2.5">
                                    <button type="button" disabled aria-disabled="true" title="Enterprise SSO not enabled"
                                            class="flex items-center justify-center gap-2 py-2 px-3 rounded-[10px] bg-[#14233A]/75 border border-[#93AFED]/15 text-xs font-medium text-[#EEEFF2]/75 opacity-60 cursor-not-allowed">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27 3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10 5.35 0 9.25-3.67 9.25-9.09 0-1.15-.15-1.81-.15-1.81z"/>
                                        </svg>
                                        Google
                                    </button>
                                    <button type="button" disabled aria-disabled="true" title="Apple SSO not enabled"
                                            class="flex items-center justify-center gap-2 py-2 px-3 rounded-[10px] bg-[#14233A]/75 border border-[#93AFED]/15 text-xs font-medium text-[#EEEFF2]/75 opacity-60 cursor-not-allowed">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z"/>
                                        </svg>
                                        Apple
                                    </button>
                                </div>
                            </div>

                            <p data-stagger class="text-center text-xs text-[#AEB8D7] pt-1">
                                Already have an account?
                                <a
                                    href="{{ route('login') }}"
                                    data-switch-mode="signin"
                                    class="text-[#EEEFF2] font-bold hover:underline transition"
                                >
                                    Sign in
                                </a>
                            </p>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', () => {
    const EASE_OUT = 'cubic-bezier(0.22, 1, 0.36, 1)';
    const REDUCED_MOTION = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const ROUTES = {
        signin: @json(route('login')),
        signup: @json(Route::has('register') ? route('register') : route('login')),
    };

    const wrap = document.getElementById('stAuthCardWrap');
    const border = document.getElementById('stAuthCardBorder');
    const glass = document.getElementById('stAuthCardGlass');
    const formContent = document.getElementById('stFormContent');
    const loginPanel = document.getElementById('stLoginFormPanel');
    const signupPanel = document.getElementById('stSignupFormPanel');
    const shardTL = document.getElementById('stShardTL');
    const shardBR = document.getElementById('stShardBR');
    const mergedSquare = document.getElementById('stMergedSquare');
    const ringInner = document.getElementById('stRingInner');
    const ringOuter = document.getElementById('stRingOuter');
    const mist = document.getElementById('stLoaderMist');
    const ribbonLayer = document.getElementById('stV3RibbonLayer');

    if (!wrap || !border || !formContent || !shardTL || !shardBR) return;

    const state = {
        mode: wrap.dataset.initialMode === 'register' ? 'signup' : 'signin',
        phase: 'idle', // 'idle' | 'out' | 'loader' | 'in'
        abortCtrl: null,
        ringTimer: null,
        deltas: { tlX: 0, tlY: 0, brX: 0, brY: 0 },
    };

    const waitMs = (ms, signal) => new Promise((resolve) => {
        if (signal?.aborted) return resolve(false);
        const id = setTimeout(() => resolve(true), ms);
        signal?.addEventListener('abort', () => { clearTimeout(id); resolve(false); }, { once: true });
    });

    function getActivePanel(modeName = state.mode) {
        return modeName === 'signup' ? signupPanel : loginPanel;
    }

    function setInteractive(enabled) {
        formContent.style.pointerEvents = enabled ? 'auto' : 'none';
        wrap.querySelectorAll('button[type="submit"]').forEach((btn) => {
            btn.disabled = !enabled;
        });
    }

    function computeShardDeltas() {
        const wRect = wrap.getBoundingClientRect();
        const cx = wRect.left + wRect.width / 2;
        const cy = wRect.top + wRect.height / 2;
        const tlRect = shardTL.getBoundingClientRect();
        const brRect = shardBR.getBoundingClientRect();
        state.deltas = {
            tlX: cx - (tlRect.left + tlRect.width / 2),
            tlY: cy - (tlRect.top + tlRect.height / 2),
            brX: cx - (brRect.left + brRect.width / 2),
            brY: cy - (brRect.top + brRect.height / 2),
        };
    }

    function triggerOnePulseCycle(ringEl, delayMs = 0) {
        if (!ringEl) return;
        ringEl.animate(
            [
                { transform: 'scale(0.75)', opacity: 0.2 },
                { transform: 'scale(1.0)', opacity: 0.95, offset: 0.35 },
                { transform: 'scale(1.32)', opacity: 0 },
            ],
            { duration: 700, delay: delayMs, easing: EASE_OUT, fill: 'forwards' }
        );
    }

    function startPulseLoop() {
        stopPulseLoop();
        const tick = () => {
            triggerOnePulseCycle(ringInner, 0);
            triggerOnePulseCycle(ringOuter, 140);
            mergedSquare.animate(
                [
                    { transform: 'scale(1) rotate(0deg)' },
                    { transform: 'scale(1.04) rotate(8deg)' },
                    { transform: 'scale(1) rotate(0deg)' },
                ],
                { duration: 760, easing: 'ease-in-out' }
            );
        };
        tick();
        state.ringTimer = setInterval(tick, 720);
    }

    function stopPulseLoop() {
        if (state.ringTimer) {
            clearInterval(state.ringTimer);
            state.ringTimer = null;
        }
    }

    async function animateOutAndMerge(signal) {
        state.phase = 'out';
        wrap.classList.add('is-animating');
        setInteractive(false);

        const startHeight = border.offsetHeight;
        border.style.height = `${startHeight}px`;

        // 0.00 - 0.15s: Form blurs, fades and shifts up -6px
        const fadeOutAnim = formContent.animate(
            [
                { opacity: 1, filter: 'blur(0px)', transform: 'translateY(0px)' },
                { opacity: 0, filter: 'blur(10px)', transform: 'translateY(-6px)' },
            ],
            { duration: 180, easing: EASE_OUT, fill: 'forwards' }
        );
        await waitMs(140, signal);
        if (signal.aborted) return;

        // 0.20s: Morph card clip-path chamfer -> octagon + corner tabs detach to solid blue shards
        computeShardDeltas();
        border.classList.add('is-octagon');
        shardTL.classList.add('is-solid');
        shardBR.classList.add('is-solid');

        await waitMs(120, signal);
        if (signal.aborted) return;

        // 0.35 - 0.65s: Shards fly diagonally toward center rotating ±25deg & scale 0.85 -> 1
        const flyDuration = 320;
        const tlFly = shardTL.animate(
            [
                { transform: 'translate(0px, 0px) rotate(0deg) scale(0.85)', opacity: 1 },
                { transform: `translate(${state.deltas.tlX * 0.55}px, ${state.deltas.tlY * 0.45}px) rotate(-28deg) scale(0.95)`, opacity: 1 },
                { transform: `translate(${state.deltas.tlX}px, ${state.deltas.tlY}px) rotate(0deg) scale(1)`, opacity: 1 },
            ],
            { duration: flyDuration, easing: EASE_OUT, fill: 'forwards' }
        );
        const brFly = shardBR.animate(
            [
                { transform: 'translate(0px, 0px) rotate(0deg) scale(0.85)', opacity: 1 },
                { transform: `translate(${state.deltas.brX * 0.55}px, ${state.deltas.brY * 0.45}px) rotate(28deg) scale(0.95)`, opacity: 1 },
                { transform: `translate(${state.deltas.brX}px, ${state.deltas.brY}px) rotate(0deg) scale(1)`, opacity: 1 },
            ],
            { duration: flyDuration, easing: EASE_OUT, fill: 'forwards' }
        );

        await Promise.all([fadeOutAnim.finished.catch(() => {}), tlFly.finished.catch(() => {}), brFly.finished.catch(() => {})]);
        if (signal.aborted) return;

        // 0.65 - 0.75s: Snap merged rounded square at center & start concentric loader rings
        state.phase = 'loader';
        shardTL.style.opacity = '0';
        shardBR.style.opacity = '0';
        mergedSquare.style.opacity = '1';
        await mergedSquare.animate(
            [
                { transform: 'scale(1)' },
                { transform: 'scale(1.08)' },
                { transform: 'scale(1)' },
            ],
            { duration: 150, easing: EASE_OUT, fill: 'forwards' }
        ).finished.catch(() => {});

        if (!signal.aborted) startPulseLoop();
    }

    async function animateSplitAndReveal(nextMode, signal, { errorField = null } = {}) {
        state.phase = 'in';
        stopPulseLoop();

        // 0.95 - 1.15s: Concentric rings expand into transparent blue mist
        const mistAnim = mist.animate(
            [
                { transform: 'scale(0.8)', opacity: 0.7 },
                { transform: 'scale(3.6)', opacity: 0 },
            ],
            { duration: 240, easing: EASE_OUT, fill: 'forwards' }
        );

        // Merged square splits back into TL and BR shards returning to corners
        mergedSquare.style.opacity = '0';
        shardTL.style.opacity = '1';
        shardBR.style.opacity = '1';

        const tlBack = shardTL.animate(
            [
                { transform: `translate(${state.deltas.tlX}px, ${state.deltas.tlY}px) rotate(0deg) scale(0.96)`, opacity: 1 },
                { transform: 'translate(0px, 0px) rotate(20deg) scale(1)', opacity: 1 },
                { transform: 'translate(0px, 0px) rotate(0deg) scale(1)', opacity: 1 },
            ],
            { duration: 280, easing: EASE_OUT, fill: 'forwards' }
        );
        const brBack = shardBR.animate(
            [
                { transform: `translate(${state.deltas.brX}px, ${state.deltas.brY}px) rotate(0deg) scale(0.96)`, opacity: 1 },
                { transform: 'translate(0px, 0px) rotate(-20deg) scale(1)', opacity: 1 },
                { transform: 'translate(0px, 0px) rotate(0deg) scale(1)', opacity: 1 },
            ],
            { duration: 280, easing: EASE_OUT, fill: 'forwards' }
        );

        // Swap panel cleanly while hidden, prepare staggered children at opacity 0
        if (nextMode && nextMode !== state.mode) {
            state.mode = nextMode;
            if (loginPanel) loginPanel.classList.toggle('hidden', nextMode !== 'signin');
            if (signupPanel) signupPanel.classList.toggle('hidden', nextMode !== 'signup');
            if (window.history?.replaceState) {
                window.history.replaceState({}, '', ROUTES[nextMode]);
            }
        }

        const activePanel = getActivePanel();
        const staggerEls = Array.from(activePanel?.querySelectorAll('[data-stagger]') || []);
        staggerEls.forEach((el) => {
            el.style.opacity = '0';
            el.style.filter = 'blur(10px)';
            el.style.transform = 'translateY(8px)';
        });

        // Reset outer container opacity cleanly right as stagger children reveal
        formContent.getAnimations().forEach((a) => a.cancel());
        formContent.style.opacity = '1';
        formContent.style.filter = 'none';
        formContent.style.transform = 'none';

        // Smooth height transition + octagon -> small chamfer revert + solid -> glass tabs
        const currentPx = border.offsetHeight;
        border.style.height = 'auto';
        const targetPx = border.offsetHeight;
        border.style.height = `${currentPx}px`;
        void border.offsetWidth;
        border.style.height = `${targetPx}px`;
        border.classList.remove('is-octagon');
        shardTL.classList.remove('is-solid');
        shardBR.classList.remove('is-solid');

        // 1.00 - 1.30s: Staggered blur-in reveal (45ms per block)
        const staggerAnims = staggerEls.map((el, idx) =>
            el.animate(
                [
                    { opacity: 0, filter: 'blur(10px)', transform: 'translateY(8px)' },
                    { opacity: 1, filter: 'blur(0px)', transform: 'translateY(0px)' },
                ],
                { duration: 260, delay: idx * 45, easing: EASE_OUT, fill: 'forwards' }
            )
        );

        await Promise.all([
            mistAnim.finished.catch(() => {}),
            tlBack.finished.catch(() => {}),
            brBack.finished.catch(() => {}),
            ...staggerAnims.map((a) => a.finished.catch(() => {})),
        ]);
        if (signal.aborted) return;

        // Clean inline styles so subsequent layout/resizes remain fluid
        staggerEls.forEach((el) => {
            el.getAnimations().forEach((a) => a.cancel());
            el.style.opacity = '';
            el.style.filter = '';
            el.style.transform = '';
        });
        [shardTL, shardBR, mergedSquare, mist].forEach((el) => el.getAnimations().forEach((a) => a.cancel()));
        border.style.height = 'auto';
        wrap.classList.remove('is-animating');
        setInteractive(true);
        state.phase = 'idle';

        if (errorField) {
            shakeFieldBox(errorField);
        }
    }

    async function switchMode(targetMode, event) {
        if (event) event.preventDefault();
        if (state.phase !== 'idle' || targetMode === state.mode) return;

        state.abortCtrl = new AbortController();
        const { signal } = state.abortCtrl;

        if (REDUCED_MOTION) {
            setInteractive(false);
            await formContent.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 100, fill: 'forwards' }).finished;
            state.mode = targetMode;
            if (loginPanel) loginPanel.classList.toggle('hidden', targetMode !== 'signin');
            if (signupPanel) signupPanel.classList.toggle('hidden', targetMode !== 'signup');
            if (window.history?.replaceState) window.history.replaceState({}, '', ROUTES[targetMode]);
            await formContent.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 100, fill: 'forwards' }).finished;
            formContent.getAnimations().forEach((a) => a.cancel());
            setInteractive(true);
            return;
        }

        await animateOutAndMerge(signal);
        if (signal.aborted) return;
        await waitMs(440, signal); // Let concentric rings pulse clearly at 0.70 - 1.14s
        if (signal.aborted) return;
        await animateSplitAndReveal(targetMode, signal);
    }

    function shakeFieldBox(inputEl) {
        const box = inputEl?.closest('.st-v3-input-box');
        if (!box) return;
        box.classList.add('has-error');
        box.classList.remove('is-shaking');
        void box.offsetWidth;
        box.classList.add('is-shaking');
        setTimeout(() => box.classList.remove('is-shaking'), 320);
    }

    function clearFormErrors(panelEl) {
        panelEl.querySelectorAll('.st-v3-input-box').forEach((b) => b.classList.remove('has-error', 'is-shaking'));
        panelEl.querySelectorAll('p[id$="Error"]').forEach((p) => { p.textContent = ''; p.classList.add('hidden'); });
        panelEl.querySelectorAll('[id$="ErrorBanner"]').forEach((b) => { b.textContent = ''; b.classList.add('hidden'); });
    }

    async function handleAuthSubmit(form, modeKey) {
        if (state.phase !== 'idle') return;
        const panel = getActivePanel(modeKey);
        clearFormErrors(panel);

        // Client-side validation check with smooth horizontal shake if empty/invalid
        const firstInvalid = Array.from(form.elements).find((el) => el.willValidate && !el.checkValidity());
        if (firstInvalid) {
            shakeFieldBox(firstInvalid);
            firstInvalid.focus();
            const errId = modeKey === 'signin'
                ? (firstInvalid.name === 'password' ? 'stLoginPasswordError' : 'stLoginEmailError')
                : (firstInvalid.name === 'name' ? 'stSignupNameError' : firstInvalid.name === 'email' ? 'stSignupEmailError' : 'stSignupPasswordError');
            const errEl = document.getElementById(errId);
            if (errEl) {
                errEl.textContent = firstInvalid.validationMessage || 'Please complete this required field.';
                errEl.classList.remove('hidden');
            }
            return;
        }

        if (REDUCED_MOTION) {
            form.submit();
            return;
        }

        state.abortCtrl = new AbortController();
        const { signal } = state.abortCtrl;

        const formData = new FormData(form);
        const fetchPromise = fetch(form.action, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        await animateOutAndMerge(signal);
        if (signal.aborted) return;

        // Enforce at least one full loader pulse cycle (~1.0s min) concurrently with real auth request
        const [, res] = await Promise.all([waitMs(420, signal), fetchPromise.catch(() => null)]);
        if (signal.aborted) return;

        if (!res) {
            form.submit();
            return;
        }

        if (res.status === 419) {
            // CSRF token refreshed fallback
            form.submit();
            return;
        }

        if (res.ok) {
            stopPulseLoop();
            mist.animate(
                [
                    { transform: 'scale(0.8)', opacity: 0.78 },
                    { transform: 'scale(4.2)', opacity: 0 },
                ],
                { duration: 300, easing: EASE_OUT, fill: 'forwards' }
            );
            mergedSquare.animate([{ opacity: 1, transform: 'scale(1)' }, { opacity: 0, transform: 'scale(0.6)' }], { duration: 220, fill: 'forwards' });
            document.body.classList.add('st-page-fadeout');
            await waitMs(300, signal);
            window.location.assign(res.redirected && res.url ? res.url : '/dashboard');
            return;
        }

        // Validation / Auth Failed (422): Reveal card cleanly with error banner & field shake
        let payload = {};
        try { payload = await res.json(); } catch (_) {}

        let firstBadInput = null;
        const errors = payload.errors || {};
        if (modeKey === 'signin') {
            if (errors.email?.length) {
                const el = document.getElementById('stLoginEmailError');
                if (el) { el.textContent = errors.email[0]; el.classList.remove('hidden'); }
                firstBadInput = document.getElementById('email');
            }
            if (errors.password?.length) {
                const el = document.getElementById('stLoginPasswordError');
                if (el) { el.textContent = errors.password[0]; el.classList.remove('hidden'); }
                firstBadInput = firstBadInput || document.getElementById('password');
            }
            const banner = document.getElementById('stLoginErrorBanner');
            const summary = errors.email?.[0] || errors.password?.[0] || payload.message || 'These credentials do not match our records.';
            if (banner) { banner.textContent = summary; banner.classList.remove('hidden'); }
        } else {
            if (errors.name?.length) {
                const el = document.getElementById('stSignupNameError');
                if (el) { el.textContent = errors.name[0]; el.classList.remove('hidden'); }
                firstBadInput = document.getElementById('reg_name');
            }
            if (errors.email?.length) {
                const el = document.getElementById('stSignupEmailError');
                if (el) { el.textContent = errors.email[0]; el.classList.remove('hidden'); }
                firstBadInput = firstBadInput || document.getElementById('reg_email');
            }
            if (errors.password?.length) {
                const el = document.getElementById('stSignupPasswordError');
                if (el) { el.textContent = errors.password[0]; el.classList.remove('hidden'); }
                firstBadInput = firstBadInput || document.getElementById('reg_password');
            }
            const banner = document.getElementById('stSignupErrorBanner');
            if (banner && payload.message) { banner.textContent = payload.message; banner.classList.remove('hidden'); }
        }

        await animateSplitAndReveal(null, signal, { errorField: firstBadInput });
    }

    // Bind Sign Up <-> Sign In toggles
    wrap.querySelectorAll('[data-switch-mode]').forEach((link) => {
        link.addEventListener('click', (e) => {
            switchMode(link.getAttribute('data-switch-mode'), e);
        });
    });

    // Bind Submit Loaders (Login & Sign Up)
    document.getElementById('stLoginForm')?.addEventListener('submit', (e) => {
        e.preventDefault();
        handleAuthSubmit(e.currentTarget, 'signin');
    });
    document.getElementById('stSignupForm')?.addEventListener('submit', (e) => {
        e.preventDefault();
        handleAuthSubmit(e.currentTarget, 'signup');
    });

    // Bind Eye / EyeOff 150ms Crossfade Toggle
    wrap.querySelectorAll('[data-eye-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-eye-toggle'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            const openSvg = btn.querySelector('[data-eye-open]');
            const closedSvg = btn.querySelector('[data-eye-closed]');
            if (openSvg && closedSvg) {
                openSvg.classList.toggle('opacity-0', show);
                openSvg.classList.toggle('opacity-100', !show);
                closedSvg.classList.toggle('opacity-100', show);
                closedSvg.classList.toggle('opacity-0', !show);
            }
        });
    });

    // Bind Input Focus Shine Sweep (once per focus) + Background Drift Boost
    wrap.querySelectorAll('.st-v3-input').forEach((input) => {
        input.addEventListener('focus', () => {
            const box = input.closest('.st-v3-input-box');
            if (box) {
                box.classList.remove('is-shine');
                void box.offsetWidth;
                box.classList.add('is-shine');
            }
            ribbonLayer?.classList.add('is-focused');
        });
        input.addEventListener('blur', () => {
            setTimeout(() => {
                if (!wrap.contains(document.activeElement)) {
                    ribbonLayer?.classList.remove('is-focused');
                }
            }, 40);
        });
    });
});
</script>
@endonce
