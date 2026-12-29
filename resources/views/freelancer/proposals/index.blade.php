@extends('layouts.app')

@section('title', 'عروضي — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold">عروضي المقدّمة</h1>
            <a href="{{ route('projects.index') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">تصفّح مشاريع جديدة</a>
        </div>

        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('freelancer.proposals.index') }}" class="rounded-full px-3.5 py-1.5 border {{ $status === '' ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200' : 'border-[var(--shg-border)] text-[var(--shg-muted)]' }}">الكل</a>
            @foreach (\App\Enums\ProposalStatus::cases() as $s)
                <a href="{{ route('freelancer.proposals.index', ['status' => $s->value]) }}" class="rounded-full px-3.5 py-1.5 border {{ $status === $s->value ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200' : 'border-[var(--shg-border)] text-[var(--shg-muted)]' }}">{{ $s->label() }}</a>
            @endforeach
        </div>

        @if ($proposals->isEmpty())
            <x-empty-state title="لم تقدّم أي عرض بعد" description="تصفّح المشاريع المفتوحة وقدّم عرضك مجانًا مع حساب صافي الربح قبل الإرسال." :actionUrl="route('projects.index')" actionLabel="تصفّح المشاريع" />
        @else
            <div class="space-y-3">
                @foreach ($proposals as $proposal)
                    <div class="shg-card p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="space-y-1.5 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('projects.show', $proposal->project) }}" class="font-bold hover:text-emerald-300 wrap-anywhere">{{ $proposal->project->title }}</a>
                                <x-status-badge :tone="$proposal->status->tone()" :label="$proposal->status->label()" />
                            </div>
                            <p class="text-xs text-[var(--shg-muted)]">
                                القيمة: <strong class="text-[var(--shg-text)]">{{ $proposal->formattedAmount() }}</strong>
                                · الصافي بعد العمولة ({{ $proposal->commissionPercent() }}): <strong class="text-emerald-300">{{ $proposal->formattedNetAmount() }}</strong>
                                · المدة: {{ $proposal->duration_days }} يوم
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2 shrink-0">
                            <a href="{{ route('projects.show', $proposal->project) }}" class="shg-btn-ghost rounded-xl px-4 py-2 text-xs">تفاصيل المشروع</a>
                            @if ($proposal->deal?->conversation)
                                <a href="{{ route('messages.show', $proposal->deal->conversation) }}" class="shg-btn-primary rounded-xl px-4 py-2 text-xs">محادثة الصفقة</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $proposals->links() }}</div>
        @endif
    </section>
@endsection
