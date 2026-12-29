@extends('layouts.app')

@section('title', 'اختبار التحقق من الخبرة — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <div class="shg-card p-6 sm:p-8 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-2 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                    <x-icon name="badge-check" class="h-3.5 w-3.5" />
                    50 تخصصًا · أسئلة باللغة الإنجليزية
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold">التحقق من الخبرة والتخصص</h1>
                <p class="text-sm text-[var(--shg-muted)] leading-relaxed">
                    اختر تخصصك وأجب عن أسئلة الاختبار باللغة الإنجليزية. عند تحقيق نتيجة <strong class="text-emerald-300">70% فأكثر</strong> تحصل على شارة توثيق المهارة ويُفتح لك تقديم العروض على المشاريع مباشرةً.
                </p>
            </div>

            <div class="shrink-0">
                @if ($user->hasPassedSkillAssessment())
                    <div class="rounded-2xl border border-emerald-500/40 bg-emerald-500/10 px-5 py-4 text-center space-y-1">
                        <p class="text-sm font-bold text-emerald-300 inline-flex items-center gap-1.5"><x-icon name="badge-check" class="h-4.5 w-4.5" />حسابك مؤهّل لتقديم العروض</p>
                        @if ($user->verifiedSpecialty)
                            <p class="text-xs text-[var(--shg-muted)]">آخر تخصص مجتاز: {{ $user->verifiedSpecialty->name_ar }}</p>
                        @endif
                    </div>
                @else
                    <div class="rounded-2xl border border-amber-500/40 bg-amber-500/10 px-5 py-4 text-center space-y-1">
                        <p class="text-sm font-bold text-amber-300">مطلوب قبل أول عرض</p>
                        <p class="text-xs text-[var(--shg-muted)]">اجتز اختبارًا واحدًا بنسبة 70%+ لتفعيل التقديم</p>
                    </div>
                @endif
            </div>
        </div>

        <form method="GET" action="{{ route('assessments.index') }}" class="shg-card p-4 grid gap-3 sm:grid-cols-3">
            <div class="sm:col-span-2 relative">
                <x-icon name="search" class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[var(--shg-muted)]" />
                <input type="search" name="q" value="{{ $q }}" placeholder="ابحث عن تخصصك... مثال: Laravel، Flutter، SEO، Figma" class="shg-input pr-10">
            </div>
            <div class="flex gap-2">
                <select name="category" class="shg-input">
                    <option value="">كل المجالات</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="shg-btn-primary rounded-xl px-5 text-sm shrink-0 cursor-pointer">تصفية</button>
            </div>
        </form>

        @if ($recentAttempts->isNotEmpty())
            <div class="shg-card p-5 space-y-3">
                <h2 class="text-base font-bold">محاولاتك السابقة</h2>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($recentAttempts as $att)
                        <a href="{{ route('assessments.attempts.show', $att) }}" class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-3.5 text-sm hover:border-emerald-500/50 transition space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold truncate">{{ $att->specialty->name_ar }}</span>
                                <x-status-badge :tone="$att->passed ? 'emerald' : ($att->submitted_at ? 'rose' : 'amber')" :label="$att->submitted_at ? $att->score_percent.'%' : 'قيد التنفيذ'" />
                            </div>
                            <p class="text-[11px] text-[var(--shg-muted)]">{{ $att->created_at->diffForHumans() }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($specialties as $specialty)
                @php $alreadyPassed = in_array($specialty->id, $passedSpecialtyIds, true); @endphp
                <div class="shg-card p-5 flex flex-col gap-3 {{ $alreadyPassed ? 'border-emerald-500/50' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="space-y-0.5 min-w-0">
                            <h2 class="font-bold text-base wrap-anywhere">{{ $specialty->name_ar }}</h2>
                            <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $specialty->name_en }}</p>
                        </div>
                        @if ($alreadyPassed)
                            <x-status-badge tone="emerald" label="ناجح ✓" />
                        @endif
                    </div>

                    <div class="flex items-center justify-between text-xs text-[var(--shg-muted)] border-t border-[var(--shg-border)] pt-3 mt-auto">
                        <span>{{ $specialty->category_ar }}</span>
                        <span>{{ $specialty->questions_count }} أسئلة</span>
                    </div>

                    <form method="POST" action="{{ route('assessments.start', $specialty) }}">
                        @csrf
                        <button type="submit" class="w-full {{ $alreadyPassed ? 'shg-btn-ghost' : 'shg-btn-primary' }} rounded-xl py-2 text-sm cursor-pointer">
                            {{ $alreadyPassed ? 'إعادة الاختبار' : 'ابدأ الاختبار الآن' }}
                        </button>
                    </form>
                </div>
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state title="لا توجد تخصصات مطابقة للبحث" :actionUrl="route('assessments.index')" actionLabel="عرض كل التخصصات" />
                </div>
            @endforelse
        </div>
    </section>
@endsection
