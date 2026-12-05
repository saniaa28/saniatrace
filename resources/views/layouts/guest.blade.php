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
    <!-- Ambient Futuristic Architectural Grid & Animated Royal Blue / Emerald Light Lines -->
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="sania-ambient-grid absolute inset-0"></div>
        <div class="sania-beam sania-beam-blue-1"></div>
        <div class="sania-beam sania-beam-blue-2"></div>
        <div class="sania-beam sania-beam-emerald"></div>
    </div>

    <div class="w-full max-w-[465px] flex flex-col items-center relative z-10">
        <!-- Logo Header Centered (Safely Above Stage) -->
        <div class="text-center mb-8 sm:mb-9 relative z-30 sania-stagger" style="--stagger-delay: 20ms;">
            <a href="{{ route('home') }}" class="inline-block transition hover:opacity-95">
                <x-application-logo variant="full" theme="light" class="h-10 w-auto mx-auto" />
            </a>
        </div>

        <!-- 3D Futuristic Chamfered Glass Auth Stage -->
        <div id="sania-auth-stage" class="w-full sania-auth-stage relative z-10">
            <!-- Dynamic Ambient Spotlight Behind Card (Moves Softly on Input Focus) -->
            <div id="sania-focus-orb" aria-hidden="true" class="sania-focus-orb pointer-events-none absolute -inset-6 rounded-full -z-10 opacity-80"></div>

            @if ($frameless)
                {{ $slot }}
            @else
                <div class="sania-glass-chamfer-face sania-glass-face-front p-8 sm:p-10">
                    {{ $slot }}
                </div>
            @endif
        </div>

        <!-- Return to Home Navigation -->
        <div class="text-center text-xs text-[#94A3B8] mt-8 sm:mt-9 relative z-30 sania-stagger" style="--stagger-delay: 380ms;">
            <a href="{{ route('home') }}" class="text-[#CBD5E1] hover:text-white hover:underline font-medium inline-flex items-center gap-1.5 transition">
                &larr; Return to Live Tracking
            </a>
        </div>
    </div>
</body>
</html>
