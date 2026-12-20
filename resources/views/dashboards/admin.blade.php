@extends('layouts.app')
@section('title', 'لوحة الإدارة')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">لوحة الإدارة</h1>

    <div class="mt-6 grid gap-px overflow-hidden rounded-lg border border-ink-200 bg-ink-200 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.projects.index', ['status' => 'pending']) }}" class="bg-saffron-400/15 p-5 hover:bg-saffron-400/25">
            <p class="text-3xl font-extrabold text-ink">{{ $byStatus['pending'] ?? 0 }}</p>
            <p class="mt-1 text-sm font-semibold text-ink-700">مشاريع بانتظار مراجعتك</p>
        </a>
        @foreach ([
            ['منشورة', $byStatus['approved'] ?? 0],
            ['قيد التنفيذ', $byStatus['in_progress'] ?? 0],
            ['مكتملة', $byStatus['completed'] ?? 0],
            ['عملاء', $clients],
            ['مستقلين', $freelancers],
        ] as [$label, $value])
            <div class="bg-white p-5">
                <p class="text-3xl font-extrabold text-lapis-700">{{ $value }}</p>
                <p class="mt-1 text-sm text-ink-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-10 mb-4 flex items-end justify-between">
        <h2 class="text-xl font-bold">آخر المشاريع المنتظرة</h2>
        <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-lapis-700 hover:underline">كلها</a>
    </div>
    @if ($latestPending->isEmpty())
        <div class="panel px-6 py-12 text-center text-sm text-ink-500">مفيش مشاريع منتظرة. كله متراجع.</div>
    @else
        <div class="panel divide-y divide-ink-100">
            @foreach ($latestPending as $project)
                <a href="{{ route('admin.projects.show', $project) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 hover:bg-ink-50">
                    <div>
                        <p class="font-semibold">{{ $project->title }}</p>
                        <p class="text-xs text-ink-500">{{ $project->client->name }} · {{ $project->category->name }} · {{ $project->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="btn btn-outline btn-sm">راجع</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
