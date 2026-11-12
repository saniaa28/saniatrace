@props(['role' => 'customer'])

@php
    $normalizedRole = strtolower((string) $role);
    $badgeClasses = match ($normalizedRole) {
        'admin' => 'bg-red-100 text-red-800 border-red-200',
        'operator' => 'bg-amber-100 text-amber-800 border-amber-200',
        default => 'bg-blue-100 text-blue-800 border-blue-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border uppercase tracking-wider {$badgeClasses}"]) }}>
    {{ strtoupper($normalizedRole) }}
</span>
