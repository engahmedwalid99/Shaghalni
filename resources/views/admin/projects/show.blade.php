@extends('layouts.app')

@section('title', 'فحص المشروع — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <a href="{{ route('admin.projects.index') }}" class="text-sm text-[var(--shg-muted)] hover:text-[var(--shg-text)]">← العودة لمراجعة المشاريع</a>
        @include('admin._nav')

        <div class="shg-card p-6 sm:p-8 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h1 class="text-2xl font-bold wrap-anywhere">{{ $project->title }}</h1>
                <x-status-badge :tone="$project->status->tone()" :label="$project->status->label()" />
            </div>
            <p class="text-sm text-[var(--shg-muted)]">العميل: {{ $project->client->name }} ({{ $project->client->email }}) · الميزانية: {{ $project->formattedBudgetRange() }} · المدة: {{ $project->duration_days }} يوم</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($project->skills as $skill)
                    <span class="rounded-md border border-[var(--shg-border)] bg-[var(--shg-bg)] px-2.5 py-0.5 text-xs">{{ $skill->name }}</span>
                @endforeach
            </div>
            <div class="border-t border-[var(--shg-border)] pt-4 text-sm leading-8 whitespace-pre-line wrap-anywhere">{{ $project->description }}</div>

            @if ($project->status->value === 'pending_review')
                <div class="grid gap-4 border-t border-[var(--shg-border)] pt-5 md:grid-cols-2">
                    <form method="POST" action="{{ route('admin.projects.approve', $project) }}" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        <p class="text-xs text-[var(--shg-muted)]">الموافقة تنشر المشروع فورًا وتُرسل إشعارًا للعميل.</p>
                        <button type="submit" class="w-full shg-btn-primary rounded-xl py-2.5 text-sm cursor-pointer">قبول ونشر المشروع</button>
                    </form>
                    <form method="POST" action="{{ route('admin.projects.reject', $project) }}" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        <textarea name="reason" rows="2" required minlength="10" placeholder="سبب الرفض (يُرسل للعميل)..." class="shg-input text-sm"></textarea>
                        <button type="submit" class="w-full rounded-xl bg-rose-500 py-2.5 text-sm font-semibold text-white cursor-pointer">رفض المشروع</button>
                    </form>
                </div>
            @endif
        </div>
    </section>
@endsection
