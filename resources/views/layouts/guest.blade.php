<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-cloud-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SaniaTrace') }} | Authentication</title>

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-dark-text antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Left Brand Panel (Midnight Navy) -->
        <div class="hidden lg:flex lg:w-5/12 bg-midnight text-white flex-col justify-between p-12 relative overflow-hidden">
            <!-- Subtle background watermark circle -->
            <div class="absolute -right-20 -bottom-20 w-96 h-96 rounded-full bg-royal-700/10 pointer-events-none"></div>

            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-block">
                    <x-application-logo variant="full" theme="light" class="h-10 w-auto" />
                </a>

                <div class="mt-16 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-soft-blue text-xs font-semibold">
                        <span>Enterprise Visibility Platform</span>
                    </div>

                    <h2 class="font-heading font-extrabold text-3xl leading-snug">
                        Track. Monitor. Deliver.<br>
                        <span class="text-soft-blue">Your Cargo Journey, Connected.</span>
                    </h2>

                    <p class="text-sm text-slate-300 leading-relaxed max-w-sm">
                        Real-time container tracking, milestone state validation, and centralized exception auditing across global shipping corridors.
                    </p>
                </div>
            </div>

            <!-- Logistics Trust Metrics -->
            <div class="relative z-10 pt-8 border-t border-white/10 space-y-4">
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <div class="font-bold text-white text-base font-mono">100%</div>
                        <div class="text-slate-400">Audit Trail Verification</div>
                    </div>
                    <div>
                        <div class="font-bold text-white text-base font-mono">&lt; 12h</div>
                        <div class="text-slate-400">Delay Threshold Alert</div>
                    </div>
                </div>

                <p class="text-[11px] text-slate-400">
                    SaniaTrace Platform &bull; Secure Role-Based Logistics Access
                </p>
            </div>
        </div>

        <!-- Right Content Panel (White / Cloud White) -->
        <div class="flex-1 flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16 bg-cloud-white">
            <div class="mx-auto w-full max-w-md">
                <!-- Mobile Logo Header -->
                <div class="lg:hidden mb-8 text-center">
                    <a href="{{ route('home') }}" class="inline-block">
                        <x-application-logo variant="full" theme="dark" class="h-9 w-auto" />
                    </a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-card border border-slate-200">
                    {{ $slot }}
                </div>

                <div class="mt-6 text-center text-xs text-slate-500">
                    <a href="{{ route('home') }}" class="text-royal hover:underline font-medium">
                        &larr; Return to Live Tracking
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
