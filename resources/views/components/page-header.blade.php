@props(['title', 'subtitle' => null, 'icon' => 'sparkles'])
<section class="relative overflow-hidden bg-lapis-900 text-white">
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-40"></div>
    <div class="glow pointer-events-none absolute -top-24 start-1/4 size-72 rounded-full bg-lapis-500/40 blur-3xl"></div>
    <div class="glow pointer-events-none absolute -bottom-24 end-10 size-64 rounded-full bg-saffron-400/20 blur-3xl"></div>
    <div class="relative mx-auto max-w-6xl px-4 py-14 md:py-20">
        <span class="inline-flex size-12 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20 backdrop-blur">
            <x-icon :name="$icon" class="size-6 text-saffron-400" />
        </span>
        <h1 class="mt-4 font-display text-4xl font-bold md:text-5xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 max-w-2xl text-lg leading-relaxed text-lapis-100">{{ $subtitle }}</p>
        @endif
    </div>
</section>