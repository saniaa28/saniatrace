@props(['frameless' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full st-login-canvas">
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
<body class="min-h-screen st-login-canvas flex flex-col justify-center items-center py-8 px-4 sm:px-6 font-sans text-[#F8FAFC] antialiased selection:bg-[#2563EB] selection:text-white overflow-x-hidden relative">
    <!-- 3. High-Contrast Deep Midnight Canvas (#040814 -> #081126) + Sharp Glossy 3D Curved Blue Ribbons -->
    <div aria-hidden="true" class="st-ribbon-backdrop">
        <svg class="absolute -inset-[10%] w-[120%] h-[120%]" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none">
            <defs>
                <!-- Glossy Dark Metallic Ribbon Bodies -->
                <linearGradient id="stMetallicBandA" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#07112B" stop-opacity="0"/>
                    <stop offset="28%" stop-color="#11265E" stop-opacity="0.72"/>
                    <stop offset="52%" stop-color="#1D4ED8" stop-opacity="0.78"/>
                    <stop offset="76%" stop-color="#3B82F6" stop-opacity="0.52"/>
                    <stop offset="100%" stop-color="#040814" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stMetallicBandB" x1="100%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#060F24" stop-opacity="0"/>
                    <stop offset="35%" stop-color="#163278" stop-opacity="0.65"/>
                    <stop offset="65%" stop-color="#2563EB" stop-opacity="0.60"/>
                    <stop offset="100%" stop-color="#040814" stop-opacity="0"/>
                </linearGradient>

                <!-- Crisp Luminous Ribbon Edge Highlight Lines (#1D4ED8 -> #3B82F6 -> #60A5FA) -->
                <linearGradient id="stCrispRimBlue" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#1D4ED8" stop-opacity="0"/>
                    <stop offset="32%" stop-color="#3B82F6" stop-opacity="0.90"/>
                    <stop offset="56%" stop-color="#60A5FA" stop-opacity="0.95"/>
                    <stop offset="82%" stop-color="#3B82F6" stop-opacity="0.70"/>
                    <stop offset="100%" stop-color="#1D4ED8" stop-opacity="0"/>
                </linearGradient>

                <filter id="stBandSoft" x="-15%" y="-15%" width="130%" height="130%">
                    <feGaussianBlur stdDeviation="16" />
                </filter>
                <filter id="stRimGlow" x="-10%" y="-10%" width="120%" height="120%">
                    <feGaussianBlur stdDeviation="2.5" result="blur"/>
                    <feMerge>
                        <feMergeNode in="blur"/>
                        <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                </filter>
            </defs>

            <!-- Sculpted 3D Ribbon Bodies Crossing Center Card Diagonally -->
            <g filter="url(#stBandSoft)" opacity="0.95">
                <path class="st-ribbon-drift-1" d="M-120,620 C240,460 520,260 820,420 C1060,550 1260,340 1580,180" stroke="url(#stMetallicBandA)" stroke-width="115" stroke-linecap="round"/>
                <path class="st-ribbon-drift-2" d="M-140,210 C220,390 480,580 780,450 C1080,320 1280,520 1600,690" stroke="url(#stMetallicBandB)" stroke-width="96" stroke-linecap="round"/>
                <path class="st-ribbon-drift-3" d="M220,-80 C480,140 660,310 920,220 C1160,138 1340,260 1620,420" stroke="url(#stMetallicBandA)" stroke-width="72" stroke-linecap="round"/>
            </g>

            <!-- Sharp Glossy Metallic Edge Light Lines (Visibly Refracted Behind Blur 16px Glass!) -->
            <g filter="url(#stRimGlow)" opacity="0.92">
                <path class="st-ribbon-drift-1" d="M-120,572 C240,412 520,212 820,372 C1060,502 1260,292 1580,132" stroke="url(#stCrispRimBlue)" stroke-width="2.6" stroke-linecap="round"/>
                <path class="st-ribbon-drift-1" d="M-120,668 C240,508 520,308 820,468 C1060,598 1260,388 1580,228" stroke="url(#stCrispRimBlue)" stroke-width="1.8" stroke-linecap="round"/>
                <path class="st-ribbon-drift-2" d="M-140,168 C220,348 480,538 780,408 C1080,278 1280,478 1600,648" stroke="url(#stCrispRimBlue)" stroke-width="2.4" stroke-linecap="round"/>
                <path class="st-ribbon-drift-2" d="M-140,252 C220,432 480,622 780,492 C1080,362 1280,562 1600,732" stroke="url(#stCrispRimBlue)" stroke-width="1.6" stroke-linecap="round"/>
            </g>
        </svg>

        <div class="st-login-vignette absolute inset-0"></div>
    </div>

    <div class="w-full flex flex-col items-center justify-center relative z-10">
        @if ($frameless)
            {{ $slot }}
        @else
            <div class="w-[min(490px,92vw)] relative">
                <div class="st-fallback-card p-8 sm:p-10">
                    <div class="mb-5 text-center">
                        <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                            <x-application-logo variant="full" theme="light" class="h-9 w-auto mx-auto" />
                        </a>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        @endif

        <div class="text-center text-xs text-[#94A3B8] mt-6 relative z-30">
            <a href="{{ route('home') }}" class="text-[#CBD5E1] hover:text-[#F8FAFC] hover:underline font-medium inline-flex items-center gap-1.5 transition">
                &larr; Return to Live Tracking
            </a>
        </div>
    </div>
</body>
</html>
