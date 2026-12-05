@php
    $unreadCount = Auth::user()->notifications()->whereNull('read_at')->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full glass-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SaniaTrace') }} | Enterprise Logistics Platform</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Inter, Plus Jakarta Sans & Fredoka (Brand Wordmark) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-dark-text antialiased glass-canvas selection:bg-royal selection:text-white">
    <div class="min-h-screen flex">

        <!-- Mobile Sidebar Overlay Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"></div>

        <!-- Floating Left Glass Sidebar -->
        <aside id="main-sidebar" class="fixed inset-y-0 left-0 lg:top-3 lg:bottom-3 lg:left-3 z-50 w-[256px] glass-sidebar text-slate-300 flex flex-col justify-between lg:rounded-2xl overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
            <div>
                <!-- Sidebar Header / Logo -->
                <div class="h-18 px-5 flex items-center justify-between border-b border-white/10">
                    <a href="{{ route('dashboard') }}" class="transition hover:opacity-95">
                        <x-application-logo variant="full" theme="light" class="h-9 w-auto" />
                    </a>
                    <button type="button" onclick="toggleSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Groups -->
                <nav class="px-3.5 py-5 space-y-6 text-xs font-medium">
                    <!-- Section 1: MAIN MENU (MENU UTAMA) -->
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400/90">
                            MAIN MENU (MENU UTAMA)
                        </div>
                        <div class="space-y-1">
                            <!-- Dashboard -->
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <!-- Shipments -->
                            <a href="{{ route('shipments.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('shipments.*') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('shipments.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <span>Shipments</span>
                                </div>
                            </a>

                            <!-- Global Map -->
                            <a href="{{ route('global-map.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('global-map.*') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('global-map.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Global Map</span>
                                </div>
                            </a>

                            <!-- Reports -->
                            <a href="{{ route('reports.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('reports.*') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reports.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Reports</span>
                                </div>
                            </a>

                            <!-- Notifications -->
                            <a href="{{ route('notifications.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('notifications.*') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('notifications.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    <span>Notifications</span>
                                </div>
                                @if ($unreadCount > 0)
                                    <span class="inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-bold rounded-full bg-coral-red text-white shadow-xs">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>

                    @if (Auth::user()->isAdmin())
                        <!-- Section 2: ADMINISTRATION (ADMINISTRASI) (Admin only) -->
                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400/90">
                                ADMINISTRATION (ADMINISTRASI)
                            </div>
                            <div class="space-y-1">
                                <!-- Carriers -->
                                <a href="{{ route('carriers.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('carriers.*') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('carriers.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>Carriers</span>
                                </a>

                                <!-- Locations / Hubs -->
                                <a href="{{ route('locations.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ (request()->routeIs('locations.*') && request('type') !== 'WAREHOUSE') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('locations.*') && request('type') !== 'WAREHOUSE') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>Locations / Hubs</span>
                                </a>

                                <!-- Warehouses -->
                                <a href="{{ route('locations.index', ['type' => 'WAREHOUSE']) }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request('type') === 'WAREHOUSE' ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request('type') === 'WAREHOUSE' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                                    </svg>
                                    <span>Warehouses</span>
                                </a>

                                <!-- Users -->
                                <a href="{{ route('users.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('users.*') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <span>Users</span>
                                </a>

                                <!-- Audit Logs -->
                                <a href="{{ route('audit-logs.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('audit-logs.*') ? 'glass-nav-active font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Audit Logs</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </nav>
            </div>

            <!-- Bottom User Profile Card -->
            <div class="p-4 border-t border-white/10 bg-white/[0.04]">
                <div class="flex items-center justify-between mb-2">
                    <div class="truncate pr-2">
                        <div class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-slate-400 truncate">{{ Auth::user()->email }}</div>
                    </div>
                    <x-role-badge :role="Auth::user()->role" />
                </div>

                <div class="mt-3 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                    <a href="{{ route('profile.edit') }}" class="text-slate-300 hover:text-white transition">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-300 hover:text-coral-red transition font-medium">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Wrapper (Floating Top Glass Bar + Frosted Glass Sheet) -->
        <div class="flex-1 flex flex-col lg:pl-[280px] p-3 sm:p-4 lg:py-3 lg:pr-3 gap-3 min-w-0">

            <!-- Floating Dark-Glass Top Utility Bar (Matched to V20 Topbar) -->
            <div class="sticky top-3 z-30 glass-topbar rounded-2xl h-14 px-4 sm:px-5 flex items-center justify-between gap-3 text-white">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-1.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Global Quick Vessel / Shipment Search -->
                    <form action="{{ route('shipments.index') }}" method="GET" class="hidden sm:flex items-center w-full max-w-md">
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-300">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text"
                                   name="search"
                                   placeholder="Search vessels, shipments, ports..."
                                   class="w-full pl-9 pr-14 py-1.5 bg-white/[0.08] hover:bg-white/[0.12] focus:bg-white/[0.14] border border-white/15 rounded-full text-xs text-white placeholder-slate-300/70 focus:outline-none focus:ring-1 focus:ring-blue-400/60 focus:border-blue-400/60 transition" />
                            <span class="absolute inset-y-0 right-2.5 flex items-center pointer-events-none">
                                <span class="px-1.5 py-0.5 rounded bg-white/10 text-[9px] font-mono text-slate-300 border border-white/10">12h SLA</span>
                            </span>
                        </div>
                    </form>
                </div>

                <!-- Right Circular Glass Icon Buttons, White '+' Quick Action & User Pill -->
                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    <div class="hidden xl:flex items-center gap-2 text-[11px] text-slate-200 bg-white/10 border border-white/15 px-3 py-1 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-sage-green animate-pulse"></span>
                        <span class="font-medium font-mono">{{ config('cargotrace.primary_route') }}</span>
                    </div>

                    <a href="{{ route('global-map.index') }}" class="w-8 h-8 rounded-full inline-flex items-center justify-center bg-white/10 hover:bg-white/20 border border-white/15 text-slate-200 hover:text-white transition" title="Global Fleet Map">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </a>

                    <a href="{{ route('notifications.index') }}" class="relative w-8 h-8 rounded-full inline-flex items-center justify-center bg-white/10 hover:bg-white/20 border border-white/15 text-slate-200 hover:text-white transition" title="Notifications">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if ($unreadCount > 0)
                            <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-coral-red ring-2 ring-[#282E50]"></span>
                        @endif
                    </a>

                    @can('create', App\Models\Shipment::class)
                        <a href="{{ route('shipments.create') }}" class="w-8 h-8 rounded-full inline-flex items-center justify-center bg-white text-[#1B2558] hover:bg-blue-50 shadow-md transition font-bold" title="New Vessel Consignment">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                        </a>
                    @endcan

                    <a href="{{ route('profile.edit') }}" class="hidden sm:inline-flex items-center gap-2 pl-1 pr-3 py-1 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 transition">
                        <span class="w-6 h-6 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-slate-950 text-[10px] font-extrabold flex items-center justify-center uppercase shadow-xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </span>
                        <div class="leading-tight text-left">
                            <div class="text-[11px] font-semibold text-white max-w-[115px] truncate">{{ Auth::user()->name }}</div>
                            <div class="text-[9px] text-slate-300/80 uppercase font-mono">{{ Auth::user()->role }}</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Main Frosted-Glass Workspace Sheet -->
            <div class="glass-main-sheet rounded-3xl flex-1 flex flex-col overflow-hidden">
                <!-- Context Header inside Frosted Glass Sheet -->
                <header class="px-5 sm:px-7 pt-6 pb-4">
                    @isset($header)
                        {{ $header }}
                    @else
                        <h1 class="font-heading font-bold text-lg text-white">SaniaTrace Operations</h1>
                    @endisset
                </header>

                <!-- Main Page Content Body -->
                <main class="flex-1 p-5 sm:p-7 pt-4">
                    <x-flash-messages />
                    {{ $slot }}
                </main>

                <!-- Frosted App Footer -->
                <footer class="px-6 py-4 text-xs flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div>
                        <strong>SaniaTrace</strong> &bull; Global Maritime Shipment Visibility &amp; Tracking Platform
                    </div>
                    <div class="flex items-center gap-3 text-slate-300/80">
                        <span>Threshold: {{ config('cargotrace.delay_threshold_hours') }}h</span>
                        <span>&bull;</span>
                        <span>{{ date('Y') }} SaniaTrace</span>
                    </div>
                </footer>
            </div>

        </div>
    </div>

    <!-- Mobile Sidebar Drawer Toggle Script -->
    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('main-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
