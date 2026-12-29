@props([
    'triggerLabel' => 'تأكيد',
    'triggerClass' => 'shg-btn-ghost rounded-xl px-3 py-2 text-sm',
    'title' => 'تأكيد الإجراء',
    'message' => 'هل أنت متأكد من المتابعة؟',
    'confirmLabel' => 'نعم، متابعة',
    'confirmClass' => 'shg-btn-primary rounded-xl px-4 py-2 text-sm',
])

<div x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" class="{{ $triggerClass }} cursor-pointer">
        {{ $triggerLabel }}
    </button>

    <div x-show="open" x-cloak @keydown.escape.window="open = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">
        <div @click.outside="open = false" class="shg-card w-full max-w-md p-6 space-y-4">
            <h3 class="text-lg font-bold text-[var(--shg-text)]">{{ $title }}</h3>
            <p class="text-sm text-[var(--shg-muted)] leading-relaxed">{{ $message }}</p>
            {{ $slot }}
            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" @click="open = false" class="shg-btn-ghost rounded-xl px-4 py-2 text-sm cursor-pointer">إلغاء</button>
                <div @click="open = false">
                    {{ $action }}
                </div>
            </div>
        </div>
    </div>
</div>
