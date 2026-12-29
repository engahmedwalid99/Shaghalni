@extends('layouts.app')

@section('title', 'الإشعارات — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                    <x-icon name="bell" class="h-5 w-5" />
                </span>
                <div>
                    <h1 class="text-2xl font-extrabold">الإشعارات</h1>
                    <p class="text-xs text-[var(--shg-muted)]">تابع تحديثات مشاريعك وعروضك ومدفوعاتك لحظةً بلحظة.</p>
                </div>
            </div>
            @if ($notifications->isNotEmpty())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="shg-btn-ghost inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-medium cursor-pointer">
                        <x-icon name="check-circle" class="h-3.5 w-3.5 text-emerald-300" />
                        تعليم الكل كمقروء
                    </button>
                </form>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <x-empty-state title="لا توجد إشعارات حاليًا" description="ستصلك هنا تنبيهات العروض والمدفوعات والرسائل وتحديثات الحساب فورًا." />
        @else
            <div class="space-y-3">
                @foreach ($notifications as $notification)
                    @php
                        $category = (string) ($notification->data['category'] ?? 'default');
                        $isUnread = $notification->read_at === null;
                        $iconName = match ($category) {
                            'payment', 'earnings', 'withdrawal' => 'wallet',
                            'message' => 'message',
                            'proposal_new', 'proposal_decision' => 'send',
                            'deal_delivery', 'deal_cancel' => 'shield',
                            'project_status' => 'briefcase',
                            'kyc' => 'badge-check',
                            default => 'bell',
                        };
                        $iconTone = match ($category) {
                            'payment', 'earnings' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                            'withdrawal', 'deal_cancel' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                            'message' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
                            'kyc' => 'bg-teal-500/15 text-teal-300 border-teal-500/30',
                            default => 'bg-[var(--shg-surface-elevated)] text-[var(--shg-muted)] border-[var(--shg-border)]',
                        };
                    @endphp
                    <div class="shg-card p-4 sm:p-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between transition {{ $isUnread ? 'border-emerald-500/45 bg-emerald-500/[0.04]' : 'opacity-90' }}">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <span class="relative inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border {{ $iconTone }}">
                                <x-icon :name="$iconName" class="h-4.5 w-4.5" />
                                @if ($isUnread)
                                    <span class="absolute -top-1 -right-1 h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2 ring-[var(--shg-surface)]"></span>
                                @endif
                            </span>
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-bold text-sm text-[var(--shg-text)] wrap-anywhere">{{ $notification->data['title'] ?? 'إشعار' }}</p>
                                    @if ($isUnread)
                                        <span class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-[10px] font-semibold text-emerald-300">جديد</span>
                                    @endif
                                </div>
                                <p class="text-sm text-[var(--shg-muted)] leading-relaxed wrap-anywhere">{{ $notification->data['body'] ?? '' }}</p>
                                <p class="inline-flex items-center gap-1 text-xs text-[var(--shg-muted)]/80 pt-0.5">
                                    <x-icon name="clock" class="h-3 w-3" />
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0 sm:pt-1">
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="shg-btn-ghost inline-flex items-center gap-1 rounded-xl px-3.5 py-1.5 text-xs font-medium cursor-pointer">
                                    عرض
                                    <x-icon name="arrow-left" class="h-3 w-3" />
                                </button>
                            </form>
                            <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border border-rose-500/30 bg-rose-500/5 px-3 py-1.5 text-xs text-rose-300 hover:bg-rose-500/15 transition cursor-pointer">حذف</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $notifications->links() }}</div>
        @endif
    </section>
@endsection
