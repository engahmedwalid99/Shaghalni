@extends('layouts.app')
@section('title', $project->title)

@section('content')
@php $u = auth()->user(); @endphp
<div class="mx-auto max-w-6xl px-4 pt-10">
    <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-ink-500 hover:text-lapis-700">‹ كل المشاريع</a>

    <div class="mt-4 grid gap-8 lg:grid-cols-[1fr_20rem]">
        <div class="space-y-6">
            <article class="panel p-6 md:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded bg-ink-100 px-2 py-0.5 text-xs font-semibold text-ink-700">{{ $project->category->name }}</span>
                    @if ($project->status !== 'approved') <x-status-badge :status="$project->status" /> @endif
                </div>
                <h1 class="mt-3 font-display text-3xl font-bold leading-snug">{{ $project->title }}</h1>
                <div class="mt-5 max-w-3xl whitespace-pre-line text-[15px] leading-8 text-ink-700">{{ $project->description }}</div>
            </article>

            {{-- المستقل: تقديم عرض --}}
            @if ($u?->isFreelancer())
                @if ($myProposal)
                    <section class="panel p-6">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-bold">عرضك على المشروع</h2>
                            <x-status-badge :status="$myProposal->status" kind="proposal" />
                        </div>
                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink-700">{{ $myProposal->cover_letter }}</p>
                        <p class="mt-3 text-sm text-ink-500">${{ number_format($myProposal->price) }} خلال {{ $myProposal->delivery_days }} يوم</p>
                        @if ($myProposal->status === 'pending')
                            <form method="POST" action="{{ route('freelancer.proposals.destroy', $myProposal) }}" class="mt-4" onsubmit="return confirm('تسحب العرض؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline btn-sm">سحب العرض</button>
                            </form>
                        @endif
                    </section>
                @elseif ($project->status === 'approved')
                    <section class="panel p-6">
                        <h2 class="text-lg font-bold">قدّم عرضك</h2>
                        <form method="POST" action="{{ route('freelancer.proposals.store', $project) }}" class="mt-4 space-y-5">
                            @csrf
                            <div>
                                <label for="cover_letter" class="label">إزاي هتنفّذ المشروع؟</label>
                                <textarea id="cover_letter" name="cover_letter" rows="6" class="input" required placeholder="عرّف بنفسك، وإيه خبرتك في المشروع ده، وخطتك للتنفيذ.">{{ old('cover_letter') }}</textarea>
                                @error('cover_letter') <p class="err">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="price" class="label">السعر ($)</label>
                                    <input id="price" type="number" step="0.01" min="1" name="price" value="{{ old('price') }}" class="input" required>
                                    @error('price') <p class="err">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="delivery_days" class="label">مدة التنفيذ (بالأيام)</label>
                                    <input id="delivery_days" type="number" min="1" max="365" name="delivery_days" value="{{ old('delivery_days') }}" class="input" required>
                                    @error('delivery_days') <p class="err">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <button class="btn btn-primary">إرسال العرض</button>
                        </form>
                    </section>
                @endif
            @elseif (! $u && $project->status === 'approved')
                <section class="panel flex flex-wrap items-center justify-between gap-4 p-6">
                    <p class="font-semibold">سجّل دخول كمستقل علشان تقدّم عرضك.</p>
                    <div class="flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline">دخول</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">إنشاء حساب</a>
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="panel p-5">
                <p class="text-xs text-ink-500">الميزانية</p>
                <p class="mt-1 text-2xl font-extrabold text-lapis-700">${{ number_format($project->budget_min) }}–{{ number_format($project->budget_max) }}</p>
                <dl class="mt-5 space-y-3 border-t border-ink-200 pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-500">العروض</dt><dd class="font-semibold">{{ $project->proposals_count }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink-500">اتنشر</dt><dd class="font-semibold">{{ ($project->approved_at ?? $project->created_at)->diffForHumans() }}</dd></div>
                    @if ($project->deadline)
                        <div class="flex justify-between"><dt class="text-ink-500">موعد التسليم</dt><dd class="font-semibold">{{ $project->deadline->translatedFormat('j F Y') }}</dd></div>
                    @endif
                </dl>
            </div>

            <div class="panel p-5 text-sm">
                <p class="text-xs text-ink-500">صاحب المشروع</p>
                <p class="mt-1 font-bold">{{ $project->client->name }}</p>
                <p class="text-xs text-ink-500">عضو من {{ $project->client->created_at->translatedFormat('F Y') }}</p>
            </div>

            @if ($u && ($u->isAdmin() || $u->id === $project->client_id))
                <a href="{{ $u->isAdmin() ? route('admin.projects.show', $project) : route('client.projects.show', $project) }}" class="btn btn-outline w-full">
                    {{ $u->isAdmin() ? 'فتح في لوحة المراجعة' : 'إدارة المشروع' }}
                </a>
            @endif
        </aside>
    </div>
</div>
@endsection
