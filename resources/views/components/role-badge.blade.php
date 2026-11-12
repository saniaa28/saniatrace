@props(['role' => 'customer'])

@php
    $normalizedRole = strtolower((string) $role);
    $badgeClasses = match ($normalizedRole) {
        'admin' => 'bg-midnight text-white border-midnight',
        'operator' => 'bg-amber-50 text-warning-amber-700 border-amber-200',
        default => 'bg-royal-50 text-royal-700 border-royal-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border uppercase tracking-wider font-mono {$badgeClasses}"]) }}>
    {{ strtoupper($normalizedRole) }}
</span>
