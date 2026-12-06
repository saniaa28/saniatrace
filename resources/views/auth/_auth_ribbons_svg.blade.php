@props(['uid' => 'bg'])

<svg class="st-ribbons-svg" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none" aria-hidden="true">
    <defs>
        <linearGradient id="stMetallicBandA-{{ $uid }}" x1="0%" y1="75%" x2="100%" y2="25%">
            <stop offset="0%" stop-color="#050B18" stop-opacity="0"/>
            <stop offset="18%" stop-color="#071226" stop-opacity="0.92"/>
            <stop offset="50%" stop-color="#0F244D" stop-opacity="0.96"/>
            <stop offset="82%" stop-color="#091A3B" stop-opacity="0.90"/>
            <stop offset="100%" stop-color="#030712" stop-opacity="0"/>
        </linearGradient>

        <linearGradient id="stMetallicBandB-{{ $uid }}" x1="0%" y1="15%" x2="100%" y2="85%">
            <stop offset="0%" stop-color="#040916" stop-opacity="0"/>
            <stop offset="22%" stop-color="#081630" stop-opacity="0.88"/>
            <stop offset="55%" stop-color="#0E224A" stop-opacity="0.92"/>
            <stop offset="85%" stop-color="#071226" stop-opacity="0.85"/>
            <stop offset="100%" stop-color="#030712" stop-opacity="0"/>
        </linearGradient>

        <linearGradient id="stRibbonEdgeHighlight-{{ $uid }}" x1="0%" y1="50%" x2="100%" y2="50%">
            <stop offset="0%" stop-color="#2563EB" stop-opacity="0"/>
            <stop offset="22%" stop-color="#2563EB" stop-opacity="0.52"/>
            <stop offset="48%" stop-color="#60A5FA" stop-opacity="0.72"/>
            <stop offset="76%" stop-color="#2563EB" stop-opacity="0.45"/>
            <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
        </linearGradient>

        <linearGradient id="stRibbonSheenCore-{{ $uid }}" x1="15%" y1="0%" x2="85%" y2="100%">
            <stop offset="0%" stop-color="#1E3A8A" stop-opacity="0"/>
            <stop offset="45%" stop-color="#1D4ED8" stop-opacity="0.26"/>
            <stop offset="55%" stop-color="#2563EB" stop-opacity="0.22"/>
            <stop offset="100%" stop-color="#071022" stop-opacity="0"/>
        </linearGradient>

        <filter id="stBandSoft-{{ $uid }}" x="-15%" y="-15%" width="130%" height="130%">
            <feGaussianBlur stdDeviation="8" />
        </filter>
        <filter id="stRimGlow-{{ $uid }}" x="-10%" y="-10%" width="120%" height="120%">
            <feGaussianBlur stdDeviation="3" result="blur"/>
            <feMerge>
                <feMergeNode in="blur"/>
                <feMergeNode in="SourceGraphic"/>
            </feMerge>
        </filter>
    </defs>

    <!-- Wide Sculpted Dark Metallic 3D Ribbons -->
    <g filter="url(#stBandSoft-{{ $uid }})">
        <path class="st-ribbon-drift-1" d="M-160,720 C260,590 540,460 860,340 C1140,235 1340,145 1620,60" stroke="url(#stMetallicBandA-{{ $uid }})" stroke-width="195" stroke-linecap="round"/>
        <path class="st-ribbon-drift-2" d="M-180,140 C220,250 560,380 880,530 C1160,660 1380,750 1640,840" stroke="url(#stMetallicBandB-{{ $uid }})" stroke-width="165" stroke-linecap="round"/>
        <path class="st-ribbon-drift-1" d="M-160,720 C260,590 540,460 860,340 C1140,235 1340,145 1620,60" stroke="url(#stRibbonSheenCore-{{ $uid }})" stroke-width="84" stroke-linecap="round"/>
    </g>

    <!-- Crisp Specular Blue Reflections Along Outer Edges of Ribbons -->
    <g filter="url(#stRimGlow-{{ $uid }})" opacity="0.86">
        <path class="st-ribbon-drift-1" d="M-160,624 C260,494 540,364 860,244 C1140,139 1340,49 1620,-36" stroke="url(#stRibbonEdgeHighlight-{{ $uid }})" stroke-width="2.2" stroke-linecap="round"/>
        <path class="st-ribbon-drift-1" d="M-160,816 C260,686 540,556 860,436 C1140,331 1340,241 1620,156" stroke="url(#stRibbonEdgeHighlight-{{ $uid }})" stroke-width="1.6" stroke-linecap="round" opacity="0.74"/>
        <path class="st-ribbon-drift-2" d="M-180,58 C220,168 560,298 880,448 C1160,578 1380,668 1640,758" stroke="url(#stRibbonEdgeHighlight-{{ $uid }})" stroke-width="2.0" stroke-linecap="round" opacity="0.78"/>
        <path class="st-ribbon-drift-2" d="M-180,222 C220,332 560,462 880,612 C1160,742 1380,832 1640,922" stroke="url(#stRibbonEdgeHighlight-{{ $uid }})" stroke-width="1.5" stroke-linecap="round" opacity="0.62"/>
    </g>
</svg>
