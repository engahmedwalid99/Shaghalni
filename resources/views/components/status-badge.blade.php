@props(['tone' => 'zinc', 'label' => ''])

@php
    $class = match ($tone) {
        'emerald' => 'shg-badge-emerald',
        'amber' => 'shg-badge-amber',
        'sky' => 'shg-badge-sky',
        'rose' => 'shg-badge-rose',
        default => 'shg-badge-zinc',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium whitespace-nowrap {$class}"]) }}>
    {{ $label !== '' ? $label : $slot }}
</span>
