@props([
    'variant' => 'full', // 'full', 'mark', 'light', 'dark'
    'class' => 'h-9 w-auto',
    'theme' => 'dark', // 'dark' (on light bg) or 'light' (on dark bg)
])

@php
    $isLightOnDark = $theme === 'light' || $variant === 'light';
    $primaryColor = $isLightOnDark ? '#FFFFFF' : '#172B56';
    $accentColor = $isLightOnDark ? '#5B95FF' : '#4F86F7';
    $subtextColor = $isLightOnDark ? '#94A3B8' : '#64748B';
    $uid = uniqid('st_');
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <!-- SaniaTrace Flowing S-Route, Location Pin & Cargo Box Emblem -->
    <svg class="h-9 w-9 shrink-0" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="{{ $uid }}_sGrad" x1="14" y1="10" x2="48" y2="56" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="{{ $isLightOnDark ? '#80B1FF' : '#6FA2FF' }}"/>
                <stop offset="50%" stop-color="{{ $isLightOnDark ? '#4F8BFF' : '#3B74F6' }}"/>
                <stop offset="100%" stop-color="{{ $isLightOnDark ? '#2563EB' : '#1E3F8A' }}"/>
            </linearGradient>
            <linearGradient id="{{ $uid }}_pinGrad" x1="40" y1="4" x2="52" y2="28" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="{{ $isLightOnDark ? '#8AB8FF' : '#6AA0FF' }}"/>
                <stop offset="100%" stop-color="{{ $isLightOnDark ? '#3B82F6' : '#295FE3' }}"/>
            </linearGradient>
            <linearGradient id="{{ $uid }}_orbitGrad" x1="8" y1="30" x2="56" y2="42" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#B6D3FF"/>
                <stop offset="100%" stop-color="#79AAFF" stop-opacity="0.75"/>
            </linearGradient>
        </defs>

        <!-- Orbital Tracking Swoop (Right Back Arc) -->
        <path d="M 43 26 C 55 27, 58 34, 48 38"
              stroke="url(#{{ $uid }}_orbitGrad)" stroke-width="3" stroke-linecap="round"/>

        <!-- 4-Point Sparkle Accent -->
        <path d="M 10.5 11.5 Q 10.5 16.5, 15.5 16.5 Q 10.5 16.5, 10.5 21.5 Q 10.5 16.5, 5.5 16.5 Q 10.5 16.5, 10.5 11.5 Z"
              fill="{{ $isLightOnDark ? '#80B1FF' : '#6397FA' }}"/>

        <!-- Sculpted S-Path Ribbon -->
        <path d="M 38 15 C 24 11, 15 17.5, 18 25.5 C 21 33.5, 43 32, 46 42.5 C 48.5 51.5, 34 57, 19 52"
              stroke="url(#{{ $uid }}_sGrad)" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>

        <!-- Subtle Highlight Fold on Upper Curve -->
        <path d="M 37 14.5 C 25 11.5, 17 17, 19 23.5"
              stroke="rgba(255,255,255,0.22)" stroke-width="3.2" stroke-linecap="round"/>

        <!-- Orbital Tracking Swoop (Front Left Arc into Cargo Box) -->
        <path d="M 16 29 C 7 34.5, 8 44.5, 20 46.5"
              stroke="url(#{{ $uid }}_orbitGrad)" stroke-width="3.2" stroke-linecap="round"/>

        <!-- Location Pin (Top Right) -->
        <path fill-rule="evenodd" clip-rule="evenodd"
              d="M 45.5 4.5 C 40 4.5, 35.5 9, 35.5 14.5 C 35.5 21, 45.5 28.5, 45.5 28.5 C 45.5 28.5, 55.5 21, 55.5 14.5 C 55.5 9, 51 4.5, 45.5 4.5 Z M 45.5 18 C 43.57 18, 42 16.43, 42 14.5 C 42 12.57, 43.57 11, 45.5 11 C 47.43 11, 49 12.57, 49 14.5 C 49 16.43, 47.43 18, 45.5 18 Z"
              fill="url(#{{ $uid }}_pinGrad)"/>

        <!-- Isometric Cargo Box -->
        <polygon points="27,36.5 35.5,41.2 27,45.9 18.5,41.2" fill="#EFF5FF"/>
        <polygon points="18.5,41.2 27,45.9 27,55 18.5,50.3" fill="#C2DAFF"/>
        <polygon points="27,45.9 35.5,41.2 35.5,50.3 27,55" fill="#89B2FA"/>
        <path d="M 22.8 38.8 L 31.2 43.5 L 31.2 47.2" stroke="#4E83F3" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M 31.2 38.8 L 22.8 43.5" stroke="#4E83F3" stroke-width="1.25" stroke-linecap="round"/>
    </svg>

    @if ($variant !== 'mark')
        <div class="flex flex-col leading-none">
            <span class="text-[20px] font-semibold tracking-tight leading-none"
                  style="font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif; color: {{ $primaryColor }};">
                Sania<span style="color: {{ $accentColor }};">Trace</span>
            </span>
            <span class="text-[9px] uppercase tracking-[0.2em] font-semibold mt-1 leading-none"
                  style="color: {{ $subtextColor }};">
                Global Visibility
            </span>
        </div>
    @endif
</div>
