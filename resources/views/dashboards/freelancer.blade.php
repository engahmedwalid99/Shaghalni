@extends('layouts.app')
@section('title', 'لوحة المستقل')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">أهلًا {{ auth()->user()->name }}</h1>

    <div class="mt-6 grid gap-px overflow-hidden rounded-lg border border-ink-200 bg-ink-200 sm:grid-cols-3">
        @foreach ([
            ['عروض بانتظار الرد', $byStatus['pending'] ?? 0],
            ['عروض اتقبلت', $byStatus['accepted'] ?? 0],
            ['عروض اترفضت', $byStatus['rejected'] ?? 0],
        ] as [$label, $value])
            <div class="bg-white p-5">
                <p class="text-3xl font-extrabold text-lapis-700">{{ $value }}</p>
                <p class="mt-1 text-sm text-ink-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mt-10 text-xl font-bold">شغلي الحالي</h2>
    @if ($jobs->isEmpty())
        <div class="panel mt-4 px-6 py-10 text-center text-sm text-ink-500">مفيش مشاريع متعيّنة عليك دلوقتي.</div>
    @else
        <div class="panel mt-4 divide-y divide-ink-100">
            @foreach ($jobs as $job)
                <a href="{{ route('projects.show', $job) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 hover:bg-ink-50">
                    <div>
                        <p class="font-semibold">{{ $job->title }}</p>
                        <p class="text-xs text-ink-500">العميل: {{ $job->client->name }}</p>
                    </div>
                    <x-status-badge :status="$job->status" />
                </a>
            @endforeach
        </div>
    @endif

    <div class="mt-10 mb-4 flex items-end justify-between">
        <h2 class="text-xl font-bold">مشاريع ممكن تناسبك</h2>
        <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-lapis-700 hover:underline">كل المشاريع</a>
    </div>
    @if ($suggested->isEmpty())
        <div class="panel px-6 py-10 text-center text-sm text-ink-500">مفيش مشاريع منشورة دلوقتي.</div>
    @else
        <div class="panel">@foreach ($suggested as $project) <x-project-row :project="$project" /> @endforeach</div>
    @endif
</div>
@endsection
