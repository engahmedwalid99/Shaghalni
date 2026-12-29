@props([
    'user' => null,
    'src' => null,
    'name' => null,
    'size' => 'md',
])

@php
    $dimensions = match ($size) {
        'xs' => 'h-8 w-8 text-[11px]',
        'sm' => 'h-9 w-9 text-xs',
        'lg' => 'h-16 w-16 text-xl',
        'xl' => 'h-20 w-20 text-2xl',
        default => 'h-11 w-11 text-sm',
    };
    $resolvedSrc = $src ?? ($user && method_exists($user, 'avatarUrl') ? $user->avatarUrl() : null);
    $resolvedName = $name ?? ($user->name ?? 'ش');
    $initials = $user && method_exists($user, 'initials')
        ? $user->initials()
        : mb_substr(trim($resolvedName), 0, 1);
@endphp

@if ($resolvedSrc)
    <img src="{{ $resolvedSrc }}"
         alt="{{ $resolvedName }}"
         loading="lazy"
         style="aspect-ratio: 1 / 1; object-fit: cover; object-position: center; border-radius: 9999px;"
         {{ $attributes->merge(['class' => "{$dimensions} aspect-square rounded-full shrink-0 object-cover object-center border border-[var(--shg-border)] bg-[var(--shg-surface-elevated)]"]) }}>
@else
    <span style="aspect-ratio: 1 / 1; border-radius: 9999px;"
          {{ $attributes->merge(['class' => "inline-flex {$dimensions} aspect-square rounded-full shrink-0 items-center justify-center bg-emerald-500/15 font-bold text-emerald-300 border border-emerald-500/20"]) }}>
        {{ $initials }}
    </span>
@endif
