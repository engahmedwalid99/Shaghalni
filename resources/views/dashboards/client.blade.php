@extends('layouts.app')

@section('title', 'لوحة العميل — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold">مرحبًا، {{ $user->name }}</h1>
                <p class="text-sm text-[var(--shg-muted)]">لوحة العميل — متابعة مشاريعك وصفقاتك ورصيدك.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('client.projects.create') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">انشر مشروعًا جديدًا</a>
                <a href="{{ route('client.projects.index') }}" class="shg-btn-ghost rounded-xl px-4 py-2.5 text-sm">مشاريعي</a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="shg-card p-5 space-y-1.5">
                <p class="inline-flex items-center gap-1.5 text-xs text-[var(--shg-muted)]"><x-icon name="wallet" class="h-4 w-4 text-emerald-300" />الرصيد المتاح</p>
                <p class="text-2xl font-extrabold text-emerald-300">{{ $wallet->formattedAvailable() }}</p>
            </div>
            <div class="shg-card p-5 space-y-1.5">
                <p class="inline-flex items-center gap-1.5 text-xs text-[var(--shg-muted)]"><x-icon name="briefcase" class="h-4 w-4 text-sky-300" />المشاريع المنشورة</p>
                <p class="text-2xl font-extrabold">{{ $projectsCount }}</p>
            </div>
            <div class="shg-card p-5 space-y-1.5">
                <p class="inline-flex items-center gap-1.5 text-xs text-[var(--shg-muted)]"><x-icon name="check-circle" class="h-4 w-4 text-emerald-300" />صفقات مكتملة</p>
                <p class="text-2xl font-extrabold">{{ $completedDealsCount }}</p>
            </div>
            <div class="shg-card p-5 space-y-1.5">
                <p class="inline-flex items-center gap-1.5 text-xs text-[var(--shg-muted)]"><x-icon name="bell" class="h-4 w-4 text-amber-300" />رسائل / إشعارات غير مقروءة</p>
                <p class="text-2xl font-extrabold">{{ $unreadMessages }} / {{ $unreadNotifications }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="shg-card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold">الصفقات النشطة</h2>
                    <a href="{{ route('messages.index') }}" class="text-xs hover:underline" style="color: var(--shg-primary);">كل المحادثات</a>
                </div>
                @if ($activeDeals->isEmpty())
                    <p class="text-sm text-[var(--shg-muted)]">لا توجد صفقات نشطة حاليًا.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($activeDeals as $deal)
                            <a href="{{ route('messages.show', $deal->conversation) }}" class="block rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 hover:border-emerald-500/60 transition">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-semibold text-sm wrap-anywhere">{{ $deal->project->title }}</p>
                                    <span class="text-sm font-bold text-emerald-300 shrink-0">{{ $deal->formattedGrossAmount() }}</span>
                                </div>
                                <p class="mt-1 text-xs text-[var(--shg-muted)]">المستقل: {{ $deal->freelancer->name }}@if ($deal->pending_action) · <span class="text-amber-300">{{ $deal->pending_action->label() }}</span>@endif</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="shg-card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold">أحدث مشاريعي</h2>
                    <a href="{{ route('client.projects.index') }}" class="text-xs hover:underline" style="color: var(--shg-primary);">عرض الكل</a>
                </div>
                @if ($recentProjects->isEmpty())
                    <p class="text-sm text-[var(--shg-muted)]">لم تنشر أي مشروع بعد.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($recentProjects as $proj)
                            <a href="{{ route('client.projects.show', $proj) }}" class="block rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 hover:border-emerald-500/60 transition">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-semibold text-sm wrap-anywhere">{{ $proj->title }}</p>
                                    <x-status-badge :tone="$proj->status->tone()" :label="$proj->status->label()" />
                                </div>
                                <p class="mt-1 text-xs text-[var(--shg-muted)]">{{ $proj->formattedBudgetRange() }} · {{ $proj->proposals_count }} عرض</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="shg-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">أحدث المعاملات المالية</h2>
                <a href="{{ route('wallet.index') }}" class="text-xs hover:underline" style="color: var(--shg-primary);">إدارة المحفظة</a>
            </div>
            @if ($recentLedger->isEmpty())
                <p class="text-sm text-[var(--shg-muted)]">لا توجد حركات مالية بعد.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="text-xs text-[var(--shg-muted)] border-b border-[var(--shg-border)]">
                            <tr>
                                <th class="py-2.5 px-2">النوع</th>
                                <th class="py-2.5 px-2">الوصف</th>
                                <th class="py-2.5 px-2">المبلغ</th>
                                <th class="py-2.5 px-2">التاريخ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--shg-border)]">
                            @foreach ($recentLedger as $entry)
                                <tr>
                                    <td class="py-3 px-2 whitespace-nowrap">{{ $entry->type->label() }}</td>
                                    <td class="py-3 px-2 text-[var(--shg-muted)] wrap-anywhere">{{ $entry->description }}</td>
                                    <td class="py-3 px-2 font-semibold whitespace-nowrap {{ $entry->direction->value === 'credit' ? 'text-emerald-300' : 'text-rose-300' }}">
                                        {{ $entry->direction->value === 'credit' ? '+' : '-' }}{{ $entry->formattedAmount() }}
                                    </td>
                                    <td class="py-3 px-2 text-xs text-[var(--shg-muted)] whitespace-nowrap">{{ $entry->created_at?->format('Y-m-d') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
