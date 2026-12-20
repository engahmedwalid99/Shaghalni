@extends('layouts.app')
@section('title', 'مراجعة: '.$project->title)

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-10">
    <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-ink-500 hover:text-lapis-700">‹ كل المشاريع</a>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <x-status-badge :status="$project->status" />
            <h1 class="mt-2 font-display text-3xl font-bold leading-snug">{{ $project->title }}</h1>
        </div>
        <p class="text-2xl font-extrabold text-lapis-700">${{ number_format($project->budget_min) }}–{{ number_format($project->budget_max) }}</p>
    </div>

    <dl class="panel mt-6 grid gap-4 p-5 text-sm sm:grid-cols-4">
        <div><dt class="text-xs text-ink-500">العميل</dt><dd class="mt-1 font-semibold">{{ $project->client->name }}</dd><dd class="text-xs text-ink-500">{{ $project->client->email }}</dd></div>
        <div><dt class="text-xs text-ink-500">التصنيف</dt><dd class="mt-1 font-semibold">{{ $project->category->name }}</dd></div>
        <div><dt class="text-xs text-ink-500">موعد التسليم</dt><dd class="mt-1 font-semibold">{{ $project->deadline?->translatedFormat('j F Y') ?? 'غير محدد' }}</dd></div>
        <div><dt class="text-xs text-ink-500">العروض</dt><dd class="mt-1 font-semibold">{{ $project->proposals_count }}</dd></div>
    </dl>

    <section class="panel mt-6 p-6">
        <h2 class="font-bold">الوصف</h2>
        <p class="mt-3 whitespace-pre-line text-[15px] leading-8 text-ink-700">{{ $project->description }}</p>
    </section>

    @if ($project->rejection_reason)
        <div class="mt-6 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold">سبب الرفض</p><p class="mt-1">{{ $project->rejection_reason }}</p>
        </div>
    @endif

    @if (in_array($project->status, ['pending', 'rejected']))
        <section class="panel mt-6 p-6">
            <h2 class="font-bold">قرار المراجعة</h2>
            <div class="mt-4 grid gap-6 md:grid-cols-2">
                <form method="POST" action="{{ route('admin.projects.approve', $project) }}" class="flex flex-col justify-between gap-3">
                    @csrf @method('PATCH')
                    <p class="text-sm text-ink-500">المشروع هيظهر للمستقلين فورًا ويقدروا يقدّموا عروض.</p>
                    <button class="btn btn-primary">موافقة ونشر</button>
                </form>

                @if ($project->status === 'pending')
                    <form method="POST" action="{{ route('admin.projects.reject', $project) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <div>
                            <label for="rejection_reason" class="label">سبب الرفض (هيظهر للعميل)</label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="3" class="input" required>{{ old('rejection_reason') }}</textarea>
                            @error('rejection_reason') <p class="err">{{ $message }}</p> @enderror
                        </div>
                        <button class="btn btn-danger">رفض المشروع</button>
                    </form>
                @endif
            </div>
        </section>
    @endif
</div>
@endsection
