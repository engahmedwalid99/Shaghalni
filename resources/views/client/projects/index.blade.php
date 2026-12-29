@extends('layouts.app')

@section('title', 'مشاريعي — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold">مشاريعي</h1>
            <a href="{{ route('client.projects.create') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">انشر مشروعًا جديدًا</a>
        </div>

        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('client.projects.index') }}" class="rounded-full px-3.5 py-1.5 border {{ $status === '' ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200' : 'border-[var(--shg-border)] text-[var(--shg-muted)]' }}">الكل</a>
            @foreach (\App\Enums\ProjectStatus::cases() as $s)
                <a href="{{ route('client.projects.index', ['status' => $s->value]) }}" class="rounded-full px-3.5 py-1.5 border {{ $status === $s->value ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200' : 'border-[var(--shg-border)] text-[var(--shg-muted)]' }}">{{ $s->label() }}</a>
            @endforeach
        </div>

        @if ($projects->isEmpty())
            <x-empty-state title="لا توجد مشاريع في هذا التصنيف" description="انشر مشروعك الأول مجانًا واستقبل عروض المستقلين." :actionUrl="route('client.projects.create')" actionLabel="انشر مشروعك" />
        @else
            <div class="space-y-3">
                @foreach ($projects as $project)
                    <div class="shg-card p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="space-y-1.5 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('client.projects.show', $project) }}" class="font-bold text-base hover:text-emerald-300 wrap-anywhere">{{ $project->title }}</a>
                                <x-status-badge :tone="$project->status->tone()" :label="$project->status->label()" />
                            </div>
                            <p class="text-xs text-[var(--shg-muted)]">{{ $project->formattedBudgetRange() }} · {{ $project->proposals_count }} عرض · {{ $project->created_at->diffForHumans() }}</p>
                            @if ($project->status->value === 'rejected' && $project->rejection_reason)
                                <p class="text-xs text-rose-300 wrap-anywhere">سبب الرفض: {{ $project->rejection_reason }}</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2 shrink-0">
                            <a href="{{ route('client.projects.show', $project) }}" class="shg-btn-ghost rounded-xl px-4 py-2 text-xs">إدارة المشروع</a>
                            @if ($project->deal?->conversation)
                                <a href="{{ route('messages.show', $project->deal->conversation) }}" class="shg-btn-primary rounded-xl px-4 py-2 text-xs">محادثة الصفقة</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $projects->links() }}</div>
        @endif
    </section>
@endsection
