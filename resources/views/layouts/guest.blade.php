@props(['frameless' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full st-login-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SaniaTrace') }} | Authentication</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Existing Project Typography (Inter, Plus Jakarta Sans & Fredoka Wordmark) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen st-login-canvas flex flex-col justify-center items-center py-8 px-4 sm:px-6 font-sans text-slate-100 antialiased selection:bg-[#2563EB] selection:text-white overflow-x-hidden relative">
    <!-- Background: Brand Dark Navy + 4 Curved Diagonal Blurred Blue Ribbons (40-80px blur, 20-30s drift) + Vignette -->
    <div aria-hidden="true" class="st-ribbon-backdrop">
        <svg class="absolute -inset-[16%] w-[132%] h-[132%]" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none">
            <defs>
                <linearGradient id="stNavyRibbonA" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0B1F44" stop-opacity="0"/>
                    <stop offset="35%" stop-color="#2563EB" stop-opacity="0.52"/>
                    <stop offset="65%" stop-color="#3B82F6" stop-opacity="0.56"/>
                    <stop offset="100%" stop-color="#07152E" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stNavyRibbonB" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#112954" stop-opacity="0"/>
                    <stop offset="40%" stop-color="#3B82F6" stop-opacity="0.44"/>
                    <stop offset="72%" stop-color="#60A5FA" stop-opacity="0.34"/>
                    <stop offset="100%" stop-color="#0B1F44" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stNavyRibbonEdge" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#60A5FA" stop-opacity="0"/>
                    <stop offset="50%" stop-color="#93AFED" stop-opacity="0.48"/>
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                </linearGradient>
                <filter id="stRibbonBlurWide" x="-25%" y="-25%" width="150%" height="150%">
                    <feGaussianBlur stdDeviation="52" />
                </filter>
                <filter id="stRibbonBlurMid" x="-20%" y="-20%" width="140%" height="140%">
                    <feGaussianBlur stdDeviation="40" />
                </filter>
            </defs>

            <g filter="url(#stRibbonBlurWide)" opacity="0.88">
                <path class="st-ribbon-drift-1" d="M-180,-80 C240,180 480,90 840,360 C1140,585 1320,520 1620,840" stroke="url(#stNavyRibbonA)" stroke-width="140" stroke-linecap="round"/>
                <path class="st-ribbon-drift-2" d="M-160,240 C220,390 520,280 860,550 C1140,770 1320,710 1620,960" stroke="url(#stNavyRibbonB)" stroke-width="125" stroke-linecap="round"/>
                <path class="st-ribbon-drift-3" d="M220,-130 C520,100 720,15 1040,255 C1280,435 1440,390 1660,580" stroke="url(#stNavyRibbonB)" stroke-width="110" stroke-linecap="round"/>
            </g>

            <g filter="url(#stRibbonBlurMid)" opacity="0.65">
                <path class="st-ribbon-drift-1" d="M-180,-40 C240,220 480,130 840,400 C1140,625 1320,560 1620,880" stroke="url(#stNavyRibbonEdge)" stroke-width="34" stroke-linecap="round"/>
                <path class="st-ribbon-drift-2" d="M-160,200 C220,350 520,240 860,510 C1140,730 1320,670 1620,920" stroke="url(#stNavyRibbonEdge)" stroke-width="28" stroke-linecap="round"/>
            </g>
        </svg>

        <div class="st-login-vignette absolute inset-0"></div>
    </div>

    <div class="w-full flex flex-col items-center justify-center relative z-10">
        @if ($frameless)
            {{ $slot }}
        @else
            <div class="w-[min(92vw,440px)]">
                <div class="st-glass-panel p-7 sm:p-9">
                    <div class="mb-5 text-center">
                        <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                            <x-application-logo variant="full" theme="light" class="h-9 w-auto mx-auto" />
                        </a>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        @endif

        <!-- Subtle Return Link Below Card -->
        <div class="text-center text-xs text-slate-400 mt-6 relative z-30">
            <a href="{{ route('home') }}" class="text-slate-300 hover:text-white hover:underline font-medium inline-flex items-center gap-1.5 transition">
                &larr; Return to Live Tracking
            </a>
        </div>
    </div>
</body>
</html>
