@props([
    'variant' => 'full', // 'full', 'mark', 'light', 'dark'
    'class' => 'h-8 w-auto',
    'theme' => 'dark', // 'dark' (on light bg) or 'light' (on dark bg)
])

@php
    $isLightOnDark = $theme === 'light' || $variant === 'light';
    $primaryColor = $isLightOnDark ? '#FFFFFF' : '#0B1F44';
    $accentColor = $isLightOnDark ? '#60A5FA' : '#2563EB';
    $subtextColor = $isLightOnDark ? '#94A3B8' : '#64748B';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <!-- Geometric Minimalist Logistics Route / Container Icon -->
    <svg class="h-8 w-8 shrink-0" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="36" height="36" rx="8" fill="{{ $isLightOnDark ? 'rgba(255,255,255,0.08)' : '#0B1F44' }}"/>
        <!-- Stylized Isometric Container Hexagon -->
        <path d="M18 7L28 12.8V23.2L18 29L8 23.2V12.8L18 7Z" stroke="{{ $isLightOnDark ? '#FFFFFF' : '#FFFFFF' }}" stroke-width="1.8" stroke-linejoin="round"/>
        <path d="M18 7V18M18 18L28 12.8M18 18L8 12.8" stroke="{{ $isLightOnDark ? 'rgba(255,255,255,0.7)' : 'rgba(255,255,255,0.7)' }}" stroke-width="1.5"/>
        <path d="M18 18V29" stroke="{{ $isLightOnDark ? '#60A5FA' : '#60A5FA' }}" stroke-width="2"/>
        <!-- Dynamic Route Orbit Dot -->
        <circle cx="18" cy="18" r="2.5" fill="{{ $accentColor }}"/>
        <circle cx="28" cy="12.8" r="1.5" fill="#10B981"/>
    </svg>

    @if ($variant !== 'mark')
        <div class="flex flex-col">
            <span class="font-heading font-extrabold text-lg tracking-tight leading-none" style="color: {{ $primaryColor }};">
                Sania<span style="color: {{ $accentColor }};">Trace</span>
            </span>
            <span class="text-[9px] uppercase tracking-widest font-semibold mt-0.5 leading-none" style="color: {{ $subtextColor }};">
                Global Visibility
            </span>
        </div>
    @endif
</div>
