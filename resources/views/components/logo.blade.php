@props(['size' => 'md'])

@php
    $dim = match ($size) {
        'sm' => 'h-8 w-8',
        'lg' => 'h-12 w-12',
        default => 'h-9 w-9',
    };
@endphp

<svg {{ $attributes->merge(['class' => $dim.' shrink-0']) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="shgLogoGrad" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#34d399"/>
            <stop offset="55%" stop-color="#10b981"/>
            <stop offset="100%" stop-color="#047857"/>
        </linearGradient>
    </defs>
    <rect x="2" y="2" width="44" height="44" rx="13" fill="url(#shgLogoGrad)"/>
    <rect x="2.75" y="2.75" width="42.5" height="42.5" rx="12.25" stroke="white" stroke-opacity="0.22" stroke-width="1.5"/>
    <path d="M18.5 16.5v-1.2a3.3 3.3 0 0 1 3.3-3.3h4.4a3.3 3.3 0 0 1 3.3 3.3v1.2" stroke="#04130d" stroke-width="2.6" stroke-linecap="round"/>
    <rect x="11.5" y="16.5" width="25" height="19" rx="5" fill="#04130d" fill-opacity="0.9"/>
    <path d="m18.5 26 3.8 3.8 7.5-7.6" stroke="#34d399" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
