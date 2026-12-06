@props(['uid' => 'bg'])

<div class="st-aurora-orbs" aria-hidden="true">
    <div class="st-orb st-orb--tl"></div>
    <div class="st-orb st-orb--cr"></div>
    <div class="st-orb st-orb--bl"></div>
</div>

<svg class="st-ribbons-svg" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none" aria-hidden="true">
    <defs>
        <!-- Silk Ribbon 1: Royal Blue (#2563EB) + Subtle Indigo (#6366F1) + Sky Blue Crest (#38BDF8) -->
        <linearGradient id="stSilkGradA-{{ $uid }}" x1="0%" y1="80%" x2="100%" y2="15%">
            <stop offset="0%" stop-color="#090F24" stop-opacity="0"/>
            <stop offset="20%" stop-color="#2563EB" stop-opacity="0.48"/>
            <stop offset="46%" stop-color="#4F46E5" stop-opacity="0.34"/>
            <stop offset="68%" stop-color="#38BDF8" stop-opacity="0.42"/>
            <stop offset="88%" stop-color="#2563EB" stop-opacity="0.28"/>
            <stop offset="100%" stop-color="#131D45" stop-opacity="0"/>
        </linearGradient>

        <!-- Silk Ribbon 2: Deep Indigo-Royal Silk Flow (#6366F1 -> #2563EB -> #38BDF8) -->
        <linearGradient id="stSilkGradB-{{ $uid }}" x1="0%" y1="20%" x2="100%" y2="85%">
            <stop offset="0%" stop-color="#090F24" stop-opacity="0"/>
            <stop offset="24%" stop-color="#4F46E5" stop-opacity="0.30"/>
            <stop offset="54%" stop-color="#2563EB" stop-opacity="0.48"/>
            <stop offset="78%" stop-color="#38BDF8" stop-opacity="0.28"/>
            <stop offset="100%" stop-color="#131D45" stop-opacity="0"/>
        </linearGradient>

        <!-- Specular Silk Highlight Crest Thread (Pure vector gradients, NO feGaussianBlur) -->
        <linearGradient id="stSilkEdgeA-{{ $uid }}" x1="0%" y1="60%" x2="100%" y2="25%">
            <stop offset="0%" stop-color="#2563EB" stop-opacity="0"/>
            <stop offset="22%" stop-color="#6366F1" stop-opacity="0.52"/>
            <stop offset="52%" stop-color="#38BDF8" stop-opacity="0.88"/>
            <stop offset="80%" stop-color="#2563EB" stop-opacity="0.55"/>
            <stop offset="100%" stop-color="#4F46E5" stop-opacity="0"/>
        </linearGradient>

        <linearGradient id="stSilkEdgeB-{{ $uid }}" x1="5%" y1="15%" x2="95%" y2="85%">
            <stop offset="0%" stop-color="#4F46E5" stop-opacity="0"/>
            <stop offset="28%" stop-color="#2563EB" stop-opacity="0.58"/>
            <stop offset="58%" stop-color="#38BDF8" stop-opacity="0.72"/>
            <stop offset="85%" stop-color="#6366F1" stop-opacity="0.34"/>
            <stop offset="100%" stop-color="#090F24" stop-opacity="0"/>
        </linearGradient>
    </defs>

    <!-- Organic 3D Silk Wave 1 (Sweeps Upper-Left -> Center-Right Behind Card) -->
    <g class="st-ribbon-drift-1">
        <path d="M-160,760 C180,640 310,210 680,250 C1020,285 1190,120 1580,95" stroke="url(#stSilkGradA-{{ $uid }})" stroke-width="230" stroke-opacity="0.22" stroke-linecap="round"/>
        <path d="M-160,760 C180,640 310,210 680,250 C1020,285 1190,120 1580,95" stroke="url(#stSilkGradA-{{ $uid }})" stroke-width="115" stroke-opacity="0.46" stroke-linecap="round"/>
        <path d="M-160,690 C180,570 310,140 680,180 C1020,215 1190,50 1580,25" stroke="url(#stSilkEdgeA-{{ $uid }})" stroke-width="8" stroke-opacity="0.24" stroke-linecap="round"/>
        <path d="M-160,690 C180,570 310,140 680,180 C1020,215 1190,50 1580,25" stroke="url(#stSilkEdgeA-{{ $uid }})" stroke-width="2.2" stroke-opacity="0.90" stroke-linecap="round"/>
        <path d="M-160,830 C180,710 310,280 680,320 C1020,355 1190,190 1580,165" stroke="url(#stSilkEdgeA-{{ $uid }})" stroke-width="1.6" stroke-opacity="0.54" stroke-linecap="round"/>
    </g>

    <!-- Organic 3D Silk Wave 2 (Flows Smoothly Top-Left -> Center-Right & Lower-Right) -->
    <g class="st-ribbon-drift-2">
        <path d="M-180,165 C190,130 430,520 790,460 C1110,406 1280,610 1620,695" stroke="url(#stSilkGradB-{{ $uid }})" stroke-width="195" stroke-opacity="0.20" stroke-linecap="round"/>
        <path d="M-180,165 C190,130 430,520 790,460 C1110,406 1280,610 1620,695" stroke="url(#stSilkGradB-{{ $uid }})" stroke-width="92" stroke-opacity="0.42" stroke-linecap="round"/>
        <path d="M-180,108 C190,73 430,463 790,403 C1110,349 1280,553 1620,638" stroke="url(#stSilkEdgeB-{{ $uid }})" stroke-width="6" stroke-opacity="0.20" stroke-linecap="round"/>
        <path d="M-180,108 C190,73 430,463 790,403 C1110,349 1280,553 1620,638" stroke="url(#stSilkEdgeB-{{ $uid }})" stroke-width="2.0" stroke-opacity="0.84" stroke-linecap="round"/>
    </g>

    <!-- Delicate Ambient Ribbon Crest 3 (Upper-Left to Lower-Center Sweep) -->
    <g class="st-ribbon-drift-3">
        <path d="M120,-60 C340,210 560,590 960,545 C1240,515 1420,380 1620,340" stroke="url(#stSilkGradA-{{ $uid }})" stroke-width="140" stroke-opacity="0.16" stroke-linecap="round"/>
        <path d="M120,-60 C340,210 560,590 960,545 C1240,515 1420,380 1620,340" stroke="url(#stSilkEdgeA-{{ $uid }})" stroke-width="1.6" stroke-opacity="0.50" stroke-linecap="round"/>
    </g>
</svg>
