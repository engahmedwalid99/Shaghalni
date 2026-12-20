@extends('layouts.app')
@section('title', 'لوحة العميل')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-bold">أهلًا {{ auth()->user()->name }}</h1>
        <a href="{{ route('client.projects.create') }}" class="btn btn-primary">إضافة مشروع</a>
    </div>

    <div class="mt-6 grid gap-px overflow-hidden rounded-lg border border-ink-200 bg-ink-200 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['عروض جديدة محتاجة ردّك', $newProposals],
            ['بانتظار موافقة الإدارة', $byStatus['pending'] ?? 0],
            ['مفتوحة للعروض', $byStatus['approved'] ?? 0],
            ['قيد التنفيذ', $byStatus['in_progress'] ?? 0],
        ] as [$label, $value])
            <div class="bg-white p-5">
                <p class="text-3xl font-extrabold text-lapis-700">{{ $value }}</p>
                <p class="mt-1 text-sm text-ink-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mt-10 text-xl font-bold">آخر مشاريعك</h2>
    @if ($projects->isEmpty())
        <div class="panel mt-4 px-6 py-12 text-center text-sm text-ink-500">ما نشرتش مشاريع لسه.</div>
    @else
        <div class="panel mt-4 divide-y divide-ink-100">
            @foreach ($projects as $project)
                <a href="{{ route('client.projects.show', $project) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 hover:bg-ink-50">
                    <div>
                        <p class="font-semibold">{{ $project->title }}</p>
                        <p class="text-xs text-ink-500">{{ $project->proposals_count }} عرض</p>
                    </div>
                    <x-status-badge :status="$project->status" />
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
