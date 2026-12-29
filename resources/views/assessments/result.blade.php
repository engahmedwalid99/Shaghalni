@extends('layouts.app')

@section('title', 'نتيجة الاختبار — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-xl px-4 py-14 sm:px-6">
        <div class="shg-card p-8 text-center space-y-5">
            @if ($attempt->passed)
                <div class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                    <x-icon name="badge-check" class="h-8 w-8" />
                </div>
                <x-status-badge tone="emerald" :label="'ناجح — التقدير: '.$attempt->gradeLabel()" />
                <h1 class="text-3xl font-extrabold text-emerald-300">{{ $attempt->score_percent }}%</h1>
                <p class="text-sm text-[var(--shg-muted)] leading-relaxed">
                    أجبت بشكل صحيح على <strong class="text-[var(--shg-text)]">{{ $attempt->correct_count }} من {{ $attempt->total_count }}</strong> في تخصص
                    <strong>{{ $attempt->specialty->name_ar }}</strong> بتقدير <strong class="text-emerald-300">{{ $attempt->gradeLabel() }}</strong>.
                    أصبح حسابك مؤهّلًا الآن لتقديم العروض على المشاريع، وتظهر الشهادة في ملفك الشخصي!
                </p>
                <div class="flex flex-wrap justify-center gap-3 pt-2">
                    <a href="{{ route('projects.index') }}" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm">تصفّح المشاريع وقدّم عرضك</a>
                    <a href="{{ route('assessments.index') }}" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm">اختبار تخصص آخر</a>
                </div>
            @else
                <div class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-500/15 text-rose-300 border border-rose-500/30">
                    <x-icon name="info" class="h-8 w-8" />
                </div>
                <x-status-badge tone="rose" label="لم تتجاوز نسبة النجاح المطلوبة ({{ $passPercent }}%)" />
                <h1 class="text-3xl font-extrabold text-rose-300">{{ $attempt->score_percent }}%</h1>
                <p class="text-sm text-[var(--shg-muted)] leading-relaxed">
                    أجبت بشكل صحيح على <strong class="text-[var(--shg-text)]">{{ $attempt->correct_count }} من {{ $attempt->total_count }}</strong> في تخصص
                    <strong>{{ $attempt->specialty->name_ar }}</strong>. يمكنك إعادة المحاولة في أي وقت.
                </p>
                <div class="flex flex-wrap justify-center gap-3 pt-2">
                    <form method="POST" action="{{ route('assessments.start', $attempt->specialty) }}">
                        @csrf
                        <button type="submit" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm cursor-pointer">إعادة الاختبار</button>
                    </form>
                    <a href="{{ route('assessments.index') }}" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm">تخصص آخر</a>
                </div>
            @endif
        </div>
    </section>
@endsection
