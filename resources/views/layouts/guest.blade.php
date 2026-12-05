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
    <!-- Background Pita Cahaya 3D Melengkung Bergerak (Royal Blue, Deep Cyan-Blue & Emerald) -->
    <div id="sania-ribbon-layer" aria-hidden="true" class="st-ribbon-layer">
        <svg class="st-ribbon-svg" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none">
            <defs>
                <linearGradient id="stRibbonBlueA" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#1D4ED8" stop-opacity="0"/>
                    <stop offset="35%" stop-color="#2563EB" stop-opacity="0.55"/>
                    <stop offset="65%" stop-color="#3B82F6" stop-opacity="0.65"/>
                    <stop offset="100%" stop-color="#60A5FA" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stRibbonBlueB" x1="100%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#2563EB" stop-opacity="0"/>
                    <stop offset="45%" stop-color="#1D4ED8" stop-opacity="0.58"/>
                    <stop offset="75%" stop-color="#3B82F6" stop-opacity="0.45"/>
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stRibbonEmerald" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#10B981" stop-opacity="0"/>
                    <stop offset="50%" stop-color="#10B981" stop-opacity="0.24"/>
                    <stop offset="100%" stop-color="#3B82F6" stop-opacity="0"/>
                </linearGradient>
            </defs>

            <path class="st-ribbon-path-a" d="M-120,660 C260,520 520,760 880,480 C1140,280 1320,340 1560,140" stroke="url(#stRibbonBlueA)" stroke-width="64" stroke-linecap="round"/>
            <path class="st-ribbon-path-b" d="M-160,240 C220,380 480,120 860,360 C1160,550 1360,460 1600,680" stroke="url(#stRibbonBlueB)" stroke-width="78" stroke-linecap="round"/>
            <path class="st-ribbon-path-c" d="M-80,820 C360,640 620,420 980,560 C1240,660 1380,420 1540,290" stroke="url(#stRibbonEmerald)" stroke-width="48" stroke-linecap="round"/>
        </svg>
    </div>

    <div class="w-full max-w-[460px] flex flex-col items-center relative z-10">
        <!-- Logo Header Centered -->
        <div class="text-center mb-7 relative z-30">
            <a href="{{ route('home') }}" class="inline-block transition hover:opacity-95">
                <x-application-logo variant="full" theme="light" class="h-10 w-auto mx-auto" />
            </a>
        </div>

        @if ($frameless)
            {{ $slot }}
        @else
            <div class="auth-stage">
                <div class="big-card-border">
                    <div class="big-card-inner">
                        {{ $slot }}
                    </div>
                </div>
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
