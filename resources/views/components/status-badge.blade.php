@props(['status'])

@php
    $normalized = strtoupper((string) $status);
    $classes = match ($normalized) {
        'CREATED' => 'bg-slate-100 text-slate-700 border-slate-200',
        'BOOKED' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'PICKED_UP' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
        'IN_TRANSIT' => 'bg-amber-50 text-amber-800 border-amber-200',
        'DELIVERED' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'CANCELLED' => 'bg-red-50 text-red-800 border-red-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border uppercase tracking-wide font-mono {$classes}"]) }}>
    {{ str_replace('_', ' ', $normalized) }}
</span>
