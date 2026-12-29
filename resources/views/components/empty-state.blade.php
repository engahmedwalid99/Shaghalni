@props(['title' => 'لا توجد بيانات بعد', 'description' => '', 'actionUrl' => null, 'actionLabel' => null])

<div class="shg-card p-10 text-center space-y-3">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--shg-surface-elevated)] text-[var(--shg-primary)]">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
        </svg>
    </div>
    <h3 class="text-base font-semibold text-[var(--shg-text)]">{{ $title }}</h3>
    @if ($description !== '')
        <p class="mx-auto max-w-md text-sm text-[var(--shg-muted)]">{{ $description }}</p>
    @endif
    @if ($actionUrl && $actionLabel)
        <div class="pt-2">
            <a href="{{ $actionUrl }}" class="inline-flex shg-btn-primary rounded-xl px-5 py-2.5 text-sm">{{ $actionLabel }}</a>
        </div>
    @endif
</div>
