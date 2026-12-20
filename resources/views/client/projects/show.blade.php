@extends('layouts.app')
@section('title', $project->title)

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-10">
    <a href="{{ route('client.projects.index') }}" class="text-sm font-semibold text-ink-500 hover:text-lapis-700">‹ مشاريعي</a>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <x-status-badge :status="$project->status" />
            <h1 class="mt-2 font-display text-3xl font-bold leading-snug">{{ $project->title }}</h1>
            <p class="mt-1 text-sm text-ink-500">{{ $project->category->name }} · ${{ number_format($project->budget_min) }}–{{ number_format($project->budget_max) }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($project->status === 'approved')
                <a href="{{ route('projects.show', $project) }}" class="btn btn-outline btn-sm">شوف الصفحة العامة</a>
            @endif
            @if ($project->isEditable())
                <a href="{{ route('client.projects.edit', $project) }}" class="btn btn-outline btn-sm">تعديل</a>
            @endif
            @if (! in_array($project->status, ['in_progress', 'completed']))
                <form method="POST" action="{{ route('client.projects.destroy', $project) }}" onsubmit="return confirm('تمسح المشروع نهائيًا؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm border border-red-200 text-red-700 hover:bg-red-50">مسح</button>
                </form>
            @endif
        </div>
    </div>

    @if ($project->status === 'pending')
        <div class="mt-6 rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">المشروع عند الإدارة للمراجعة. هتوصلك النتيجة هنا، وبعد الموافقة بيظهر للمستقلين.</div>
    @elseif ($project->status === 'rejected')
        <div class="mt-6 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold">اترفض المشروع</p>
            <p class="mt-1">{{ $project->rejection_reason }}</p>
            <a href="{{ route('client.projects.edit', $project) }}" class="btn btn-danger btn-sm mt-3">عدّل وأعد الإرسال</a>
        </div>
    @endif

    <section class="panel mt-6 p-6">
        <h2 class="font-bold">تفاصيل المشروع</h2>
        <p class="mt-3 whitespace-pre-line text-[15px] leading-8 text-ink-700">{{ $project->description }}</p>
    </section>

    {{-- مستقل معيّن --}}
    @if ($project->freelancer)
        <section class="panel mt-6 flex flex-wrap items-center justify-between gap-4 p-6">
            <div>
                <p class="text-xs text-ink-500">المستقل المنفّذ</p>
                <p class="mt-1 font-bold">{{ $project->freelancer->name }}</p>
                <p class="text-sm text-ink-500">{{ $project->freelancer->email }}</p>
            </div>
            @if ($project->status === 'in_progress')
                <form method="POST" action="{{ route('client.projects.complete', $project) }}" onsubmit="return confirm('تأكّد إنك استلمت الشغل كامل؟')">
                    @csrf @method('PATCH')
                    <button class="btn btn-primary">استلمت الشغل، اقفل المشروع</button>
                </form>
            @endif
        </section>
    @endif

    {{-- العروض --}}
    @if (in_array($project->status, ['approved', 'in_progress', 'completed']))
        <section class="mt-8">
            <h2 class="text-xl font-bold">العروض ({{ $project->proposals->count() }})</h2>

            @forelse ($project->proposals as $proposal)
                <article class="panel mt-4 p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-bold">{{ $proposal->freelancer->name }}</p>
                            @if ($proposal->freelancer->title) <p class="text-xs text-ink-500">{{ $proposal->freelancer->title }}</p> @endif
                        </div>
                        <div class="text-end">
                            <p class="text-xl font-extrabold text-lapis-700">${{ number_format($proposal->price) }}</p>
                            <p class="text-xs text-ink-500">{{ $proposal->delivery_days }} يوم</p>
                        </div>
                    </div>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-700">{{ $proposal->cover_letter }}</p>

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-ink-100 pt-4">
                        @if ($proposal->status === 'pending' && $project->status === 'approved')
                            <form method="POST" action="{{ route('client.proposals.accept', $proposal) }}" onsubmit="return confirm('تقبل العرض ده؟ باقي العروض هتترفض تلقائيًا.')">
                                @csrf <button class="btn btn-primary btn-sm">قبول العرض</button>
                            </form>
                            <form method="POST" action="{{ route('client.proposals.reject', $proposal) }}">
                                @csrf <button class="btn btn-outline btn-sm">رفض</button>
                            </form>
                        @else
                            <x-status-badge :status="$proposal->status" kind="proposal" />
                        @endif
                        <span class="ms-auto text-xs text-ink-500">{{ $proposal->created_at->diffForHumans() }}</span>
                    </div>
                </article>
            @empty
                <div class="panel mt-4 px-6 py-10 text-center text-sm text-ink-500">لسه ما وصلش أي عرض.</div>
            @endforelse
        </section>
    @endif
</div>
@endsection
