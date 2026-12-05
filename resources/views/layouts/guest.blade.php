<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full glass-canvas">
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
<body class="min-h-screen glass-canvas flex flex-col justify-center items-center py-10 px-4 sm:px-6 lg:px-8 font-sans text-dark-text antialiased selection:bg-blue-600 selection:text-white">
    <div class="w-full max-w-md space-y-6">
        <!-- Logo Header Centered (Light on Cosmic Glass Canvas) -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-block transition hover:opacity-90">
                <x-application-logo variant="full" theme="light" class="h-10 w-auto mx-auto" />
            </a>
        </div>

        <!-- Single Centered Frosted Glass Authentication Card -->
        <div class="glass-auth-card p-8 sm:p-10 rounded-3xl">
            {{ $slot }}
        </div>

        <!-- Return to Home Navigation -->
        <div class="text-center text-xs text-slate-300">
            <a href="{{ route('home') }}" class="text-sky-300 hover:text-white hover:underline font-medium inline-flex items-center gap-1.5 transition">
                &larr; Return to Live Tracking
            </a>
        </div>
    </div>
</body>
</html>
