@extends('layouts.app')

@section('title', config('shagalni.name').' — '.config('shagalni.tagline'))

@section('content')
    <section class="relative overflow-hidden border-b border-[var(--shg-border)]">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <div class="mx-auto max-w-3xl text-center space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-4 py-1.5 text-xs font-medium text-emerald-300">
                    <x-icon name="shield" class="h-3.5 w-3.5" />
                    منصة العمل الحر العربية بنظام المشاريع والضمان المالي
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.22]">
                    أنجز مشاريعك مع نخبة المستقلين —
                    <span style="color: var(--shg-primary);">{{ config('shagalni.tagline') }}</span>
                </h1>

                <p class="text-base sm:text-lg text-[var(--shg-muted)] leading-relaxed">
                    انشر مشروعك مجانًا، استقبل عروضًا مدروسة، واحتجز قيمة الصفقة بأمان لدى {{ config('shagalni.name') }} حتى تؤكد استلام العمل بنفسك. عمولة شفافة {{ $commissionPercent }}% فقط عند إتمام الصفقة.
                </p>

                <form action="{{ route('projects.index') }}" method="GET" class="mx-auto flex max-w-xl flex-col gap-2 sm:flex-row">
                    <div class="relative flex-1">
                        <x-icon name="search" class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[var(--shg-muted)]" />
                        <input type="search" name="q" placeholder="ابحث عن مشروع... مثال: Laravel، تصميم واجهات، SEO" class="shg-input pr-10">
                    </div>
                    <button type="submit" class="shg-btn-primary inline-flex items-center justify-center gap-1.5 rounded-xl px-6 py-2.5 text-sm shrink-0 cursor-pointer"><x-icon name="search" />ابحث</button>
                </form>

                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    @auth
                        @if (auth()->user()->isClient())
                            <a href="{{ route('client.projects.create') }}" class="shg-btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm"><x-icon name="plus" />انشر مشروعك</a>
                        @else
                            <a href="{{ route('projects.index') }}" class="shg-btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm"><x-icon name="briefcase" />تصفّح المشاريع</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="shg-btn-ghost inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm"><x-icon name="layout" />لوحة الحساب</a>
                    @else
                        <a href="{{ route('register') }}?role=client" class="shg-btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm"><x-icon name="plus" />انشر مشروعك</a>
                        <a href="{{ route('register') }}" class="shg-btn-ghost inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm"><x-icon name="sparkles" />ابدأ الآن</a>
                    @endauth
                </div>
            </div>

            <div class="mx-auto mt-14 grid max-w-3xl grid-cols-3 gap-4">
                <div class="shg-card p-5 text-center space-y-1.5">
                    <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-300"><x-icon name="briefcase" class="h-4.5 w-4.5" /></div>
                    <p class="text-2xl sm:text-3xl font-extrabold" style="color: var(--shg-primary);">{{ number_format($stats['open_projects']) }}</p>
                    <p class="text-xs sm:text-sm text-[var(--shg-muted)]">مشروع مفتوح</p>
                </div>
                <div class="shg-card p-5 text-center space-y-1.5">
                    <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-xl bg-sky-500/15 text-sky-300"><x-icon name="users" class="h-4.5 w-4.5" /></div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[var(--shg-text)]">{{ number_format($stats['freelancers']) }}</p>
                    <p class="text-xs sm:text-sm text-[var(--shg-muted)]">مستقل نشط</p>
                </div>
                <div class="shg-card p-5 text-center space-y-1.5">
                    <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/15 text-amber-300"><x-icon name="check-circle" class="h-4.5 w-4.5" /></div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[var(--shg-text)]">{{ number_format($stats['completed_deals']) }}</p>
                    <p class="text-xs sm:text-sm text-[var(--shg-muted)]">صفقة مكتملة</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold">كيف تعمل {{ config('shagalni.name') }}؟</h2>
                <p class="mt-1 text-sm text-[var(--shg-muted)]">أربع خطوات واضحة تحمي العميل والمستقل معًا في كل صفقة.</p>
            </div>
            <a href="{{ route('how-it-works') }}" class="inline-flex items-center gap-1.5 text-sm font-medium hover:underline" style="color: var(--shg-primary);">اقرأ الدليل الكامل <x-icon name="arrow-left" /></a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'file-text', 'num' => '1', 'title' => 'انشر مشروعك مجانًا', 'desc' => 'حدّد النطاق والميزانية والمدة والمهارات المطلوبة، ويُراجع المشروع سريعًا قبل نشره.'],
                ['icon' => 'layers', 'num' => '2', 'title' => 'قارن العروض المقدّمة', 'desc' => 'يقدّم المستقلون عروضهم بشفافية كاملة للسعر والمدة وتفاصيل التنفيذ.'],
                ['icon' => 'shield', 'num' => '3', 'title' => 'اقبل العرض مع الضمان', 'desc' => 'عند الدفع يُحتجز المبلغ لدى المنصة وتُفتح محادثة خاصة ومباشرة للصفقة.'],
                ['icon' => 'check-circle', 'num' => '4', 'title' => 'استلم العمل وأكّد', 'desc' => 'بعد تأكيد الاستلام تُضاف المستحقات للرصيد المعلّق للمستقل وتُحرَّر بعد مدة الحماية.'],
            ] as $step)
                <div class="shg-card p-6 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-[#04130d]" style="background-color: var(--shg-primary);"><x-icon :name="$step['icon']" class="h-5 w-5" /></span>
                        <span class="text-xs font-bold text-[var(--shg-muted)]">خطوة {{ $step['num'] }}</span>
                    </div>
                    <h3 class="text-base font-bold">{{ $step['title'] }}</h3>
                    <p class="text-sm text-[var(--shg-muted)] leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold">أحدث المشاريع المفتوحة</h2>
                <p class="mt-1 text-sm text-[var(--shg-muted)]">مشاريع حقيقية مراجَعة ومفتوحة لاستقبال العروض الآن.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium hover:underline" style="color: var(--shg-primary);">عرض كل المشاريع <x-icon name="arrow-left" /></a>
        </div>

        @if (count($projects) === 0)
            <x-empty-state title="لا توجد مشاريع مفتوحة حاليًا" description="كن أول من ينشر مشروعًا على المنصة واستقبل عروض المستقلين." :actionUrl="route('register')" actionLabel="انشر مشروعك" />
        @else
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach ($projects as $project)
                    <a href="{{ $project['url'] }}" class="shg-card block p-6 hover:border-emerald-500/60 transition space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="text-lg font-bold leading-snug wrap-anywhere">{{ $project['title'] }}</h3>
                            <span class="shrink-0 inline-flex items-center gap-1 rounded-lg bg-emerald-500/12 px-3 py-1 text-sm font-semibold text-emerald-300 whitespace-nowrap"><x-icon name="dollar" class="h-3.5 w-3.5" />{{ $project['budget'] }}</span>
                        </div>
                        <p class="text-sm text-[var(--shg-muted)] leading-relaxed wrap-anywhere">{{ $project['excerpt'] }}{{ mb_strlen($project['excerpt']) >= 140 ? '...' : '' }}</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($project['skills'] as $skill)
                                <span class="inline-flex items-center gap-1 rounded-md border border-[var(--shg-border)] bg-[var(--shg-bg)] px-2.5 py-0.5 text-xs text-[var(--shg-muted)]"><x-icon name="tag" class="h-3 w-3 opacity-70" />{{ $skill['name'] }}</span>
                            @endforeach
                        </div>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 border-t border-[var(--shg-border)] pt-3 text-xs text-[var(--shg-muted)]">
                            <span class="inline-flex items-center gap-1.5"><x-avatar :src="$project['client_avatar'] ?? null" :name="$project['client_name']" size="xs" />{{ $project['client_name'] }}@if ($project['client_verified']) <x-icon name="badge-check" class="h-3.5 w-3.5 text-emerald-400" />@endif</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="award" class="h-3.5 w-3.5" />{{ $project['experience_level'] }}</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="clock" class="h-3.5 w-3.5" />{{ $project['duration_days'] }} يوم</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="send" class="h-3.5 w-3.5" />{{ $project['proposals_count'] }} عرض</span>
                            <span class="mr-auto">{{ $project['published_human'] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if (count($skills) > 0)
            <div class="mt-10 flex flex-wrap items-center justify-center gap-2">
                @foreach ($skills as $skill)
                    <a href="{{ route('projects.index', ['skill' => $skill['slug']]) }}" class="rounded-full border border-[var(--shg-border)] bg-[var(--shg-surface)] px-4 py-1.5 text-xs font-medium text-[var(--shg-muted)] hover:border-emerald-500/60 hover:text-[var(--shg-text)] transition">{{ $skill['name'] }}</a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
