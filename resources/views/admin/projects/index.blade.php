@extends('layouts.app')

@section('title', 'مراجعة المشاريع — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-bold">مراجعة المشاريع</h1>
        @include('admin._nav')

        <div class="flex flex-wrap gap-2 text-xs">
            @foreach (['pending_review' => 'قيد المراجعة', 'open' => 'مفتوح', 'rejected' => 'مرفوض', 'all' => 'الكل'] as $key => $label)
                <a href="{{ route('admin.projects.index', ['status' => $key]) }}" class="rounded-full px-3.5 py-1.5 border {{ $status === $key ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200' : 'border-[var(--shg-border)] text-[var(--shg-muted)]' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="space-y-3">
            @forelse ($projects as $project)
                <div class="shg-card p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.projects.show', $project) }}" class="font-bold hover:text-emerald-300 wrap-anywhere">{{ $project->title }}</a>
                            <x-status-badge :tone="$project->status->tone()" :label="$project->status->label()" />
                        </div>
                        <p class="text-xs text-[var(--shg-muted)]">العميل: {{ $project->client->name }} ({{ $project->client->email }}) · {{ $project->formattedBudgetRange() }}</p>
                    </div>
                    <a href="{{ route('admin.projects.show', $project) }}" class="shg-btn-ghost rounded-xl px-4 py-2 text-xs shrink-0">فحص واتخاذ قرار</a>
                </div>
            @empty
                <x-empty-state title="لا توجد مشاريع في هذه القائمة" />
            @endforelse
        </div>
        {{ $projects->links() }}
    </section>
@endsection
