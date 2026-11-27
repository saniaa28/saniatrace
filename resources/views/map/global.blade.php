<x-app-layout>
    <!-- Leaflet.js CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <style>
        #global-fleet-map, #global-map {
            height: 620px !important;
            min-height: 550px !important;
            width: 100% !important;
            display: block !important;
            background-color: #AAD3DF !important;
        }
        .leaflet-container {
            height: 620px !important;
            min-height: 550px !important;
            width: 100% !important;
            background-color: #AAD3DF !important;
        }
        .custom-fleet-pin-wrapper {
            background: transparent !important;
            border: none !important;
            overflow: visible !important;
        }
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(11, 31, 68, 0.15), 0 8px 10px -6px rgba(11, 31, 68, 0.1);
        }
        .leaflet-popup-content a.popup-details-btn,
        .leaflet-popup-content a.popup-details-btn:hover,
        .leaflet-popup-content a.popup-details-btn:focus,
        .leaflet-popup-content a.popup-details-btn:visited,
        .leaflet-popup-content a.popup-details-btn span {
            color: #ffffff !important;
            text-decoration: none !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight flex items-center gap-2.5">
                    <svg class="w-6 h-6 text-royal shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Global Fleet Visibility Map</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Live geospatial tracking across active maritime corridors, transshipment hubs, and international arrival ports.
                </p>
            </div>

            <!-- Action Controls: Auto-refresh & Refresh Button -->
            <div class="flex items-center gap-3">
                <label class="hidden sm:inline-flex items-center gap-1.5 text-slate-600 cursor-pointer text-xs bg-white border border-slate-200 px-3 py-1.5 rounded-lg shadow-xs">
                    <input type="checkbox" id="auto-refresh-toggle" class="rounded border-slate-300 text-royal shadow-xs focus:ring-royal w-3.5 h-3.5">
                    <span class="text-[11px] font-medium">Auto-refresh (30s)</span>
                </label>

                <button type="button"
                        id="refresh-fleet-btn"
                        onclick="refreshFleetData()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-royal hover:bg-blue-700 text-white rounded-lg font-semibold text-xs transition shadow-xs">
                    <svg id="refresh-icon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Refresh Fleet Positions</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Top Fleet Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <!-- Total Visible -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Consignments</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-midnight tabular-nums" id="stat-total">
                        {{ $summary['total'] }}
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Tracked</span>
                </div>
            </div>

            <!-- In Transit / On Schedule -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-royal"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-royal">In Transit</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-royal tabular-nums" id="stat-in-transit">
                        {{ $summary['in_transit'] }}
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Moving</span>
                </div>
            </div>

            <!-- Delayed -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-warning-amber"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-warning-amber">Delayed</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-warning-amber tabular-nums" id="stat-delayed">
                        {{ $summary['delayed'] }}
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Behind ETA</span>
                </div>
            </div>

            <!-- Active Exceptions -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-coral-red"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-coral-red">Exceptions</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-coral-red tabular-nums" id="stat-exceptions">
                        {{ $summary['exceptions'] }}
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Active</span>
                </div>
            </div>

            <!-- Delivered -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card col-span-2 md:col-span-1">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-sage-green"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-sage-green">Delivered</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-sage-green tabular-nums" id="stat-delivered">
                        {{ $summary['delivered'] }}
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Completed</span>
                </div>
            </div>
        </div>

        <!-- Global Fleet Map Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card p-5">

            <!-- Interactive Map Search Bar & Quick Location Finder -->
            <div class="relative mb-4" id="map-search-container">
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 text-royal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           id="map-search-input"
                           value="{{ $initialSearch ?? '' }}"
                           placeholder="Cari pengiriman (cth: CT-2026-0001), armada/kapal/pesawat/truk, rute asal & tujuan, atau lokasi..."
                           autocomplete="off"
                           class="w-full pl-10 pr-24 py-2.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-royal/30 focus:border-royal transition shadow-xs" />
                    
                    <!-- Search Controls: Clear & Shortcut Badge -->
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center gap-1.5">
                        <button type="button"
                                id="map-search-clear-btn"
                                onclick="clearMapSearch()"
                                class="hidden p-1 text-slate-400 hover:text-slate-700 rounded-md hover:bg-slate-100 transition"
                                title="Reset pencarian (Esc)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <span class="hidden sm:inline-flex items-center px-1.5 py-0.5 text-[10px] font-mono font-medium text-slate-400 bg-slate-200/60 rounded border border-slate-300/60 select-none" title="Tekan Ctrl+K atau / untuk mulai mencari">
                            Ctrl K
                        </span>
                    </div>
                </div>

                <!-- Active Location Focus Alert Banner -->
                <div id="active-search-indicator" class="hidden mt-2 p-2.5 rounded-xl bg-royal-50 border border-royal-100 flex items-center justify-between text-xs text-royal transition">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2 h-2 rounded-full bg-royal animate-ping shrink-0"></span>
                        <span id="active-search-text" class="font-medium text-royal-900 truncate"></span>
                    </div>
                    <button type="button"
                            onclick="clearMapSearch()"
                            class="shrink-0 font-bold hover:underline text-royal-700 hover:text-royal-900 flex items-center gap-1 text-[11px] bg-white px-2.5 py-1 rounded-md border border-royal-200 shadow-xs ml-2">
                        <span>Tampilkan Semua Armada</span>
                        <span>&times;</span>
                    </button>
                </div>

                <!-- Autocomplete Dropdown Menu -->
                <div id="map-search-dropdown"
                     class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-2xl z-[1200] max-h-84 overflow-y-auto divide-y divide-slate-100">
                    <!-- Populated dynamically via JavaScript -->
                </div>
            </div>

            <!-- Filter Pills Bar & Counter -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-4 mb-4 border-b border-slate-100 gap-3">
                <!-- Status Filter Pills -->
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-1">Filter Fleet:</span>
                    <button type="button"
                            onclick="setFilter('all')"
                            id="filter-btn-all"
                            class="px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-royal text-white shadow-xs">
                        All (<span id="pill-count-all">{{ $summary['total'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('in_transit')"
                            id="filter-btn-in_transit"
                            class="px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        In Transit (<span id="pill-count-in_transit">{{ $summary['in_transit'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('delayed')"
                            id="filter-btn-delayed"
                            class="px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        Delayed (<span id="pill-count-delayed">{{ $summary['delayed'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('exception')"
                            id="filter-btn-exception"
                            class="px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        With Exceptions (<span id="pill-count-exception">{{ $summary['exceptions'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('delivered')"
                            id="filter-btn-delivered"
                            class="px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        Delivered (<span id="pill-count-delivered">{{ $summary['delivered'] }}</span>)
                    </button>
                </div>

                <!-- Moda Filter Tabs & Counter -->
                <div class="flex flex-wrap items-center justify-between md:justify-end gap-2 sm:gap-3">
                    <div class="flex items-center gap-1 bg-slate-100 p-0.5 rounded-lg border border-slate-200">
                        <button type="button"
                                onclick="setModa('all')"
                                id="moda-btn-all"
                                class="px-2.5 py-1 rounded-md text-xs font-bold transition moda-pill bg-white text-slate-800 shadow-xs">
                            Semua Moda
                        </button>
                        <button type="button"
                                onclick="setModa('OCEAN')"
                                id="moda-btn-ocean"
                                class="px-2 py-1 rounded-md text-xs font-semibold transition moda-pill text-slate-600 hover:text-slate-900">
                            ⚓ Laut
                        </button>
                        <button type="button"
                                onclick="setModa('AIR')"
                                id="moda-btn-air"
                                class="px-2 py-1 rounded-md text-xs font-semibold transition moda-pill text-slate-600 hover:text-slate-900">
                            ✈️ Udara
                        </button>
                        <button type="button"
                                onclick="setModa('LAND')"
                                id="moda-btn-land"
                                class="px-2 py-1 rounded-md text-xs font-semibold transition moda-pill text-slate-600 hover:text-slate-900">
                            🚛 Darat
                        </button>
                    </div>

                    <div class="text-xs text-slate-500 font-medium">
                        Showing <span id="visible-count" class="font-bold text-midnight font-mono">0</span> plotted
                    </div>
                </div>
            </div>

            <!-- Leaflet Map Container with Floating Satellite & Regional Controls -->
            <div class="relative w-full rounded-xl overflow-hidden border border-slate-200 shadow-card" style="height: 620px !important; min-height: 620px !important;">
                <!-- Top-Right Floating Satellite Layer Switcher -->
                <div class="absolute top-3 right-3 z-[500] flex items-center bg-slate-900/85 backdrop-blur-md rounded-xl p-1 shadow-lg border border-white/20">
                    <button type="button"
                            id="layer-btn-satellite"
                            onclick="switchBaseLayer('satellite')"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 bg-royal text-white shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Satelit</span>
                    </button>
                    <button type="button"
                            id="layer-btn-street"
                            onclick="switchBaseLayer('street')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition flex items-center gap-1.5 bg-transparent">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        <span>Peta Standar</span>
                    </button>
                </div>

                <!-- Top-Left Floating Controls: Regional Presets + Smart Route Mode Toggle -->
                <div class="absolute top-3 left-14 z-[500] hidden sm:flex items-center gap-1.5 bg-slate-900/85 backdrop-blur-md rounded-xl p-1 shadow-lg border border-white/20">
                    <button type="button"
                            onclick="focusRegion('nusantara')"
                            id="region-btn-nusantara"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-white bg-white/20 transition flex items-center gap-1">
                        <span>Fokus Nusantara (ID)</span>
                    </button>
                    <button type="button"
                            onclick="focusRegion('global')"
                            id="region-btn-global"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition flex items-center gap-1">
                        <span>Koridor Global</span>
                    </button>

                    <span class="w-px h-4 bg-white/20 mx-0.5"></span>

                    <!-- Smart Route Declutter Toggle -->
                    <button type="button"
                            onclick="toggleRouteDisplayMode()"
                            id="route-display-toggle-btn"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-amber-300 hover:text-white transition flex items-center gap-1.5"
                            title="Klik untuk beralih antara fokus rute terpilih atau tampilkan semua jalur">
                        <span id="route-mode-icon">🎯</span>
                        <span id="route-mode-text">Rute Terpilih</span>
                    </button>
                </div>

                <div id="global-fleet-map" class="w-full z-10" style="height: 620px !important; min-height: 620px !important; width: 100% !important; display: block !important; background-color: #AAD3DF;"></div>
            </div>

            <!-- Map Legend -->
            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-500 gap-4">
                <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-royal inline-block ring-2 ring-blue-100"></span>
                        <span class="font-medium text-slate-700">In Transit / On Schedule</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-warning-amber inline-block ring-2 ring-amber-100 animate-pulse"></span>
                        <span class="font-medium text-slate-700">Delayed (+Hours)</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-coral-red inline-block ring-2 ring-red-100 animate-pulse"></span>
                        <span class="font-medium text-slate-700">Active Exception Hold</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-sage-green inline-block ring-2 ring-emerald-100"></span>
                        <span class="font-medium text-slate-700">Delivered</span>
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-4 text-[11px] font-medium border-t sm:border-t-0 sm:border-l border-slate-200 pt-2 sm:pt-0 sm:pl-4">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1 text-slate-700 font-semibold">
                            <span class="text-sm">⚓</span>
                            <span>Laut</span>
                        </span>
                        <span class="inline-flex items-center gap-1 text-slate-700 font-semibold">
                            <span class="text-sm">✈️</span>
                            <span>Udara</span>
                        </span>
                        <span class="inline-flex items-center gap-1 text-slate-700 font-semibold">
                            <span class="text-sm">🚛</span>
                            <span>Darat</span>
                        </span>
                    </div>

                    <div class="flex items-center gap-3 border-l border-slate-200 pl-3">
                        <span class="inline-flex items-center gap-1.5 text-slate-700 font-semibold" title="Rute yang telah dilalui armada">
                            <span class="w-4 h-1 bg-emerald-500 rounded-full inline-block"></span>
                            <span>Sudah Ditempuh</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-slate-700 font-semibold" title="Estimasi rute berikutnya menuju tujuan">
                            <span class="w-4 border-b-2 border-dashed border-slate-400 inline-block"></span>
                            <span>Menuju Tujuan</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Global Fleet Map Script -->
    <script>
        let globalMap = null;
        let markersLayer = null;
        let routesLayer = null;
        let streetLayer = null;
        let satelliteHybridGroup = null;
        let allFleetData = [];
        let markersMap = new Map();
        let currentFilter = 'all'; // 'all', 'in_transit', 'delayed', 'exception', 'delivered'
        let currentModa = 'all';   // 'all', 'OCEAN', 'AIR', 'LAND'
        let showAllRoutes = false; // Default: clean focused mode (only show selected/hovered route)
        let selectedShipmentId = null;
        let activeSearchFilter = '';
        let initialSearchQuery = @json($initialSearch ?? '');
        let autoRefreshInterval = null;

        const fleetDataUrl = "{{ route('global-map.data') }}";

        document.addEventListener('DOMContentLoaded', () => {
            initGlobalMap();
            initMapSearch();

            const autoToggle = document.getElementById('auto-refresh-toggle');
            if (autoToggle) {
                autoToggle.addEventListener('change', (e) => {
                    if (e.target.checked) {
                        autoRefreshInterval = setInterval(refreshFleetData, 30000);
                    } else if (autoRefreshInterval) {
                        clearInterval(autoRefreshInterval);
                        autoRefreshInterval = null;
                    }
                });
            }
        });

        function getTransportIconSvg(mode) {
            if (mode === 'AIR') {
                return `<svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>`;
            } else if (mode === 'LAND') {
                return `<svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M18 1c-2.76 0-5 2.24-5 5v1H4c-1.1 0-2 .9-2 2v9c0 1.1.9 2 2 2h1.18c.41 1.16 1.52 2 2.82 2s2.41-.84 2.82-2h4.36c.41 1.16 1.52 2 2.82 2s2.41-.84 2.82-2H22c1.1 0 2-.9 2-2v-7l-3-4h-3V6c0-2.76-2.24-5-5-5zm0 2c1.66 0 3 1.34 3 3v1h-6V6c0-1.66 1.34-3 3-3zM4 9h7v7H4V9zm9 7V9h3v3h4l1.5 2V16H13zm-5 4c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm10 0c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/></svg>`;
            } else {
                return `<svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a3 3 0 00-3 3c0 .35.07.69.19 1H4a1 1 0 00-1 1v1a1 1 0 001 1h1.08c.5 4.3 3.65 7.73 7.92 8.7V20H9a1 1 0 100 2h6a1 1 0 100-2h-3v-3.3c4.27-.97 7.42-4.4 7.92-8.7H21a1 1 0 001-1V7a1 1 0 00-1-1h-5.19c.12-.31.19-.65.19-1a3 3 0 00-3-3zm0 2a1 1 0 110 2 1 1 0 010-2z"/></svg>`;
            }
        }

        function createFleetPin(shipment, color, isPulsing = false, isSelected = false) {
            const label = shipment.marker_label || shipment.shipment_number;
            const mode = shipment.transport_mode || 'OCEAN';
            const iconSvg = getTransportIconSvg(mode);
            const isZoomed = globalMap && globalMap.getZoom() >= 7;

            const pulseHtml = isPulsing
                ? `<span class="absolute -inset-1 rounded-full animate-ping opacity-60" style="background-color: ${color};"></span>`
                : '';

            // Anti-collision: labels only show permanently when zoomed in (zoom >= 7) OR when pin is selected.
            // When zoomed out, labels smoothly appear on hover without stacking/colliding!
            const labelVisibilityClass = (isZoomed || isSelected)
                ? 'opacity-100 scale-100'
                : 'opacity-0 scale-95 group-hover:opacity-100 group-hover:scale-100';

            return L.divIcon({
                className: 'custom-fleet-pin-wrapper',
                html: `
                    <div class="fleet-pin-container relative flex flex-col items-center justify-center cursor-pointer select-none group transform hover:scale-115 transition-all -translate-x-1/2 -translate-y-1/2 ${isSelected ? 'z-[1000] scale-110' : 'hover:z-[999]'}" style="width: max-content;">
                        <div class="relative flex items-center justify-center w-7 h-7 sm:w-8 sm:h-8 rounded-full shadow-md border-2 border-white transition-all group-hover:ring-4 group-hover:ring-white/70" style="background-color: ${color};">
                            ${pulseHtml}
                            ${iconSvg}
                        </div>
                        <div class="fleet-pin-label mt-1 px-2.5 py-0.5 rounded-full bg-slate-900/95 backdrop-blur-md text-white text-[10px] font-bold tracking-tight shadow-md border border-white/25 whitespace-nowrap transition-all duration-200 pointer-events-none ${labelVisibilityClass}">
                            ${label}
                        </div>
                    </div>
                `,
                iconSize: [28, 28],
                iconAnchor: [14, 14],
                popupAnchor: [0, -20],
            });
        }

        async function initGlobalMap() {
            const mapContainer = document.getElementById('global-fleet-map');
            if (!mapContainer) return;

            // Global centered view defaults (Defaults to Nusantara archipelago at clean zoom 5)
            globalMap = L.map('global-fleet-map', {
                scrollWheelZoom: true,
                minZoom: 2,
                maxZoom: 18,
                maxBounds: [[-85, -180], [85, 180]],
                maxBoundsViscosity: 1.0,
                worldCopyJump: false,
            }).setView([-2.0, 118.0], 5);

            // 1. Esri World Imagery (High-Resolution Satellite Earth View)
            const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                minZoom: 2,
                maxZoom: 18,
                noWrap: true,
                bounds: [[-85, -180], [85, 180]],
                attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
            });

            // 2. Esri World Boundaries and Places (Borders, Oceans & Cities Overlay)
            const labelsLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                minZoom: 2,
                maxZoom: 18,
                noWrap: true,
                bounds: [[-85, -180], [85, 180]],
                opacity: 0.95
            });

            satelliteHybridGroup = L.layerGroup([satelliteLayer, labelsLayer]);

            // 3. OpenStreetMap Streets Layer (For Standard Map Switch)
            streetLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                minZoom: 2,
                maxZoom: 18,
                noWrap: true,
                bounds: [[-85, -180], [85, 180]],
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
            });

            // Default: Satellite Earth Hybrid
            satelliteHybridGroup.addTo(globalMap);

            routesLayer = L.layerGroup().addTo(globalMap);
            markersLayer = L.layerGroup().addTo(globalMap);

            // Close selection on map background click
            globalMap.on('click', () => {
                if (selectedShipmentId !== null) {
                    selectedShipmentId = null;
                    renderFilteredMarkers();
                }
            });

            // Auto-update label visibility when user zooms in or out
            globalMap.on('zoomend', () => {
                renderFilteredMarkers();
            });

            window.addEventListener('resize', () => {
                if (globalMap) {
                    setTimeout(() => globalMap.invalidateSize(), 200);
                }
            });

            await refreshFleetData();
        }

        function switchBaseLayer(type) {
            if (!globalMap || !satelliteHybridGroup || !streetLayer) return;

            const satBtn = document.getElementById('layer-btn-satellite');
            const streetBtn = document.getElementById('layer-btn-street');

            if (type === 'satellite') {
                if (globalMap.hasLayer(streetLayer)) globalMap.removeLayer(streetLayer);
                if (!globalMap.hasLayer(satelliteHybridGroup)) satelliteHybridGroup.addTo(globalMap);

                if (satBtn) satBtn.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 bg-royal text-white shadow-xs';
                if (streetBtn) streetBtn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition flex items-center gap-1.5 bg-transparent';
            } else {
                if (globalMap.hasLayer(satelliteHybridGroup)) globalMap.removeLayer(satelliteHybridGroup);
                if (!globalMap.hasLayer(streetLayer)) streetLayer.addTo(globalMap);

                if (satBtn) satBtn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition flex items-center gap-1.5 bg-transparent';
                if (streetBtn) streetBtn.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 bg-royal text-white shadow-xs';
            }
        }

        function focusRegion(region) {
            if (!globalMap) return;
            const regNusantaraBtn = document.getElementById('region-btn-nusantara');
            const regGlobalBtn = document.getElementById('region-btn-global');

            if (region === 'nusantara') {
                globalMap.flyTo([-2.2, 118.0], 5, { duration: 1.2 });
                if (regNusantaraBtn) regNusantaraBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold text-white bg-white/20 transition flex items-center gap-1';
                if (regGlobalBtn) regGlobalBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition flex items-center gap-1';
            } else {
                globalMap.flyTo([15.0, 60.0], 3, { duration: 1.2 });
                if (regNusantaraBtn) regNusantaraBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition flex items-center gap-1';
                if (regGlobalBtn) regGlobalBtn.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold text-white bg-white/20 transition flex items-center gap-1';
            }
        }

        function toggleRouteDisplayMode() {
            showAllRoutes = !showAllRoutes;
            const iconEl = document.getElementById('route-mode-icon');
            const textEl = document.getElementById('route-mode-text');
            const btnEl = document.getElementById('route-display-toggle-btn');

            if (showAllRoutes) {
                if (iconEl) iconEl.innerText = '🌐';
                if (textEl) textEl.innerText = 'Semua Rute Aktif';
                if (btnEl) btnEl.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold text-emerald-300 bg-white/10 transition flex items-center gap-1.5';
            } else {
                if (iconEl) iconEl.innerText = '🎯';
                if (textEl) textEl.innerText = 'Rute Terpilih';
                if (btnEl) btnEl.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold text-amber-300 hover:text-white transition flex items-center gap-1.5';
            }

            renderFilteredMarkers();
        }

        function setFilter(filter) {
            currentFilter = filter;

            document.querySelectorAll('.filter-pill').forEach(btn => {
                btn.className = 'px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200';
            });

            const activeBtn = document.getElementById(`filter-btn-${filter}`);
            if (activeBtn) {
                activeBtn.className = 'px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-royal text-white shadow-xs';
            }

            renderFilteredMarkers();
        }

        function setModa(moda) {
            currentModa = moda;

            document.querySelectorAll('.moda-pill').forEach(btn => {
                btn.className = 'px-2 sm:px-2.5 py-1 rounded-md text-xs font-semibold transition moda-pill text-slate-600 hover:text-slate-900';
            });

            const targetKey = moda === 'all' ? 'all' : moda.toLowerCase();
            const activeModaBtn = document.getElementById(`moda-btn-${targetKey}`);
            if (activeModaBtn) {
                activeModaBtn.className = 'px-2.5 py-1 rounded-md text-xs font-bold transition moda-pill bg-white text-slate-800 shadow-xs';
            }

            // Auto-focus region if user picks Darat (Land is all in Java/Europe)
            if (moda === 'LAND' && globalMap) {
                focusRegion('nusantara');
            }

            renderFilteredMarkers();
        }

        async function refreshFleetData() {
            const refreshBtn = document.getElementById('refresh-fleet-btn');
            const refreshIcon = document.getElementById('refresh-icon');

            if (refreshIcon) refreshIcon.classList.add('animate-spin');

            try {
                const response = await fetch(fleetDataUrl, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) throw new Error('Failed to load fleet data');

                const data = await response.json();
                allFleetData = data.fleet || [];

                updateSummaryStats(data.summary);
                renderFilteredMarkers();

                // Auto-focus on initial search query if provided via URL param (?search=... or ?shipment=...)
                if (initialSearchQuery && initialSearchQuery.trim() !== '') {
                    const q = initialSearchQuery;
                    initialSearchQuery = '';
                    setTimeout(() => {
                        selectShipmentFromSearchQuery(q);
                    }, 400);
                }
            } catch (err) {
                console.warn('Fleet data refresh error:', err);
            } finally {
                if (refreshIcon) {
                    setTimeout(() => refreshIcon.classList.remove('animate-spin'), 600);
                }
            }
        }

        function updateSummaryStats(summary) {
            if (!summary) return;

            const totalEl = document.getElementById('stat-total');
            const inTransitEl = document.getElementById('stat-in-transit');
            const delayedEl = document.getElementById('stat-delayed');
            const exceptionsEl = document.getElementById('stat-exceptions');
            const deliveredEl = document.getElementById('stat-delivered');

            if (totalEl) totalEl.innerText = summary.total;
            if (inTransitEl) inTransitEl.innerText = summary.in_transit;
            if (delayedEl) delayedEl.innerText = summary.delayed;
            if (exceptionsEl) exceptionsEl.innerText = summary.exceptions;
            if (deliveredEl) deliveredEl.innerText = summary.delivered;

            const pillAll = document.getElementById('pill-count-all');
            const pillInTransit = document.getElementById('pill-count-in_transit');
            const pillDelayed = document.getElementById('pill-count-delayed');
            const pillException = document.getElementById('pill-count-exception');
            const pillDelivered = document.getElementById('pill-count-delivered');

            if (pillAll) pillAll.innerText = summary.total;
            if (pillInTransit) pillInTransit.innerText = summary.in_transit;
            if (pillDelayed) pillDelayed.innerText = summary.delayed;
            if (pillException) pillException.innerText = summary.exceptions;
            if (pillDelivered) pillDelivered.innerText = summary.delivered;
        }

        function drawShipmentTrajectory(shipment, isHighlighted = false) {
            if (!shipment.origin || shipment.origin.latitude === null || !shipment.destination || shipment.destination.latitude === null) return;
            const pos = shipment.current_position;
            if (!pos || pos.latitude === null || pos.longitude === null) return;

            const originPt = [shipment.origin.latitude, shipment.origin.longitude];
            const destPt = [shipment.destination.latitude, shipment.destination.longitude];
            const currentPt = [pos.latitude, pos.longitude];
            const isDelivered = shipment.current_status === 'DELIVERED';

            let solidRouteColor = '#38BDF8'; // Udara: Sky blue
            let dashedRouteColor = '#BAE6FD';
            if (shipment.transport_mode === 'OCEAN') {
                solidRouteColor = '#10B981'; // Laut: Emerald
                dashedRouteColor = '#6EE7B7';
            } else if (shipment.transport_mode === 'LAND') {
                solidRouteColor = '#F59E0B'; // Darat: Amber/Gold
                dashedRouteColor = '#FDE68A';
            }

            if (shipment.category === 'delayed') {
                solidRouteColor = '#F97316';
                dashedRouteColor = '#FED7AA';
            } else if (shipment.category === 'exception') {
                solidRouteColor = '#EF4444';
                dashedRouteColor = '#FECACA';
            }

            const solidWeight = isHighlighted ? 4 : 1.5;
            const solidOpacity = isHighlighted ? 0.95 : 0.35;
            const dashWeight = isHighlighted ? 2.5 : 1.2;
            const dashOpacity = isHighlighted ? 0.85 : 0.30;

            // 1. Solid line: Completed Transit
            L.polyline([originPt, currentPt], {
                color: solidRouteColor,
                weight: solidWeight,
                opacity: solidOpacity,
                lineCap: 'round',
                lineJoin: 'round',
                smoothFactor: 1.0,
            }).addTo(routesLayer);

            // 2. Dashed line: Pending path to destination
            if (!isDelivered) {
                L.polyline([currentPt, destPt], {
                    color: dashedRouteColor,
                    weight: dashWeight,
                    opacity: dashOpacity,
                    dashArray: isHighlighted ? '6, 8' : '4, 6',
                    lineCap: 'round',
                    smoothFactor: 1.0,
                }).addTo(routesLayer);
            }

            // 3. Origin & Destination hub markers (Only rendered when highlighted to prevent map clutter)
            if (isHighlighted) {
                const originDot = L.circleMarker(originPt, {
                    radius: 5.5,
                    fillColor: '#0B1F44',
                    color: '#FFFFFF',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 1
                });
                originDot.bindTooltip(`<b>Titik Asal:</b> ${shipment.origin.name} (${shipment.origin.code})`, { direction: 'top' });
                routesLayer.addLayer(originDot);

                const destDot = L.circleMarker(destPt, {
                    radius: 5.5,
                    fillColor: isDelivered ? '#10B981' : '#047857',
                    color: '#FFFFFF',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 1
                });
                destDot.bindTooltip(`<b>Titik Tujuan:</b> ${shipment.destination.name} (${shipment.destination.code})`, { direction: 'top' });
                routesLayer.addLayer(destDot);
            }
        }

        function renderFilteredMarkers() {
            if (!globalMap || !markersLayer || !routesLayer) return;

            markersLayer.clearLayers();
            routesLayer.clearLayers();
            markersMap.clear();

            let visibleFleet = allFleetData;

            // 0. Active Search Keyword Filter
            if (activeSearchFilter && activeSearchFilter.trim() !== '') {
                const q = activeSearchFilter.toLowerCase().trim();
                visibleFleet = visibleFleet.filter(s => {
                    return (s.shipment_number && s.shipment_number.toLowerCase().includes(q))
                        || (s.marker_label && s.marker_label.toLowerCase().includes(q))
                        || (s.carrier?.name && s.carrier.name.toLowerCase().includes(q))
                        || (s.carrier?.code && s.carrier.code.toLowerCase().includes(q))
                        || (s.origin?.name && s.origin.name.toLowerCase().includes(q))
                        || (s.origin?.code && s.origin.code.toLowerCase().includes(q))
                        || (s.destination?.name && s.destination.name.toLowerCase().includes(q))
                        || (s.destination?.code && s.destination.code.toLowerCase().includes(q))
                        || (s.current_position?.location_name && s.current_position.location_name.toLowerCase().includes(q))
                        || (s.transport_mode_details?.badge && s.transport_mode_details.badge.toLowerCase().includes(q))
                        || (s.transport_mode && s.transport_mode.toLowerCase().includes(q))
                        || (s.cargo_type && s.cargo_type.toLowerCase().includes(q))
                        || (s.status_badge && s.status_badge.toLowerCase().includes(q));
                });
            }

            // 1. Status Filter
            if (currentFilter === 'in_transit') {
                visibleFleet = visibleFleet.filter(s => s.category === 'in_transit' || ['IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED'].includes(s.current_status));
            } else if (currentFilter === 'delayed') {
                visibleFleet = visibleFleet.filter(s => s.is_delayed === true);
            } else if (currentFilter === 'exception') {
                visibleFleet = visibleFleet.filter(s => s.has_active_exception === true);
            } else if (currentFilter === 'delivered') {
                visibleFleet = visibleFleet.filter(s => s.current_status === 'DELIVERED');
            }

            // 2. Moda Filter (Laut, Udara, Darat)
            if (currentModa !== 'all') {
                visibleFleet = visibleFleet.filter(s => s.transport_mode === currentModa);
            }

            const visibleCountEl = document.getElementById('visible-count');
            if (visibleCountEl) {
                if (activeSearchFilter) {
                    visibleCountEl.innerText = `${visibleFleet.length} (filtered)`;
                } else {
                    visibleCountEl.innerText = visibleFleet.length;
                }
            }

            // If showAllRoutes is active, draw all visible routes subtly
            if (showAllRoutes) {
                visibleFleet.forEach(shipment => {
                    const isSelected = selectedShipmentId === shipment.id;
                    drawShipmentTrajectory(shipment, isSelected);
                });
            } else if (selectedShipmentId !== null) {
                // Focused route mode: only draw the selected shipment's trajectory
                const selShipment = allFleetData.find(s => s.id === selectedShipmentId);
                if (selShipment) {
                    drawShipmentTrajectory(selShipment, true);
                }
            }

            // Render fleet pins
            visibleFleet.forEach(shipment => {
                const pos = shipment.current_position;
                if (!pos || pos.latitude === null || pos.longitude === null) return;

                const latLng = [pos.latitude, pos.longitude];
                const isSelected = selectedShipmentId === shipment.id;

                let markerColor = shipment.color;
                if (currentFilter === 'delayed') markerColor = '#F59E0B';
                else if (currentFilter === 'exception') markerColor = '#EF4444';

                const isPulsing = shipment.category === 'exception' || shipment.category === 'delayed' || shipment.category === 'in_transit';

                const marker = L.marker(latLng, {
                    icon: createFleetPin(shipment, markerColor, isPulsing, isSelected)
                });

                markersMap.set(shipment.id, marker);

                // Status badge styling
                let badgeBg = '#EFF6FF';
                let badgeColor = '#2563EB';
                let badgeBorder = '#BFDBFE';

                if (shipment.category === 'exception') {
                    badgeBg = '#FEF2F2';
                    badgeColor = '#EF4444';
                    badgeBorder = '#FECACA';
                } else if (shipment.category === 'delivered') {
                    badgeBg = '#ECFDF5';
                    badgeColor = '#10B981';
                    badgeBorder = '#A7F3D0';
                } else if (shipment.is_delayed) {
                    badgeBg = '#FFFBEB';
                    badgeColor = '#D97706';
                    badgeBorder = '#FDE68A';
                }

                const isDelivered = shipment.current_status === 'DELIVERED';
                const popupHtml = `
                    <div class="p-1 space-y-2.5 min-w-[280px] font-sans">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2">
                            <div>
                                <span class="font-mono font-extrabold text-sm text-midnight">${shipment.shipment_number}</span>
                                <div class="mt-0.5">
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold border ${shipment.transport_mode_details?.class || 'bg-slate-100 text-slate-700 border-slate-200'}">
                                        <span>${shipment.transport_mode_details?.badge || 'Laut'}</span>
                                    </span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase shrink-0" style="background-color: ${badgeBg}; color: ${badgeColor}; border: 1px solid ${badgeBorder};">
                                ${shipment.status_badge}
                            </span>
                        </div>

                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between text-slate-500 text-[11px]">
                                <span class="text-slate-400">Armada / Carrier:</span>
                                <span class="font-semibold text-slate-800">${shipment.carrier.name} (${shipment.carrier.code})</span>
                            </div>

                            <div class="text-[11px]">
                                <span class="text-slate-400 text-[10px] uppercase font-bold block mb-1">Koridor Perjalanan</span>
                                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200/80">
                                    <div class="text-left">
                                        <div class="text-[9px] uppercase font-bold text-slate-400">Titik Asal</div>
                                        <div class="font-bold text-slate-800 text-[11px]">${shipment.origin.code}</div>
                                        <div class="text-[9px] text-slate-500 truncate max-w-[90px]">${shipment.origin.name}</div>
                                    </div>
                                    <div class="flex flex-col items-center px-1">
                                        <span class="text-slate-400 text-xs">&rarr;</span>
                                        <span class="text-[9px] font-semibold text-royal">${isDelivered ? 'Tiba' : 'In Transit'}</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-[9px] uppercase font-bold text-slate-400">Titik Tujuan</div>
                                        <div class="font-bold text-slate-800 text-[11px]">${shipment.destination.code}</div>
                                        <div class="text-[9px] text-slate-500 truncate max-w-[90px]">${shipment.destination.name}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Live GPS Checkpoint & Trajectory Explanation -->
                            <div class="p-2 rounded-lg bg-blue-50/60 border border-blue-100 text-[11px] space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-blue-700 text-[10px] uppercase font-bold">Posisi Armada (Live GPS)</span>
                                    <span class="font-bold text-[10px] ${isDelivered ? 'text-emerald-600' : 'text-blue-700'}">
                                        ${isDelivered ? 'Tiba di Tujuan (100%)' : 'Sedang Bergerak'}
                                    </span>
                                </div>
                                <div class="font-bold text-slate-900 text-xs">
                                    ${pos.location_name}
                                </div>
                                <div class="text-[10px] text-slate-600 leading-snug">
                                    ${isDelivered 
                                        ? 'Barang telah sukses tiba di pelabuhan/gudang tujuan.' 
                                        : '— Garis solid = rute yang sudah dilalui.<br>- - - Garis putus-putus = rute menuju tujuan.'}
                                </div>
                                <div class="flex items-center justify-between font-mono text-[9px] text-slate-400 pt-1 border-t border-blue-200/60">
                                    <span>Koordinat GPS:</span>
                                    <span class="font-semibold text-slate-700">${pos.latitude.toFixed(4)}°, ${pos.longitude.toFixed(4)}°</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <a href="${shipment.details_url}"
                               class="popup-details-btn block text-center w-full px-3 py-2 bg-royal hover:bg-blue-700 font-bold rounded-lg text-xs transition shadow-sm"
                               style="background-color: #2563EB !important; color: #ffffff !important; text-decoration: none !important; display: block;">
                                <span style="color: #ffffff !important; font-weight: 700 !important; letter-spacing: 0.025em;">View Shipment Details &rarr;</span>
                            </a>
                        </div>
                    </div>
                `;

                marker.bindPopup(popupHtml);

                // Click event: Select shipment & focus its route
                marker.on('click', () => {
                    selectedShipmentId = shipment.id;
                    if (!showAllRoutes) {
                        routesLayer.clearLayers();
                        drawShipmentTrajectory(shipment, true);
                    }
                });

                // Deselect & clean route when popup is closed
                marker.on('popupclose', () => {
                    if (selectedShipmentId === shipment.id) {
                        selectedShipmentId = null;
                        if (!showAllRoutes) {
                            routesLayer.clearLayers();
                        }
                    }
                });

                // Hover event: Temporarily show trajectory if in clean mode and no shipment clicked
                marker.on('mouseover', () => {
                    if (!showAllRoutes && selectedShipmentId === null) {
                        routesLayer.clearLayers();
                        drawShipmentTrajectory(shipment, true);
                    }
                });

                marker.on('mouseout', () => {
                    if (!showAllRoutes && selectedShipmentId === null) {
                        routesLayer.clearLayers();
                    }
                });

                markersLayer.addLayer(marker);
            });
        }

        // --- Interactive Map Search & Auto-Locate Functions ---

        function getMatchingShipments(query) {
            if (!query || !query.trim()) return [];
            const q = query.toLowerCase().trim();
            return allFleetData.filter(s => {
                return (s.shipment_number && s.shipment_number.toLowerCase().includes(q))
                    || (s.marker_label && s.marker_label.toLowerCase().includes(q))
                    || (s.carrier?.name && s.carrier.name.toLowerCase().includes(q))
                    || (s.carrier?.code && s.carrier.code.toLowerCase().includes(q))
                    || (s.origin?.name && s.origin.name.toLowerCase().includes(q))
                    || (s.origin?.code && s.origin.code.toLowerCase().includes(q))
                    || (s.destination?.name && s.destination.name.toLowerCase().includes(q))
                    || (s.destination?.code && s.destination.code.toLowerCase().includes(q))
                    || (s.current_position?.location_name && s.current_position.location_name.toLowerCase().includes(q))
                    || (s.transport_mode_details?.badge && s.transport_mode_details.badge.toLowerCase().includes(q))
                    || (s.transport_mode && s.transport_mode.toLowerCase().includes(q))
                    || (s.cargo_type && s.cargo_type.toLowerCase().includes(q))
                    || (s.status_badge && s.status_badge.toLowerCase().includes(q));
            });
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderSearchSuggestions(query) {
            const dropdown = document.getElementById('map-search-dropdown');
            const clearBtn = document.getElementById('map-search-clear-btn');
            if (!dropdown) return;

            const q = (query || '').trim();
            if (!q) {
                dropdown.classList.add('hidden');
                dropdown.innerHTML = '';
                if (clearBtn) clearBtn.classList.add('hidden');
                if (activeSearchFilter) {
                    activeSearchFilter = '';
                    renderFilteredMarkers();
                    const indicator = document.getElementById('active-search-indicator');
                    if (indicator) indicator.classList.add('hidden');
                }
                return;
            }

            if (clearBtn) clearBtn.classList.remove('hidden');

            const matches = getMatchingShipments(q);

            if (matches.length === 0) {
                dropdown.innerHTML = `
                    <div class="p-4 text-center text-xs text-slate-500">
                        <svg class="w-6 h-6 text-slate-300 mx-auto mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Tidak ditemukan armada untuk kata kunci "<strong>${escapeHtml(q)}</strong>".</span>
                        <div class="text-[10px] text-slate-400 mt-1">Coba cari nomor resi (cth: CT-2026-0001), armada/kapal, kota asal, atau tujuan.</div>
                    </div>
                `;
                dropdown.classList.remove('hidden');
                return;
            }

            let html = `
                <div class="px-3.5 py-2 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-[11px] text-slate-500 font-medium">
                    <span>Ditemukan <strong class="text-midnight font-bold font-mono">${matches.length}</strong> armada terkait</span>
                    <span class="text-[10px] text-slate-400">Klik untuk terbang ke lokasi armada</span>
                </div>
                <div class="divide-y divide-slate-100">
            `;

            matches.slice(0, 8).forEach(s => {
                let badgeBg = '#EFF6FF';
                let badgeColor = '#2563EB';
                let badgeBorder = '#BFDBFE';

                if (s.category === 'exception') {
                    badgeBg = '#FEF2F2'; badgeColor = '#EF4444'; badgeBorder = '#FECACA';
                } else if (s.category === 'delivered') {
                    badgeBg = '#ECFDF5'; badgeColor = '#10B981'; badgeBorder = '#A7F3D0';
                } else if (s.is_delayed) {
                    badgeBg = '#FFFBEB'; badgeColor = '#D97706'; badgeBorder = '#FDE68A';
                }

                const modeIcon = s.transport_mode === 'AIR' ? '✈️' : (s.transport_mode === 'LAND' ? '🚛' : '⚓');

                html += `
                    <div role="button"
                         tabindex="0"
                         onclick="selectShipmentFromSearch(${s.id})"
                         class="w-full text-left p-3 hover:bg-blue-50/60 cursor-pointer transition flex items-center justify-between gap-3 group">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <div class="mt-0.5 w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border shadow-xs" style="background-color: ${s.color}; border-color: rgba(255,255,255,0.4);">
                                <span class="text-white text-xs">${modeIcon}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-mono font-bold text-xs text-midnight group-hover:text-royal transition">${s.shipment_number}</span>
                                    <span class="px-1.5 py-0.2 rounded text-[10px] font-bold ${s.transport_mode_details?.class || 'bg-slate-100 text-slate-700'}">
                                        ${s.marker_label}
                                    </span>
                                    <span class="text-[10px] text-slate-400">• ${escapeHtml(s.carrier.name)}</span>
                                </div>
                                <div class="text-[11px] text-slate-600 mt-0.5 flex items-center gap-1 truncate">
                                    <span class="font-semibold text-slate-700">${s.origin.code} (${escapeHtml(s.origin.name)})</span>
                                    <span class="text-slate-400">&rarr;</span>
                                    <span class="font-semibold text-slate-700">${s.destination.code} (${escapeHtml(s.destination.name)})</span>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-0.5 flex items-center gap-1">
                                    <span class="text-royal font-semibold">📍 ${escapeHtml(s.current_position.location_name)}</span>
                                    <span class="text-slate-400 font-mono text-[9px]">(${s.current_position.latitude.toFixed(2)}°, ${s.current_position.longitude.toFixed(2)}°)</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase inline-block" style="background-color: ${badgeBg}; color: ${badgeColor}; border: 1px solid ${badgeBorder};">
                                ${s.status_badge}
                            </span>
                            <div class="text-[10px] text-royal font-bold mt-1.5 group-hover:translate-x-0.5 transition flex items-center justify-end gap-0.5">
                                <span>Lihat Lokasi</span>
                                <span>&rarr;</span>
                            </div>
                        </div>
                    </div>
                `;
            });

            html += `</div>`;
            dropdown.innerHTML = html;
            dropdown.classList.remove('hidden');
        }

        function selectShipmentFromSearch(shipmentId) {
            const shipment = allFleetData.find(s => s.id === shipmentId);
            if (!shipment) return;

            selectedShipmentId = shipment.id;
            activeSearchFilter = '';

            const searchInput = document.getElementById('map-search-input');
            if (searchInput) {
                searchInput.value = `${shipment.shipment_number} (${shipment.marker_label})`;
            }

            const clearBtn = document.getElementById('map-search-clear-btn');
            if (clearBtn) clearBtn.classList.remove('hidden');

            const dropdown = document.getElementById('map-search-dropdown');
            if (dropdown) dropdown.classList.add('hidden');

            // Reset current filters if needed so the marker is always visible
            if (currentModa !== 'all' && shipment.transport_mode !== currentModa) {
                setModa('all');
            }
            if (currentFilter !== 'all') {
                setFilter('all');
            }

            // Update active search indicator banner
            const indicator = document.getElementById('active-search-indicator');
            const indicatorText = document.getElementById('active-search-text');
            if (indicator && indicatorText) {
                indicator.classList.remove('hidden');
                indicatorText.innerHTML = `📍 Lokasi Armada: <strong class="font-mono text-royal-900 font-bold">${shipment.shipment_number}</strong> (${shipment.marker_label}) &bull; Koridor: <strong>${shipment.origin.code} &rarr; ${shipment.destination.code}</strong> &bull; Posisi: <strong>${shipment.current_position.location_name}</strong>`;
            }

            renderFilteredMarkers();

            const pos = shipment.current_position;
            if (pos && pos.latitude !== null && pos.longitude !== null && globalMap) {
                const targetZoom = shipment.transport_mode === 'LAND' ? 9 : (shipment.transport_mode === 'AIR' ? 6 : 7);
                globalMap.flyTo([pos.latitude, pos.longitude], targetZoom, { duration: 1.2 });

                setTimeout(() => {
                    const marker = markersMap.get(shipment.id);
                    if (marker) {
                        marker.openPopup();
                    }
                }, 700);
            }
        }

        function handleSearchEnter(query) {
            const q = (query || '').trim();
            if (!q) {
                clearMapSearch();
                return;
            }

            const matches = getMatchingShipments(q);
            const dropdown = document.getElementById('map-search-dropdown');
            if (dropdown) dropdown.classList.add('hidden');

            if (matches.length === 1) {
                selectShipmentFromSearch(matches[0].id);
            } else if (matches.length > 1) {
                activeSearchFilter = q;
                selectedShipmentId = null;
                renderFilteredMarkers();

                const validCoords = matches
                    .filter(s => s.current_position && s.current_position.latitude !== null)
                    .map(s => [s.current_position.latitude, s.current_position.longitude]);

                if (validCoords.length > 0 && globalMap) {
                    const bounds = L.latLngBounds(validCoords);
                    globalMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 9 });
                }

                const indicator = document.getElementById('active-search-indicator');
                const indicatorText = document.getElementById('active-search-text');
                if (indicator && indicatorText) {
                    indicator.classList.remove('hidden');
                    indicatorText.innerHTML = `🔍 Menampilkan <strong class="text-royal-900 font-bold">${matches.length} armada</strong> yang cocok dengan kata kunci "<strong>${escapeHtml(q)}</strong>"`;
                }
            } else {
                const indicator = document.getElementById('active-search-indicator');
                const indicatorText = document.getElementById('active-search-text');
                if (indicator && indicatorText) {
                    indicator.classList.remove('hidden');
                    indicatorText.innerHTML = `⚠️ Tidak ada armada yang cocok dengan kata kunci "<strong>${escapeHtml(q)}</strong>"`;
                }
            }
        }

        function clearMapSearch() {
            const searchInput = document.getElementById('map-search-input');
            if (searchInput) searchInput.value = '';

            const clearBtn = document.getElementById('map-search-clear-btn');
            if (clearBtn) clearBtn.classList.add('hidden');

            const dropdown = document.getElementById('map-search-dropdown');
            if (dropdown) dropdown.classList.add('hidden');

            const indicator = document.getElementById('active-search-indicator');
            if (indicator) indicator.classList.add('hidden');

            activeSearchFilter = '';
            selectedShipmentId = null;
            renderFilteredMarkers();
        }

        function selectShipmentFromSearchQuery(query) {
            if (!query) return;
            const matches = getMatchingShipments(query);
            if (matches.length > 0) {
                selectShipmentFromSearch(matches[0].id);
            }
        }

        function initMapSearch() {
            const searchInput = document.getElementById('map-search-input');
            const dropdown = document.getElementById('map-search-dropdown');
            const clearBtn = document.getElementById('map-search-clear-btn');

            if (!searchInput) return;

            let debounceTimer = null;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    renderSearchSuggestions(e.target.value);
                }, 150);
            });

            searchInput.addEventListener('focus', () => {
                if (searchInput.value.trim()) {
                    renderSearchSuggestions(searchInput.value);
                }
            });

            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleSearchEnter(searchInput.value);
                } else if (e.key === 'Escape') {
                    if (dropdown && !dropdown.classList.contains('hidden')) {
                        dropdown.classList.add('hidden');
                    } else {
                        clearMapSearch();
                    }
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                const container = document.getElementById('map-search-container');
                if (container && !container.contains(e.target)) {
                    if (dropdown) dropdown.classList.add('hidden');
                }
            });

            // Global shortcut Ctrl+K or / to focus search input
            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey && (e.key === 'k' || e.key === 'K')) || (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA')) {
                    e.preventDefault();
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                    }
                }
            });
        }
    </script>
</x-app-layout>
