@extends('layouts.app')

@section('title', 'لوحة المستقل — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold">مرحبًا، {{ $user->name }}</h1>
                <p class="text-sm text-[var(--shg-muted)]">لوحة المستقل — متابعة عروضك وصفقاتك وأرباحك.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('freelancers.show', $user) }}" class="shg-btn-ghost inline-flex items-center gap-1.5 rounded-xl px-4 py-2.5 text-sm"><x-icon name="user" />ملفي العام</a>
                @if (! $user->hasPassedSkillAssessment())
                    <a href="{{ route('assessments.index') }}" class="shg-btn-primary inline-flex items-center gap-1.5 rounded-xl px-5 py-2.5 text-sm"><x-icon name="award" />اختبر خبرتك لتقديم العروض</a>
                @else
                    <a href="{{ route('projects.index') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">تصفّح المشاريع</a>
                @endif
                <a href="{{ route('freelancer.proposals.index') }}" class="shg-btn-ghost rounded-xl px-4 py-2.5 text-sm">عروضي</a>
            </div>
        </div>

        @if (! $user->hasPassedSkillAssessment())
            <div class="rounded-2xl border border-amber-500/35 bg-amber-500/10 p-4 flex flex-wrap items-center justify-between gap-3 text-sm text-amber-100">
                <span class="inline-flex items-center gap-2"><x-icon name="award" class="h-4.5 w-4.5 text-amber-300" />لتفعيل تقديم العروض، اختر تخصصك واجتز اختبار التحقق بالإنجليزية بنسبة 70% فأكثر.</span>
                <a href="{{ route('assessments.index') }}" class="font-bold underline text-amber-200">ابدأ الاختبار الآن</a>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="shg-card p-5 space-y-1.5">
                <p class="inline-flex items-center gap-1.5 text-xs text-[var(--shg-muted)]"><x-icon name="wallet" class="h-4 w-4 text-emerald-300" />قابل للسحب</p>
                <p class="text-2xl font-extrabold text-emerald-300">{{ $wallet->formattedAvailable() }}</p>
            </div>
            <div class="shg-card p-5 space-y-1.5">
                <p class="inline-flex items-center gap-1.5 text-xs text-[var(--shg-muted)]"><x-icon name="clock" class="h-4 w-4 text-amber-300" />رصيد معلّق (مدة الحماية)</p>
                <p class="text-2xl font-extrabold text-amber-300">{{ $wallet->formattedPending() }}</p>
            </div>
            <div class="shg-card p-5 space-y-1.5">
                <p class="inline-flex items-center gap-1.5 text-xs text-[var(--shg-muted)]"><x-icon name="trending" class="h-4 w-4 text-sky-300" />العروض / الصفقات المكتملة</p>
                <p class="text-2xl font-extrabold">{{ $proposalsCount }} / {{ $completedDealsCount }}</p>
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
                                    <span class="text-sm font-bold text-emerald-300 shrink-0">{{ $deal->formattedNetAmount() }}</span>
                                </div>
                                <p class="mt-1 text-xs text-[var(--shg-muted)]">العميل: {{ $deal->client->name }}@if ($deal->pending_action) · <span class="text-amber-300">{{ $deal->pending_action->label() }}</span>@endif</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="shg-card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold">أحدث عروضي</h2>
                    <a href="{{ route('freelancer.proposals.index') }}" class="text-xs hover:underline" style="color: var(--shg-primary);">عرض الكل</a>
                </div>
                @if ($recentProposals->isEmpty())
                    <p class="text-sm text-[var(--shg-muted)]">لم تقدّم أي عرض بعد.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($recentProposals as $prop)
                            <a href="{{ route('projects.show', $prop->project) }}" class="block rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 hover:border-emerald-500/60 transition">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-semibold text-sm wrap-anywhere">{{ $prop->project->title }}</p>
                                    <x-status-badge :tone="$prop->status->tone()" :label="$prop->status->label()" />
                                </div>
                                <p class="mt-1 text-xs text-[var(--shg-muted)]">القيمة: {{ $prop->formattedAmount() }} · الصافي: {{ $prop->formattedNetAmount() }}</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
