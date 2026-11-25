<x-app-layout>
    <!-- Leaflet.js CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <style>
        #global-fleet-map, #global-map {
            background-color: #AAD3DF !important;
        }
        .leaflet-container {
            background-color: #AAD3DF !important;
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
            <!-- Filter Pills Bar & Counter -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 mb-4 border-b border-slate-100 gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-1">Filter Fleet:</span>
                    <button type="button"
                            onclick="setFilter('all')"
                            id="filter-btn-all"
                            class="px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-royal text-white shadow-xs">
                        All (<span id="pill-count-all">{{ $summary['total'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('in_transit')"
                            id="filter-btn-in_transit"
                            class="px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        In Transit (<span id="pill-count-in_transit">{{ $summary['in_transit'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('delayed')"
                            id="filter-btn-delayed"
                            class="px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        Delayed (<span id="pill-count-delayed">{{ $summary['delayed'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('exception')"
                            id="filter-btn-exception"
                            class="px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        With Exceptions (<span id="pill-count-exception">{{ $summary['exceptions'] }}</span>)
                    </button>
                    <button type="button"
                            onclick="setFilter('delivered')"
                            id="filter-btn-delivered"
                            class="px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200">
                        Delivered (<span id="pill-count-delivered">{{ $summary['delivered'] }}</span>)
                    </button>
                </div>

                <div class="text-xs text-slate-500 font-medium">
                    Showing <span id="visible-count" class="font-bold text-midnight font-mono">0</span> plotted vessels
                </div>
            </div>

            <!-- Leaflet Map Container (height: 600px) -->
            <div id="global-fleet-map" class="w-full h-[600px] rounded-lg border border-slate-200 z-10 bg-[#AAD3DF]" style="background-color: #AAD3DF;"></div>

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

                <div class="text-[11px] font-mono text-slate-400">
                    Live OpenStreetMap Geospatial Intelligence
                </div>
            </div>
        </div>

    </div>

    <!-- Global Fleet Map Script -->
    <script>
        let globalMap = null;
        let markersLayer = null;
        let allFleetData = [];
        let currentFilter = 'all';
        let autoRefreshInterval = null;

        const fleetDataUrl = "{{ route('global-map.data') }}";

        document.addEventListener('DOMContentLoaded', () => {
            initGlobalMap();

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

        function createFleetPin(color, symbol, isPulsing = false) {
            const pulseHtml = isPulsing
                ? `<span class="absolute -inset-1 rounded-full animate-ping opacity-75" style="background-color: ${color};"></span>`
                : '';

            return L.divIcon({
                className: 'custom-fleet-pin',
                html: `
                    <div class="relative flex items-center justify-center cursor-pointer transform hover:scale-115 transition-transform">
                        ${pulseHtml}
                        <div class="w-7 h-7 rounded-full flex items-center justify-center shadow-md border-2 border-white text-white font-bold text-[11px] font-mono select-none" style="background-color: ${color};">
                            ${symbol}
                        </div>
                    </div>
                `,
                iconSize: [28, 28],
                iconAnchor: [14, 14],
                popupAnchor: [0, -16],
            });
        }

        async function initGlobalMap() {
            const mapContainer = document.getElementById('global-fleet-map');
            if (!mapContainer) return;

            // Global centered view defaults (Indian Ocean / Maritime corridor)
            globalMap = L.map('global-fleet-map', {
                scrollWheelZoom: true,
                minZoom: 2,
                maxZoom: 18,
                maxBounds: [[-85, -180], [85, 180]],
                maxBoundsViscosity: 1.0,
                worldCopyJump: false,
            }).setView([15.0, 60.0], 3);

            // Mandatory OpenStreetMap attribution with noWrap & bounds to prevent continent duplication
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                minZoom: 2,
                maxZoom: 18,
                noWrap: true,
                bounds: [[-85, -180], [85, 180]],
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
            }).addTo(globalMap);

            markersLayer = L.layerGroup().addTo(globalMap);

            window.addEventListener('resize', () => {
                if (globalMap) {
                    setTimeout(() => globalMap.invalidateSize(), 200);
                }
            });

            await refreshFleetData();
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

        function setFilter(filter) {
            currentFilter = filter;

            // Update filter pill UI classes
            document.querySelectorAll('.filter-pill').forEach(btn => {
                btn.className = 'px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-slate-100 text-slate-600 hover:bg-slate-200';
            });

            const activeBtn = document.getElementById(`filter-btn-${filter}`);
            if (activeBtn) {
                activeBtn.className = 'px-3 py-1 rounded-lg text-xs font-semibold transition filter-pill bg-royal text-white shadow-xs';
            }

            renderFilteredMarkers();
        }

        function renderFilteredMarkers() {
            if (!globalMap || !markersLayer) return;

            markersLayer.clearLayers();

            let visibleFleet = allFleetData;
            if (currentFilter === 'in_transit') {
                visibleFleet = allFleetData.filter(s => s.category === 'in_transit' || ['IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED'].includes(s.current_status));
            } else if (currentFilter === 'delayed') {
                visibleFleet = allFleetData.filter(s => s.is_delayed === true);
            } else if (currentFilter === 'exception') {
                visibleFleet = allFleetData.filter(s => s.has_active_exception === true);
            } else if (currentFilter === 'delivered') {
                visibleFleet = allFleetData.filter(s => s.current_status === 'DELIVERED');
            }

            const visibleCountEl = document.getElementById('visible-count');
            if (visibleCountEl) visibleCountEl.innerText = visibleFleet.length;

            const bounds = [];

            visibleFleet.forEach(shipment => {
                const pos = shipment.current_position;
                if (!pos || pos.latitude === null || pos.longitude === null) return;

                const latLng = [pos.latitude, pos.longitude];
                bounds.push(latLng);

                // Symbol indicator & dynamic color
                let markerColor = shipment.color;
                let symbol = '&bull;';
                if (currentFilter === 'delayed') {
                    markerColor = '#F59E0B';
                    symbol = '&#9888;';
                } else if (currentFilter === 'exception') {
                    markerColor = '#EF4444';
                    symbol = '!';
                } else {
                    if (shipment.category === 'exception') symbol = '!';
                    else if (shipment.category === 'delivered') symbol = '&#10003;';
                    else if (shipment.category === 'delayed') symbol = '&#9888;';
                }

                const isPulsing = shipment.category === 'exception' || shipment.category === 'delayed';

                const marker = L.marker(latLng, {
                    icon: createFleetPin(markerColor, symbol, isPulsing)
                });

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

                const popupHtml = `
                    <div class="p-1 space-y-2.5 min-w-[270px] font-sans">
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

                        <div class="space-y-1.5 text-xs">
                            <div class="flex items-center justify-between text-slate-500 text-[11px]">
                                <span class="text-slate-400">Armada / Carrier:</span>
                                <span class="font-semibold text-slate-800">${shipment.carrier.name} (${shipment.carrier.code})</span>
                            </div>

                            <div class="text-[11px]">
                                <span class="text-slate-400 text-[10px] uppercase font-bold block">Corridor</span>
                                <span class="font-semibold text-slate-800">${shipment.origin.name} (${shipment.origin.code}) &rarr; ${shipment.destination.name} (${shipment.destination.code})</span>
                            </div>

                            <div class="pt-1.5 border-t border-slate-100 text-[11px]">
                                <span class="text-slate-400 text-[10px] uppercase font-bold block">Current Checkpoint</span>
                                <span class="font-semibold text-royal block">${pos.location_name}</span>
                                <div class="font-mono text-[10px] text-slate-400 mt-0.5">
                                    Coords: ${pos.latitude.toFixed(4)}, ${pos.longitude.toFixed(4)}
                                </div>
                                <div class="font-mono text-[10px] text-slate-400">
                                    Last Updated: ${pos.updated_at} UTC
                                </div>
                            </div>
                        </div>

                        <div class="pt-2.5 border-t border-slate-100">
                            <a href="${shipment.details_url}"
                               class="popup-details-btn block text-center w-full px-3 py-2 bg-royal hover:bg-blue-700 font-bold rounded-lg text-xs transition shadow-sm"
                               style="background-color: #2563EB !important; color: #ffffff !important; text-decoration: none !important; display: block;">
                                <span style="color: #ffffff !important; font-weight: 700 !important; letter-spacing: 0.025em;">View Shipment Details &rarr;</span>
                            </a>
                        </div>
                    </div>
                `;

                marker.bindPopup(popupHtml);
                markersLayer.addLayer(marker);
            });

            // Auto-fit map bounds cleanly around visible markers
            if (bounds.length > 0) {
                globalMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 6 });
            } else {
                globalMap.setView([15.0, 60.0], 3);
            }

            setTimeout(() => {
                if (globalMap) globalMap.invalidateSize();
            }, 200);
        }
    </script>
</x-app-layout>
