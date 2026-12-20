@extends('layouts.app')
@section('title', 'مراجعة المشاريع')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">مراجعة المشاريع</h1>

    <nav class="mt-6 flex flex-wrap gap-2" aria-label="فلتر الحالة">
        @foreach (['pending' => 'بانتظار المراجعة', 'approved' => 'منشورة', 'rejected' => 'مرفوضة', 'in_progress' => 'قيد التنفيذ', 'completed' => 'مكتملة', 'all' => 'الكل'] as $key => $label)
            <a href="{{ route('admin.projects.index', ['status' => $key]) }}"
               class="rounded-md border px-3 py-1.5 text-sm font-semibold {{ $status === $key ? 'border-lapis-600 bg-lapis-600 text-white' : 'border-ink-200 bg-white text-ink-700 hover:border-lapis-500' }}">{{ $label }}</a>
        @endforeach
    </nav>

    @if ($projects->isEmpty())
        <div class="panel mt-6 px-6 py-14 text-center text-sm text-ink-500">مفيش مشاريع في الحالة دي.</div>
    @else
        <div class="panel mt-6 overflow-x-auto">
            <table class="w-full min-w-[44rem]">
                <thead class="border-b border-ink-200 bg-ink-50">
                    <tr><th class="th">المشروع</th><th class="th">العميل</th><th class="th">الميزانية</th><th class="th">الحالة</th><th class="th">تاريخ الإرسال</th><th class="th"></th></tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @foreach ($projects as $project)
                        <tr>
                            <td class="td"><a href="{{ route('admin.projects.show', $project) }}" class="font-semibold hover:text-lapis-700">{{ $project->title }}</a><p class="text-xs text-ink-500">{{ $project->category->name }}</p></td>
                            <td class="td">{{ $project->client->name }}</td>
                            <td class="td whitespace-nowrap">${{ number_format($project->budget_min) }}–{{ number_format($project->budget_max) }}</td>
                            <td class="td"><x-status-badge :status="$project->status" /></td>
                            <td class="td whitespace-nowrap text-ink-500">{{ $project->created_at->diffForHumans() }}</td>
                            <td class="td text-end"><a href="{{ route('admin.projects.show', $project) }}" class="btn btn-outline btn-sm">فتح</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $projects->links() }}</div>
    @endif
</div>
@endsection
