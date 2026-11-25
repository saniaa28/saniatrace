<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SaniaTrace | Global Shipment Visibility & Tracking Platform</title>

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cloud-white text-dark-text antialiased selection:bg-royal selection:text-white">

    <!-- Top Announcement Bar -->
    <div class="bg-midnight text-slate-300 text-xs py-2 px-4 border-b border-midnight-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-1">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-sage-green animate-pulse"></span>
                <span>Primary Operational Route: <strong class="text-white">{{ config('cargotrace.primary_route') }}</strong></span>
            </div>
            <div class="flex items-center gap-4 text-slate-400">
                <span>Delay Threshold: <strong class="text-white">{{ config('cargotrace.delay_threshold_hours') }}h</strong></span>
                <span>Active SLA KPI: <strong class="text-white">{{ config('cargotrace.primary_kpi') }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center">
                <x-application-logo variant="full" theme="dark" class="h-9 w-auto" />
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#live-track" class="hover:text-royal transition">Live Track</a>
                <a href="#capabilities" class="hover:text-royal transition">Capabilities</a>
                <a href="#how-it-works" class="hover:text-royal transition">Tracking Process</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @if (Route::has('login'))
                    @auth
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-slate-500 text-[11px]">User:</span>
                            <span class="font-bold text-midnight font-mono">{{ Auth::user()->name }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase font-mono {{ Auth::user()->role === 'ADMIN' ? 'bg-royal text-white' : (Auth::user()->role === 'OPERATOR' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700') }}">
                                {{ Auth::user()->role }}
                            </span>
                        </div>

                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-1 px-4 py-2 bg-midnight text-white text-xs font-semibold rounded-lg hover:bg-slate-800 transition shadow-sm">
                            <span>Dashboard</span>
                            <span>&rarr;</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-3 py-2 border border-slate-200 text-slate-600 hover:text-red-600 hover:border-red-200 hover:bg-red-50 text-xs font-semibold rounded-lg transition" title="Log Out / Ganti Akun">
                                Log Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-royal text-white text-xs font-semibold rounded-lg hover:bg-royal-700 transition shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            <span>Sign In / Login</span>
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Hero & Live Tracking Section -->
    <section id="live-track" class="relative overflow-hidden bg-gradient-to-b from-white via-cloud-white to-cloud-white py-16 lg:py-24 border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-royal-50 border border-royal-100 text-royal text-xs font-semibold mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-royal"></span>
                Global Freight Visibility Engine
            </div>

            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-6xl text-midnight tracking-tight leading-tight">
                Track Your Cargo, Anywhere, Anytime.
            </h1>

            <p class="mt-5 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                <strong class="text-midnight font-semibold">Your Cargo Journey, Connected.</strong>
                Enterprise-grade shipment visibility, real-time milestone tracking, deterministic ETA intelligence, and proactive exception management.
            </p>

            <!-- Search Tracking Bar -->
            <div class="mt-10 max-w-2xl mx-auto">
                <form action="{{ url('/#track-result') }}" method="GET" class="bg-white p-2 rounded-xl shadow-lg border border-slate-200 flex flex-col sm:flex-row gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text"
                               name="tracking_number"
                               id="tracking_number_input"
                               value="{{ $trackingNumber ?? '' }}"
                               placeholder="Enter shipment number (e.g. CT-2026-0001)"
                               required
                               class="w-full pl-11 pr-4 py-3 bg-transparent text-sm font-mono text-midnight placeholder-slate-400 focus:outline-none focus:ring-0 border-0" />
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-royal hover:bg-royal-700 text-white font-semibold text-sm rounded-lg transition shadow-sm">
                        Track Shipment
                    </button>
                </form>

                <!-- Clickable Demo Chips -->
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-500">
                    <span class="font-medium text-slate-700">Quick Test Samples:</span>
                    @foreach ($sampleShipments as $sample)
                        <a href="{{ url('/?tracking_number=' . $sample->shipment_number . '#track-result') }}"
                           class="font-mono px-2.5 py-1 rounded bg-white hover:bg-slate-100 border border-slate-200 text-royal transition">
                            {{ $sample->shipment_number }}
                            @if ($sample->is_delayed)
                                <span class="text-coral-red font-sans font-bold">(!)</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <!-- Portal Access Bar -->
                <div class="mt-5 pt-4 border-t border-slate-200/80 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-500">
                    <span>Portal Akses & Manajemen:</span>
                    @auth
                        <span class="inline-flex items-center gap-1.5 font-medium text-slate-700 bg-white px-2.5 py-1 rounded-md border border-slate-200 shadow-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Sedang login sebagai <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role }})</span>
                        </span>
                        <a href="{{ url('/dashboard') }}" class="font-bold text-royal hover:underline inline-flex items-center gap-0.5">
                            Buka Dashboard &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="font-bold text-royal hover:underline inline-flex items-center gap-1 bg-white px-2.5 py-1 rounded-md border border-slate-200 shadow-xs">
                            <svg class="w-3.5 h-3.5 text-royal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            <span>Masuk ke Halaman Login (Admin / Operator / Customer) &rarr;</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Public Tracking Result Display -->
            <div id="track-result" class="mt-12 text-left">
                @if ($hasSearched)
                    @if ($trackedShipment)
                        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 sm:p-8">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 border-b border-slate-100 gap-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h2 class="font-heading font-bold text-2xl text-midnight font-mono">
                                            {{ $trackedShipment->shipment_number }}
                                        </h2>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $trackedShipment->transport_mode_details['class'] }}">
                                            <span>{{ $trackedShipment->transport_mode_details['icon'] }}</span>
                                            <span>{{ $trackedShipment->transport_mode_details['label'] }}</span>
                                        </span>
                                        <x-status-badge :status="$trackedShipment->current_status" />
                                        @if ($trackedShipment->is_delayed)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-coral-red border border-red-200">
                                                Delayed (+{{ rtrim(rtrim(number_format((float) $trackedShipment->delay_hours, 2), '0'), '.') }}h)
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Carrier: <span class="font-semibold text-slate-800">{{ $trackedShipment->carrier->name }}</span> ({{ $trackedShipment->carrier->code }}) &bull; Armada: <span class="font-medium text-slate-700">{{ $trackedShipment->transport_mode_details['vehicle_type'] }}</span>
                                    </p>
                                </div>

                                <div class="sm:text-right">
                                    <div class="text-xs font-semibold uppercase text-slate-500">Estimated Arrival (ETA)</div>
                                    <div class="text-lg font-bold font-mono text-midnight mt-0.5">
                                        {{ $trackedShipment->estimated_arrival->format('d M Y, H:i') }} UTC
                                    </div>
                                    <div class="text-xs text-slate-400">Target SLA: {{ $trackedShipment->expected_arrival->format('d M Y') }}</div>
                                </div>
                            </div>

                            <!-- Route Visual Banner -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 my-6 p-4 bg-cloud-white rounded-lg border border-slate-100">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-50 border border-indigo-200 text-royal flex items-center justify-center font-bold text-xs shrink-0">
                                        A
                                    </div>
                                    <div>
                                        <div class="text-xs uppercase font-semibold text-slate-400">Origin Port / Hub</div>
                                        <div class="font-bold text-slate-900 text-sm">{{ $trackedShipment->originLocation->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $trackedShipment->originLocation->country }} ({{ $trackedShipment->originLocation->code }})</div>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-200 text-sage-green flex items-center justify-center font-bold text-xs shrink-0">
                                        B
                                    </div>
                                    <div>
                                        <div class="text-xs uppercase font-semibold text-slate-400">Destination Port / Hub</div>
                                        <div class="font-bold text-slate-900 text-sm">{{ $trackedShipment->destinationLocation->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $trackedShipment->destinationLocation->country }} ({{ $trackedShipment->destinationLocation->code }})</div>
                                    </div>
                                </div>
                            </div>

                            @if ($trackedShipment->is_delayed && $trackedShipment->delay_reason)
                                <div class="mb-6 p-3 bg-red-50 border border-red-200 rounded-md text-xs text-red-800">
                                    <strong>Delay Reason:</strong> {{ $trackedShipment->delay_reason }}
                                </div>
                            @endif

                            <!-- Milestones Timeline -->
                            <div>
                                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500 mb-4">Milestone Progress</h3>
                                <ol class="relative border-s border-slate-200 ms-3 space-y-5">
                                    @foreach ($trackedShipment->trackingEvents as $event)
                                        <li class="ms-6">
                                            <span class="absolute flex items-center justify-center w-3 h-3 bg-royal rounded-full -start-1.5 ring-4 ring-white"></span>
                                            <div class="flex flex-wrap items-center justify-between gap-1">
                                                <div class="flex items-center gap-2">
                                                    <x-status-badge :status="$event->status" />
                                                    <span class="text-xs font-semibold text-slate-900">{{ $event->event_type }}</span>
                                                    <span class="text-xs text-slate-500">&bull; {{ $event->location_name }}</span>
                                                </div>
                                                <time class="text-xs font-mono text-slate-400">{{ $event->event_timestamp->format('Y-m-d H:i') }}</time>
                                            </div>
                                            @if ($event->description)
                                                <p class="mt-1 text-xs text-slate-600">{{ $event->description }}</p>
                                            @endif
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-xl shadow-md border border-slate-200 p-8 text-center max-w-xl mx-auto">
                            <div class="w-12 h-12 rounded-full bg-red-50 text-coral-red flex items-center justify-center mx-auto mb-3">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-midnight">Shipment Not Found</h3>
                            <p class="text-xs text-slate-500 mt-1">
                                No record found matching shipment number <span class="font-mono font-semibold text-midnight">{{ $trackingNumber }}</span>. Please verify your reference or try one of the demo samples above.
                            </p>
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </section>

    <!-- Platform Capabilities Section -->
    <section id="capabilities" class="py-20 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold uppercase tracking-wider text-royal">Enterprise Capabilities</span>
                <h2 class="mt-2 font-heading font-extrabold text-3xl sm:text-4xl text-midnight tracking-tight">
                    Engineered for International Logistics
                </h2>
                <p class="mt-4 text-slate-600 text-sm sm:text-base">
                    SaniaTrace delivers end-to-end multi-modal visibility, deterministic milestone automation, and operational SLA adherence across oceans and borders.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card 1 -->
                <div class="bg-cloud-white p-6 rounded-xl border border-slate-200 shadow-card hover:shadow-card-hover transition">
                    <div class="w-10 h-10 rounded-lg bg-royal-100 text-royal flex items-center justify-center mb-4">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-midnight">Lifecycle Control</h3>
                    <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                        Deterministic state machine enforcement guarantees strict transition progression from creation through terminal delivery with immutable audit trails.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-cloud-white p-6 rounded-xl border border-slate-200 shadow-card hover:shadow-card-hover transition">
                    <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center mb-4">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-midnight">Milestone Timeline</h3>
                    <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                        Chronological tracking event logging at strategic maritime and aviation hubs with accurate geographical coordinates and dispatch actor verification.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-cloud-white p-6 rounded-xl border border-slate-200 shadow-card hover:shadow-card-hover transition">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-warning-amber flex items-center justify-center mb-4">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-midnight">ETA & Delay Intelligence</h3>
                    <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                        Configurable delay threshold detection (default {{ config('cargotrace.delay_threshold_hours') }}h) automatically flags delayed consignments and notifies consignees.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="bg-cloud-white p-6 rounded-xl border border-slate-200 shadow-card hover:shadow-card-hover transition">
                    <div class="w-10 h-10 rounded-lg bg-red-100 text-coral-red flex items-center justify-center mb-4">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-midnight">Exception Resolution</h3>
                    <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                        Centralized issue triage for customs holds, weather delays, and berth congestion with severity scoring and timestamped resolution tracking.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How Tracking Works Section -->
    <section id="how-it-works" class="py-20 bg-cloud-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold uppercase tracking-wider text-royal">Deterministic Process</span>
                <h2 class="mt-2 font-heading font-extrabold text-3xl sm:text-4xl text-midnight tracking-tight">
                    How Shipment Lifecycle Tracking Works
                </h2>
                <p class="mt-4 text-slate-600 text-sm">
                    Every consignment moves through 5 rigorous operational checkpoints governed by server-side policy validation.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-5 gap-4 relative">
                <!-- Step 1 -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 text-center relative">
                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center mx-auto mb-3">1</div>
                    <span class="text-xs font-bold font-mono uppercase px-2 py-0.5 rounded bg-gray-100 text-gray-800">CREATED</span>
                    <h4 class="font-heading font-bold text-sm text-midnight mt-3">Manifest Logged</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Cargo weights, dimensions, and customer assigned.</p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 text-center relative">
                    <div class="w-8 h-8 rounded-full bg-indigo-50 text-royal font-bold text-xs flex items-center justify-center mx-auto mb-3">2</div>
                    <span class="text-xs font-bold font-mono uppercase px-2 py-0.5 rounded bg-indigo-100 text-indigo-800">BOOKED</span>
                    <h4 class="font-heading font-bold text-sm text-midnight mt-3">Carrier Allocated</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Vessel or flight space confirmed with global carrier.</p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 text-center relative">
                    <div class="w-8 h-8 rounded-full bg-cyan-50 text-cyan-700 font-bold text-xs flex items-center justify-center mx-auto mb-3">3</div>
                    <span class="text-xs font-bold font-mono uppercase px-2 py-0.5 rounded bg-cyan-100 text-cyan-800">PICKED_UP</span>
                    <h4 class="font-heading font-bold text-sm text-midnight mt-3">Origin Gated-In</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Container loaded at origin port or airport facility.</p>
                </div>

                <!-- Step 4 -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 text-center relative">
                    <div class="w-8 h-8 rounded-full bg-amber-50 text-warning-amber font-bold text-xs flex items-center justify-center mx-auto mb-3">4</div>
                    <span class="text-xs font-bold font-mono uppercase px-2 py-0.5 rounded bg-amber-100 text-amber-800">IN_TRANSIT</span>
                    <h4 class="font-heading font-bold text-sm text-midnight mt-3">En Route</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Deep-sea voyage or international flight in progress.</p>
                </div>

                <!-- Step 5 -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 text-center relative">
                    <div class="w-8 h-8 rounded-full bg-emerald-50 text-sage-green font-bold text-xs flex items-center justify-center mx-auto mb-3">5</div>
                    <span class="text-xs font-bold font-mono uppercase px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">DELIVERED</span>
                    <h4 class="font-heading font-bold text-sm text-midnight mt-3">Consignee POD</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Final terminal discharge & customs release confirmed.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Professional Midnight Navy Footer -->
    <footer class="bg-midnight text-slate-400 py-12 border-t border-midnight-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 pb-8 border-b border-midnight-800">
                <div class="md:col-span-2 space-y-3">
                    <x-application-logo variant="full" theme="light" class="h-9 w-auto" />
                    <p class="text-xs text-slate-400 max-w-sm leading-relaxed">
                        <strong>Track. Monitor. Deliver.</strong> Enterprise-grade global shipment visibility platform delivering end-to-end transparency across maritime and air logistics corridors.
                    </p>
                </div>

                <div>
                    <h5 class="text-xs font-semibold uppercase text-white tracking-wider mb-3">Platform</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#live-track" class="hover:text-white transition">Live Tracking</a></li>
                        <li><a href="#capabilities" class="hover:text-white transition">Platform Capabilities</a></li>
                        <li><a href="#how-it-works" class="hover:text-white transition">Tracking Lifecycle</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Sign In</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="text-xs font-semibold uppercase text-white tracking-wider mb-3">System Metrics</h5>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li>Primary: <span class="text-white">{{ config('cargotrace.primary_route') }}</span></li>
                        <li>Threshold: <span class="text-white">{{ config('cargotrace.delay_threshold_hours') }} Hours</span></li>
                        <li>Exception: <span class="text-white">{{ config('cargotrace.primary_exception') }}</span></li>
                        <li>KPI Target: <span class="text-white">{{ config('cargotrace.primary_kpi') }}</span></li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
                <div>
                    &copy; {{ date('Y') }} SaniaTrace Logistics Technologies. All rights reserved.
                </div>
                <div class="flex items-center gap-4">
                    <span>Web Programming 2 Final Project</span>
                    <span>&bull;</span>
                    <span class="text-slate-400">Laravel 12 & Tailwind CSS</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
