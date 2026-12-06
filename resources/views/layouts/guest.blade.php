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
    <!-- 2A. Flowing Curved Abstract Light Ribbons Behind Card (#1B2759, #2563EB, #60A5FA) -->
    <div aria-hidden="true" class="st-ribbon-backdrop">
        <svg class="absolute -inset-[16%] w-[132%] h-[132%]" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none">
            <defs>
                <linearGradient id="stNavyFlowA" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#1B2759" stop-opacity="0"/>
                    <stop offset="32%" stop-color="#284B9F" stop-opacity="0.52"/>
                    <stop offset="58%" stop-color="#2563EB" stop-opacity="0.58"/>
                    <stop offset="82%" stop-color="#60A5FA" stop-opacity="0.34"/>
                    <stop offset="100%" stop-color="#081229" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stNavyFlowB" x1="100%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#1C234F" stop-opacity="0"/>
                    <stop offset="40%" stop-color="#2563EB" stop-opacity="0.46"/>
                    <stop offset="70%" stop-color="#60A5FA" stop-opacity="0.38"/>
                    <stop offset="100%" stop-color="#0B1F44" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="stNavyHighlight" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#60A5FA" stop-opacity="0"/>
                    <stop offset="50%" stop-color="#93C5FD" stop-opacity="0.42"/>
                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                </linearGradient>
                <filter id="stWaveBlurWide" x="-25%" y="-25%" width="150%" height="150%">
                    <feGaussianBlur stdDeviation="50" />
                </filter>
                <filter id="stWaveBlurMid" x="-20%" y="-20%" width="140%" height="140%">
                    <feGaussianBlur stdDeviation="34" />
                </filter>
            </defs>

            <g filter="url(#stWaveBlurWide)" opacity="0.90">
                <path class="st-ribbon-drift-1" d="M-180,-60 C220,180 480,85 830,360 C1120,585 1300,520 1620,840" stroke="url(#stNavyFlowA)" stroke-width="145" stroke-linecap="round"/>
                <path class="st-ribbon-drift-2" d="M-160,250 C220,400 520,280 860,550 C1140,770 1320,710 1620,960" stroke="url(#stNavyFlowB)" stroke-width="130" stroke-linecap="round"/>
                <path class="st-ribbon-drift-3" d="M220,-130 C520,100 720,15 1040,255 C1280,435 1440,390 1660,580" stroke="url(#stNavyFlowA)" stroke-width="115" stroke-linecap="round"/>
            </g>

            <g filter="url(#stWaveBlurMid)" opacity="0.68">
                <path class="st-ribbon-drift-1" d="M-180,-30 C220,210 480,115 830,390 C1120,615 1300,550 1620,870" stroke="url(#stNavyHighlight)" stroke-width="32" stroke-linecap="round"/>
                <path class="st-ribbon-drift-2" d="M-160,210 C220,360 520,240 860,510 C1140,730 1320,670 1620,920" stroke="url(#stNavyHighlight)" stroke-width="26" stroke-linecap="round"/>
            </g>
        </svg>

        <div class="st-login-vignette absolute inset-0"></div>
    </div>

    <div class="w-full flex flex-col items-center justify-center relative z-10">
        @if ($frameless)
            {{ $slot }}
        @else
            <div class="w-[min(440px,92vw)] relative">
                <div class="st-fallback-card p-7 sm:p-9">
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
