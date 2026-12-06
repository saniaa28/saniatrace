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
    <!-- Deep Dark Canvas (#030712 -> #071022) + Wide Thick Glossy Dark Metallic 3D Ribbons -->
    <div aria-hidden="true" class="st-ribbon-backdrop">
        <div class="st-ribbons-viewport">
            @include('auth._auth_ribbons_svg', ['uid' => 'bg'])
        </div>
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
