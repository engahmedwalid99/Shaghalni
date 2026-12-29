@extends('layouts.app')

@section('title', 'ملف العميل: '.$client->name.' — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="shg-card p-6 sm:p-8 flex flex-col gap-5 sm:flex-row sm:items-center">
            <x-avatar :user="$client" size="lg" rounded="2xl" />
            <div class="flex-1 space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-bold">{{ $client->name }}</h1>
                    @if ($client->is_verified)
                        <x-status-badge tone="emerald" label="هوية موثّقة" />
                    @endif
                </div>
                <p class="text-sm text-[var(--shg-muted)]">عضو منذ {{ $client->created_at->format('Y-m-d') }}</p>
            </div>
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] px-4 py-2.5">
                    <p class="text-lg font-bold">{{ $stats['total_projects'] }}</p>
                    <p class="text-[11px] text-[var(--shg-muted)]">المشاريع</p>
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] px-4 py-2.5">
                    <p class="text-lg font-bold text-emerald-300">{{ $stats['completed_deals'] }}</p>
                    <p class="text-[11px] text-[var(--shg-muted)]">صفقات مكتملة</p>
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] px-4 py-2.5">
                    <p class="text-lg font-bold text-amber-300">{{ $client->formattedClientRating() }}</p>
                    <p class="text-[11px] text-[var(--shg-muted)]">تقييم ({{ $client->client_rating_count }})</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">مشاريع العميل الحديثة</h2>
                @if ($recentProjects->isEmpty())
                    <p class="text-sm text-[var(--shg-muted)]">لا توجد مشاريع منشورة بعد.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($recentProjects as $proj)
                            <a href="{{ route('projects.show', $proj) }}" class="block rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 hover:border-emerald-500/60 transition">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-semibold text-sm wrap-anywhere">{{ $proj->title }}</h3>
                                    <x-status-badge :tone="$proj->status->tone()" :label="$proj->status->label()" />
                                </div>
                                <div class="mt-2 flex items-center justify-between text-xs text-[var(--shg-muted)]">
                                    <span>{{ $proj->formattedBudgetRange() }}</span>
                                    <span>{{ $proj->proposals_count }} عرض</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">تقييمات المستقلين للعميل</h2>
                @if ($reviews->isEmpty())
                    <p class="text-sm text-[var(--shg-muted)]">لا توجد تقييمات بعد.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($reviews as $review)
                            <div class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 space-y-1.5">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-semibold">{{ $review->reviewer->name }}</span>
                                    <span class="text-amber-300">★ {{ $review->rating }} / 5</span>
                                </div>
                                @if ($review->comment)
                                    <p class="text-sm text-[var(--shg-muted)] wrap-anywhere">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
