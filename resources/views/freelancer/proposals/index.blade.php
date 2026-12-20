@extends('layouts.app')
@section('title', 'عروضي')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">عروضي</h1>

    @if ($proposals->isEmpty())
        <div class="panel mt-6 px-6 py-14 text-center">
            <p class="font-semibold">لسه ما قدّمتش أي عرض.</p>
            <a href="{{ route('projects.index') }}" class="btn btn-primary mt-4">تصفّح المشاريع</a>
        </div>
    @else
        <div class="panel mt-6 overflow-x-auto">
            <table class="w-full min-w-[40rem]">
                <thead class="border-b border-ink-200 bg-ink-50">
                    <tr><th class="th">المشروع</th><th class="th">عرضك</th><th class="th">حالة العرض</th><th class="th">حالة المشروع</th><th class="th"></th></tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @foreach ($proposals as $proposal)
                        <tr>
                            <td class="td">
                                <a href="{{ route('projects.show', $proposal->project) }}" class="font-semibold hover:text-lapis-700">{{ $proposal->project->title }}</a>
                                <p class="text-xs text-ink-500">{{ $proposal->project->category->name }}</p>
                            </td>
                            <td class="td whitespace-nowrap">${{ number_format($proposal->price) }} · {{ $proposal->delivery_days }} يوم</td>
                            <td class="td"><x-status-badge :status="$proposal->status" kind="proposal" /></td>
                            <td class="td"><x-status-badge :status="$proposal->project->status" /></td>
                            <td class="td text-end">
                                @if ($proposal->status === 'pending')
                                    <form method="POST" action="{{ route('freelancer.proposals.destroy', $proposal) }}" onsubmit="return confirm('تسحب العرض؟')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline btn-sm">سحب</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $proposals->links() }}</div>
    @endif
</div>
@endsection
