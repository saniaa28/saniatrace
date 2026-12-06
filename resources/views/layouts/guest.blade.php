@props(['frameless' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full st-v3-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SaniaTrace') }} | Authentication</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Inter, Plus Jakarta Sans & Fredoka (Existing App Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen st-v3-canvas flex flex-col justify-center items-center py-8 px-4 sm:px-6 font-sans text-[#EEEFF2] antialiased selection:bg-[#2563EB] selection:text-white overflow-x-hidden relative">
    <!-- Layered Navy-Indigo Carbon Weave + Diagonal Curved Blue Ribbons + Vignette -->
    <div id="stV3RibbonLayer" aria-hidden="true" class="st-v3-ribbon-layer">
        <div class="st-v3-carbon-texture absolute inset-0"></div>

        <svg class="absolute -inset-[12%] w-[124%] h-[124%]" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none">
            <defs>
                <linearGradient id="stAppBlueBandA" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#151C4B" stop-opacity="0"/>
                    <stop offset="30%" stop-color="#2563EB" stop-opacity="0.52"/>
                    <stop offset="58%" stop-color="#4E8AFF" stop-opacity="0.58"/>
                    <stop offset="82%" stop-color="#3B82F6" stop-opacity="0.34"/>
                    <stop offset="100%" stop-color="#0A0B2B" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stAppBlueBandB" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#23306E" stop-opacity="0"/>
                    <stop offset="40%" stop-color="#3B82F6" stop-opacity="0.45"/>
                    <stop offset="72%" stop-color="#2563EB" stop-opacity="0.52"/>
                    <stop offset="100%" stop-color="#070A25" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stAppBlueEdge" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#93AFED" stop-opacity="0"/>
                    <stop offset="45%" stop-color="#93AFED" stop-opacity="0.72"/>
                    <stop offset="75%" stop-color="#4E8AFF" stop-opacity="0.45"/>
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                </linearGradient>
                <filter id="stRibbonSoftBlur" x="-15%" y="-15%" width="130%" height="130%">
                    <feGaussianBlur stdDeviation="24" />
                </filter>
                <filter id="stRibbonCrispGlow" x="-15%" y="-15%" width="130%" height="130%">
                    <feGaussianBlur stdDeviation="3.5" />
                </filter>
            </defs>

            <!-- Soft Diffused Glow Core (diagonal TL -> BR) -->
            <g filter="url(#stRibbonSoftBlur)" opacity="0.88">
                <path class="st-v3-ribbon-drift-a" d="M-160,-60 C220,160 440,80 780,340 C1080,570 1240,510 1600,820" stroke="url(#stAppBlueBandA)" stroke-width="110" stroke-linecap="round"/>
                <path class="st-v3-ribbon-drift-b" d="M-140,210 C210,360 490,260 830,520 C1120,740 1290,690 1580,940" stroke="url(#stAppBlueBandB)" stroke-width="92" stroke-linecap="round"/>
                <path class="st-v3-ribbon-drift-a" d="M180,-110 C480,100 690,20 1020,240 C1250,395 1410,360 1640,560" stroke="url(#stAppBlueBandB)" stroke-width="78" stroke-linecap="round"/>
            </g>

            <!-- Sharp Luminous Edges Along Ribbons (#93AFED / #4E8AFF) -->
            <g filter="url(#stRibbonCrispGlow)" opacity="0.78">
                <path class="st-v3-ribbon-drift-a" d="M-160,-88 C220,132 440,52 780,312 C1080,542 1240,482 1600,792" stroke="url(#stAppBlueEdge)" stroke-width="2.5" stroke-linecap="round"/>
                <path class="st-v3-ribbon-drift-b" d="M-140,242 C210,392 490,292 830,552 C1120,772 1290,722 1580,972" stroke="url(#stAppBlueEdge)" stroke-width="2" stroke-linecap="round"/>
                <path class="st-v3-ribbon-drift-a" d="M180,-134 C480,76 690,-4 1020,216 C1250,371 1410,336 1640,536" stroke="url(#stAppBlueEdge)" stroke-width="2" stroke-linecap="round"/>
            </g>
        </svg>

        <div class="st-v3-vignette absolute inset-0"></div>
    </div>

    <div class="w-full flex flex-col items-center justify-center relative z-10">
        @if ($frameless)
            {{ $slot }}
        @else
            <div class="st-v3-card-wrap">
                <div class="st-v3-card-border">
                    <div class="st-v3-card-glass">
                        <div class="mb-5 text-center">
                            <a href="{{ route('home') }}" class="inline-block transition hover:opacity-95">
                                <x-application-logo variant="full" theme="light" class="h-8 w-auto mx-auto" />
                            </a>
                        </div>
                        {{ $slot }}
                    </div>
                </div>
            </div>
        @endif

        <!-- Return to Home Navigation -->
        <div class="text-center text-xs text-[#AEB8D7] mt-6 relative z-30">
            <a href="{{ route('home') }}" class="text-[#AEB8D7] hover:text-[#EEEFF2] hover:underline font-medium inline-flex items-center gap-1.5 transition">
                &larr; Return to Live Tracking
            </a>
        </div>
    </div>
</body>
</html>
