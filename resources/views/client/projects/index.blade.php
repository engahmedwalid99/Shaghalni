@extends('layouts.app')
@section('title', 'مشاريعي')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-bold">مشاريعي</h1>
        <a href="{{ route('client.projects.create') }}" class="btn btn-primary">إضافة مشروع</a>
    </div>

    @if ($projects->isEmpty())
        <div class="panel mt-6 px-6 py-14 text-center">
            <p class="font-semibold">لسه ما نشرتش أي مشروع.</p>
            <a href="{{ route('client.projects.create') }}" class="btn btn-primary mt-4">انشر أول مشروع</a>
        </div>
    @else
        <div class="panel mt-6 overflow-x-auto">
            <table class="w-full min-w-[40rem]">
                <thead class="border-b border-ink-200 bg-ink-50">
                    <tr><th class="th">المشروع</th><th class="th">الحالة</th><th class="th">العروض</th><th class="th">الميزانية</th><th class="th"></th></tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @foreach ($projects as $project)
                        <tr>
                            <td class="td">
                                <a href="{{ route('client.projects.show', $project) }}" class="font-semibold hover:text-lapis-700">{{ $project->title }}</a>
                                <p class="text-xs text-ink-500">{{ $project->category->name }}</p>
                            </td>
                            <td class="td"><x-status-badge :status="$project->status" /></td>
                            <td class="td">{{ $project->proposals_count }}</td>
                            <td class="td whitespace-nowrap">${{ number_format($project->budget_min) }}–{{ number_format($project->budget_max) }}</td>
                            <td class="td text-end"><a href="{{ route('client.projects.show', $project) }}" class="btn btn-outline btn-sm">فتح</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $projects->links() }}</div>
    @endif
</div>
@endsection
