@props(['frameless' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full glass-auth-canvas">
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
<body class="min-h-screen glass-auth-canvas flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 font-sans text-slate-100 antialiased selection:bg-sky-500 selection:text-white overflow-x-hidden">
    <div class="w-full max-w-[460px] flex flex-col items-center relative z-10">
        <!-- Logo Header Centered (Safely Above Stage Planes) -->
        <div class="text-center mb-10 sm:mb-12 relative z-30">
            <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                <x-application-logo variant="full" theme="light" class="h-10 w-auto mx-auto" />
            </a>
        </div>

        <!-- 3D Glassy Auth Stage with Kinetic Glowing Planes Behind Card -->
        <div id="glass-v3-stage" class="w-full glass-v3-stage entrance-ready relative z-10">
            <!-- Soft Radial Cyan Glow Behind Card -->
            <div aria-hidden="true" class="glass-v3-aura pointer-events-none absolute -inset-6 rounded-full -z-20 opacity-75"></div>

            <!-- Rotating Translucent Glass Plane 1 -->
            <div aria-hidden="true" class="glass-v3-plane-1 pointer-events-none absolute -inset-1.5 sm:-inset-2.5 rounded-[1.85rem] -z-10"></div>

            <!-- Rotating Translucent Glass Plane 2 -->
            <div aria-hidden="true" class="glass-v3-plane-2 pointer-events-none absolute -inset-1 sm:-inset-1.5 rounded-[1.85rem] -z-10"></div>

            @if ($frameless)
                {{ $slot }}
            @else
                <div class="glass-v3-face glass-v3-face-front p-8 sm:p-10 rounded-3xl">
                    {{ $slot }}
                </div>
            @endif
        </div>

        <!-- Return to Home Navigation (Safely Below Stage Planes) -->
        <div class="text-center text-xs text-slate-400 mt-10 sm:mt-12 relative z-30">
            <a href="{{ route('home') }}" class="text-sky-300 hover:text-white hover:underline font-medium inline-flex items-center gap-1.5 transition">
                &larr; Return to Live Tracking
            </a>
        </div>
    </div>
</body>
</html>
