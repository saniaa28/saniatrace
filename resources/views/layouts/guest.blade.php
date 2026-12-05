@props(['frameless' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full sania-auth-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SaniaTrace') }} | Authentication</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Inter, Plus Jakarta Sans & Fredoka (Brand Wordmark) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen sania-auth-canvas flex flex-col justify-center items-center py-10 px-4 sm:px-6 lg:px-8 font-sans text-slate-100 antialiased selection:bg-blue-600 selection:text-white overflow-x-hidden relative">
    <!-- 1. Background Pita 3D Melengkung (Glossy Navy & Royal Blue Ribbons) -->
    <div id="sania-ribbon-layer" aria-hidden="true" class="st-ribbon-layer">
        <svg class="st-ribbon-svg" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none">
            <defs>
                <linearGradient id="ribbonDeepA" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#1E3A8A" stop-opacity="0"/>
                    <stop offset="35%" stop-color="#1E3A8A" stop-opacity="0.72"/>
                    <stop offset="68%" stop-color="#2563EB" stop-opacity="0.65"/>
                    <stop offset="100%" stop-color="#60A5FA" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="ribbonDeepB" x1="100%" y1="100%" x2="0%" y2="0%">
                    <stop offset="0%" stop-color="#1E3A8A" stop-opacity="0"/>
                    <stop offset="40%" stop-color="#2563EB" stop-opacity="0.62"/>
                    <stop offset="72%" stop-color="#60A5FA" stop-opacity="0.45"/>
                    <stop offset="100%" stop-color="#1E3A8A" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="ribbonGloss" x1="0%" y1="50%" x2="100%" y2="50%">
                    <stop offset="0%" stop-color="#60A5FA" stop-opacity="0"/>
                    <stop offset="50%" stop-color="#93C5FD" stop-opacity="0.48"/>
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                </linearGradient>
            </defs>

            <!-- Soft Wide 3D Curved Ribbons -->
            <g class="st-ribbon-soft">
                <path class="st-ribbon-wave-a" d="M-160,720 C240,510 540,790 920,460 C1180,235 1350,330 1580,100" stroke="url(#ribbonDeepA)" stroke-width="115" stroke-linecap="round"/>
                <path class="st-ribbon-wave-b" d="M-180,220 C240,410 500,110 890,380 C1190,590 1370,470 1620,730" stroke="url(#ribbonDeepB)" stroke-width="128" stroke-linecap="round"/>
                <path class="st-ribbon-wave-c" d="M-120,860 C340,650 610,430 980,580 C1250,690 1390,410 1560,260" stroke="url(#ribbonDeepA)" stroke-width="84" stroke-linecap="round"/>
            </g>

            <!-- Glossy Specular Highlight Ridges -->
            <g class="st-ribbon-gloss">
                <path class="st-ribbon-wave-a" d="M-160,700 C240,490 540,770 920,440 C1180,215 1350,310 1580,80" stroke="url(#ribbonGloss)" stroke-width="16" stroke-linecap="round"/>
                <path class="st-ribbon-wave-b" d="M-180,242 C240,432 500,132 890,402 C1190,612 1370,492 1620,752" stroke="url(#ribbonGloss)" stroke-width="14" stroke-linecap="round"/>
            </g>
        </svg>
    </div>

    <div class="w-full max-w-[460px] flex flex-col items-center relative z-10">
        <!-- Logo Header Centered Above Card -->
        <div class="text-center mb-7 relative z-30">
            <a href="{{ route('home') }}" class="inline-block transition hover:opacity-95">
                <x-application-logo variant="full" theme="light" class="h-10 w-auto mx-auto" />
            </a>
        </div>

        @if ($frameless)
            {{ $slot }}
        @else
            <div class="st-glass-body rounded-3xl border border-blue-500/35 w-full">
                {{ $slot }}
            </div>
        @endif

        <!-- Return to Home Navigation -->
        <div class="text-center text-xs text-slate-400 mt-7 relative z-30">
            <a href="{{ route('home') }}" class="text-slate-300 hover:text-white hover:underline font-medium inline-flex items-center gap-1.5 transition">
                &larr; Return to Live Tracking
            </a>
        </div>
    </div>
</body>
</html>
