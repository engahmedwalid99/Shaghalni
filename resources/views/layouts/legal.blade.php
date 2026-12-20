@extends('layouts.app')
@section('title', $title)

@section('content')
<x-page-header :title="$title" :subtitle="$subtitle" :icon="$icon" />

<div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 lg:grid-cols-[16rem_1fr]">
    <aside class="lg:sticky lg:top-24 lg:self-start">
        <div class="panel p-4">
            <p class="mb-3 flex items-center gap-2 text-sm font-bold"><x-icon name="list" class="size-4 text-lapis-600" /> المحتويات</p>
            <nav id="toc" class="space-y-0.5 text-sm" aria-label="محتويات الصفحة"></nav>
        </div>
        <p class="mt-3 flex items-center gap-1.5 text-xs text-ink-500"><x-icon name="clock" class="size-3.5" /> آخر تحديث: ديسمبر 2026</p>
    </aside>

    <article id="legal-body" class="legal panel p-6 md:p-10">
        @yield('legal')
    </article>
</div>

<style>
    .legal h2 { scroll-margin-top: 6rem; margin-top: 2.25rem; margin-bottom: .75rem; font-size: 1.25rem; font-weight: 700; color: #0F2054; }
    .legal h2:first-child { margin-top: 0; }
    .legal p { margin-bottom: .9rem; line-height: 2; color: #2B3850; }
    .legal ul { margin: 0 0 1rem; padding-inline-start: 1.25rem; list-style: disc; }
    .legal li { margin-bottom: .4rem; line-height: 1.95; color: #2B3850; }
    .legal a { color: #2548CC; font-weight: 600; text-decoration: underline; }
</style>
<script>
    document.querySelectorAll('#legal-body h2').forEach((h, i) => {
        h.id = 's' + (i + 1);
        const a = document.createElement('a');
        a.href = '#s' + (i + 1);
        a.textContent = h.textContent;
        a.className = 'block rounded-md px-2 py-1.5 text-ink-500 transition hover:bg-lapis-50 hover:text-lapis-700';
        document.getElementById('toc').appendChild(a);
    });
</script>
@endsection