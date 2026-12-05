@php
    $unreadCount = Auth::user()->notifications()->whereNull('read_at')->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-cloud-white">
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
<body class="h-full font-sans text-dark-text antialiased">
    <div class="min-h-full flex">

        <!-- Mobile Sidebar Overlay Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-midnight/70 z-40 hidden lg:hidden transition-opacity"></div>

        <!-- Left Sidebar (Midnight Navy #0B1F44) -->
        <aside id="main-sidebar" class="fixed inset-y-0 left-0 z-50 w-[260px] bg-midnight text-slate-300 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out border-r border-midnight-800">
            <div>
                <!-- Sidebar Header / Logo -->
                <div class="h-18 px-6 flex items-center justify-between border-b border-midnight-800">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo variant="full" theme="light" class="h-8 w-auto" />
                    </a>
                    <button type="button" onclick="toggleSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Groups -->
                <nav class="px-3.5 py-5 space-y-6 text-xs font-medium">
                    <!-- Section 1: MAIN MENU (MENU UTAMA) -->
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            MAIN MENU (MENU UTAMA)
                        </div>
                        <div class="space-y-1">
                            <!-- Dashboard -->
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <!-- Shipments -->
                            <a href="{{ route('shipments.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('shipments.*') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('shipments.*') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <span>Shipments</span>
                                </div>
                            </a>

                            <!-- Global Map -->
                            <a href="{{ route('global-map.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('global-map.*') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('global-map.*') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Global Map</span>
                                </div>
                            </a>

                            <!-- Reports -->
                            <a href="{{ route('reports.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.*') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reports.*') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Reports</span>
                                </div>
                            </a>

                            <!-- Notifications -->
                            <a href="{{ route('notifications.index') }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('notifications.*') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('notifications.*') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    <span>Notifications</span>
                                </div>
                                @if ($unreadCount > 0)
                                    <span class="inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-bold rounded-full bg-coral-red text-white">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>

                    @if (Auth::user()->isAdmin())
                        <!-- Section 2: ADMINISTRATION (ADMINISTRASI) (Admin only) -->
                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                ADMINISTRATION (ADMINISTRASI)
                            </div>
                            <div class="space-y-1">
                                <!-- Carriers -->
                                <a href="{{ route('carriers.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('carriers.*') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('carriers.*') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>Carriers</span>
                                </a>

                                <!-- Locations / Hubs -->
                                <a href="{{ route('locations.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ (request()->routeIs('locations.*') && request('type') !== 'WAREHOUSE') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('locations.*') && request('type') !== 'WAREHOUSE') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>Locations / Hubs</span>
                                </a>

                                <!-- Warehouses -->
                                <a href="{{ route('locations.index', ['type' => 'WAREHOUSE']) }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request('type') === 'WAREHOUSE' ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request('type') === 'WAREHOUSE' ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                                    </svg>
                                    <span>Warehouses</span>
                                </a>

                                <!-- Users -->
                                <a href="{{ route('users.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('users.*') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <span>Users</span>
                                </a>

                                <!-- Audit Logs -->
                                <a href="{{ route('audit-logs.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('audit-logs.*') ? 'bg-white text-[#0B1F44] font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-[#0B1F44]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="p-4 border-t border-midnight-800 bg-midnight-950/40">
                <div class="flex items-center justify-between mb-2">
                    <div class="truncate pr-2">
                        <div class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-slate-400 truncate">{{ Auth::user()->email }}</div>
                    </div>
                    <x-role-badge :role="Auth::user()->role" />
                </div>

                <div class="mt-3 pt-3 border-t border-white/5 flex items-center justify-between text-xs">
                    <a href="{{ route('profile.edit') }}" class="text-slate-400 hover:text-white transition">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-coral-red transition font-medium">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area (Offset by 260px on desktop) -->
        <div class="flex-1 flex flex-col lg:pl-[260px] min-w-0">

            <!-- Top Context Header (#FFFFFF with border-b border-slate-200) -->
            <header class="sticky top-0 z-30 bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div>
                        @isset($header)
                            {{ $header }}
                        @else
                            <h1 class="font-heading font-bold text-lg text-midnight">SaniaTrace Operations</h1>
                        @endisset
                    </div>
                </div>

                <!-- Right Header Badges & Notification Bell -->
                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-md">
                        <span class="w-2 h-2 rounded-full bg-sage-green"></span>
                        <span class="font-medium text-slate-700 font-mono">{{ config('cargotrace.primary_route') }}</span>
                    </div>

                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-lg text-slate-500 hover:text-midnight hover:bg-slate-100 transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if ($unreadCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-coral-red"></span>
                        @endif
                    </a>
                </div>
            </header>

            <!-- Main Page Content Body -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <x-flash-messages />
                {{ $slot }}
            </main>

            <!-- Compact Admin/App Footer -->
            <footer class="px-6 py-4 bg-white border-t border-slate-200 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div>
                    <strong>SaniaTrace</strong> &bull; Global Shipment Visibility & Tracking Platform
                </div>
                <div class="flex items-center gap-3 text-slate-400">
                    <span>Threshold: {{ config('cargotrace.delay_threshold_hours') }}h</span>
                    <span>&bull;</span>
                    <span>{{ date('Y') }} SaniaTrace</span>
                </div>
            </footer>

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
