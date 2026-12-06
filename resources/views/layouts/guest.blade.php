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
    <!-- Deep Dark Canvas (#030712 -> #071022) + Wide Thick Glossy Dark Metallic 3D Ribbons (#071226 -> #0F244D) -->
    <div aria-hidden="true" class="st-ribbon-backdrop">
        <svg class="absolute -inset-[12%] w-[124%] h-[124%]" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none">
            <defs>
                <!-- Wide Dark Metallic Ribbon Body 1 (Deep Diagonal Sweep Bottom-Left to Top-Right) -->
                <linearGradient id="stMetallicBandA" x1="0%" y1="75%" x2="100%" y2="25%">
                    <stop offset="0%" stop-color="#050B18" stop-opacity="0"/>
                    <stop offset="18%" stop-color="#071226" stop-opacity="0.92"/>
                    <stop offset="50%" stop-color="#0F244D" stop-opacity="0.96"/>
                    <stop offset="82%" stop-color="#091A3B" stop-opacity="0.90"/>
                    <stop offset="100%" stop-color="#030712" stop-opacity="0"/>
                </linearGradient>

                <!-- Wide Dark Metallic Ribbon Body 2 (Broad Sweep Top-Left to Bottom-Right) -->
                <linearGradient id="stMetallicBandB" x1="0%" y1="15%" x2="100%" y2="85%">
                    <stop offset="0%" stop-color="#040916" stop-opacity="0"/>
                    <stop offset="22%" stop-color="#081630" stop-opacity="0.88"/>
                    <stop offset="55%" stop-color="#0E224A" stop-opacity="0.92"/>
                    <stop offset="85%" stop-color="#071226" stop-opacity="0.85"/>
                    <stop offset="100%" stop-color="#030712" stop-opacity="0"/>
                </linearGradient>

                <!-- Subtle Glossy Blue Specular Reflection Along Ribbon Edges Only (#2563EB -> #60A5FA) -->
                <linearGradient id="stRibbonEdgeHighlight" x1="0%" y1="50%" x2="100%" y2="50%">
                    <stop offset="0%" stop-color="#2563EB" stop-opacity="0"/>
                    <stop offset="22%" stop-color="#2563EB" stop-opacity="0.45"/>
                    <stop offset="48%" stop-color="#60A5FA" stop-opacity="0.62"/>
                    <stop offset="76%" stop-color="#2563EB" stop-opacity="0.40"/>
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                </linearGradient>

                <linearGradient id="stRibbonSheenCore" x1="15%" y1="0%" x2="85%" y2="100%">
                    <stop offset="0%" stop-color="#1E3A8A" stop-opacity="0"/>
                    <stop offset="45%" stop-color="#1D4ED8" stop-opacity="0.22"/>
                    <stop offset="55%" stop-color="#2563EB" stop-opacity="0.18"/>
                    <stop offset="100%" stop-color="#071022" stop-opacity="0"/>
                </linearGradient>

                <filter id="stBandSoft" x="-15%" y="-15%" width="130%" height="130%">
                    <feGaussianBlur stdDeviation="8" />
                </filter>
                <filter id="stRimGlow" x="-10%" y="-10%" width="120%" height="120%">
                    <feGaussianBlur stdDeviation="3" result="blur"/>
                    <feMerge>
                        <feMergeNode in="blur"/>
                        <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                </filter>
            </defs>

            <!-- Wide, Thick Sculpted 3D Metallic Ribbons -->
            <g filter="url(#stBandSoft)">
                <!-- Primary Sweeping Wide Ribbon (Diagonal BL -> TR) -->
                <path class="st-ribbon-drift-1" d="M-160,720 C260,590 540,460 860,340 C1140,235 1340,145 1620,60" stroke="url(#stMetallicBandA)" stroke-width="195" stroke-linecap="round"/>
                <!-- Secondary Sweeping Wide Ribbon (Diagonal TL -> BR) -->
                <path class="st-ribbon-drift-2" d="M-180,140 C220,250 560,380 880,530 C1160,660 1380,750 1640,840" stroke="url(#stMetallicBandB)" stroke-width="165" stroke-linecap="round"/>
                <!-- Subtle Glossy Center Sheen Inside Ribbon 1 -->
                <path class="st-ribbon-drift-1" d="M-160,720 C260,590 540,460 860,340 C1140,235 1340,145 1620,60" stroke="url(#stRibbonSheenCore)" stroke-width="84" stroke-linecap="round"/>
            </g>

            <!-- Clean Thin Blue Reflections Only on the Outer Edges of the Wide Ribbons -->
            <g filter="url(#stRimGlow)" opacity="0.82">
                <!-- Ribbon 1 Upper & Lower Specular Edges (195px apart -> +/-97px offset) -->
                <path class="st-ribbon-drift-1" d="M-160,624 C260,494 540,364 860,244 C1140,139 1340,49 1620,-36" stroke="url(#stRibbonEdgeHighlight)" stroke-width="2" stroke-linecap="round"/>
                <path class="st-ribbon-drift-1" d="M-160,816 C260,686 540,556 860,436 C1140,331 1340,241 1620,156" stroke="url(#stRibbonEdgeHighlight)" stroke-width="1.5" stroke-linecap="round" opacity="0.72"/>
                <!-- Ribbon 2 Upper & Lower Specular Edges (165px apart -> +/-82px offset) -->
                <path class="st-ribbon-drift-2" d="M-180,58 C220,168 560,298 880,448 C1160,578 1380,668 1640,758" stroke="url(#stRibbonEdgeHighlight)" stroke-width="1.8" stroke-linecap="round" opacity="0.75"/>
                <path class="st-ribbon-drift-2" d="M-180,222 C220,332 560,462 880,612 C1160,742 1380,832 1640,922" stroke="url(#stRibbonEdgeHighlight)" stroke-width="1.4" stroke-linecap="round" opacity="0.60"/>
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
