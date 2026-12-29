@extends('layouts.app')

@section('title', $freelancer->name.' — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="shg-card p-6 sm:p-8 flex flex-col gap-6 sm:flex-row sm:items-start">
            <x-avatar :user="$freelancer" size="xl" rounded="2xl" />
            <div class="flex-1 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-bold">{{ $freelancer->name }}</h1>
                    @if ($freelancer->is_verified)
                        <x-status-badge tone="emerald" label="موثّق" />
                    @endif
                    @if ($freelancer->hasPassedSkillAssessment())
                        <x-status-badge tone="sky" :label="$freelancer->verifiedSpecialty?->name_ar ? 'مجتاز اختبار: '.$freelancer->verifiedSpecialty->name_ar : 'مهارة موثّقة'" />
                    @endif
                    @if ($freelancer->is_top_rated)
                        <x-status-badge tone="amber" label="ممتاز" />
                    @endif
                </div>
                <p class="text-[var(--shg-muted)]">{{ $freelancer->title ?? 'مستقل' }}</p>
                <div class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-[var(--shg-muted)]">
                    @if ($freelancer->nationality)
                        <span>الجنسية: <strong class="text-[var(--shg-text)]">{{ $freelancer->nationality }}</strong></span>
                    @endif
                    @if ($freelancer->formattedHourlyRate())
                        <span>السعر: <strong class="text-emerald-300">{{ $freelancer->formattedHourlyRate() }}/ساعة</strong></span>
                    @endif
                    <span>الصفقات المكتملة: <strong class="text-[var(--shg-text)]">{{ $freelancer->completed_deals_count }}</strong></span>
                    <span>التقييم: <strong class="text-amber-300">★ {{ $freelancer->formattedRating() }}</strong> ({{ $freelancer->rating_count }})</span>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                <div class="shg-card p-6 space-y-3">
                    <h2 class="text-lg font-bold">نبذة عن المستقل</h2>
                    <p class="text-sm leading-8 text-[#dce8e1] whitespace-pre-line wrap-anywhere">{{ $freelancer->bio ?? 'لم يُضف المستقل نبذة شخصية بعد.' }}</p>
                </div>

                @if ($passedAssessments->isNotEmpty())
                    <div class="shg-card p-6 space-y-4">
                        <div class="flex items-center gap-2">
                            <x-icon name="award" class="h-5 w-5 text-emerald-300" />
                            <h2 class="text-lg font-bold">الاختبارات المجتازة والشهادات</h2>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($passedAssessments as $att)
                                <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/[0.05] p-4 space-y-1.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="font-bold text-sm">{{ $att->specialty->name_ar }}</p>
                                            <p class="text-[11px] text-[var(--shg-muted)]" dir="ltr">{{ $att->specialty->name_en }}</p>
                                        </div>
                                        <x-status-badge :tone="$att->gradeTone()" :label="$att->gradeLabel()" />
                                    </div>
                                    <div class="flex items-center justify-between text-xs text-[var(--shg-muted)] pt-1 border-t border-[var(--shg-border)]">
                                        <span>النتيجة: <strong class="text-emerald-300">{{ $att->score_percent }}%</strong></span>
                                        <span>{{ $att->submitted_at?->format('Y-m-d') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="shg-card p-6 space-y-4">
                    <h2 class="text-lg font-bold">التقييمات والمراجعات ({{ $freelancer->receivedReviews->count() }})</h2>
                    @if ($freelancer->receivedReviews->isEmpty())
                        <p class="text-sm text-[var(--shg-muted)]">لا توجد مراجعات بعد.</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($freelancer->receivedReviews as $review)
                                <div class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 space-y-2">
                                    <div class="flex items-center justify-between gap-2 text-sm">
                                        <span class="font-semibold">{{ $review->reviewer->name }}</span>
                                        <span class="text-amber-300">★ {{ $review->rating }} / 5</span>
                                    </div>
                                    @if ($review->comment)
                                        <p class="text-sm text-[var(--shg-muted)] leading-relaxed wrap-anywhere">{{ $review->comment }}</p>
                                    @endif
                                    <p class="text-xs text-[var(--shg-muted)]">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <aside class="space-y-4">
                <div class="shg-card p-6 space-y-3">
                    <h2 class="text-sm font-bold text-[var(--shg-muted)]">المهارات</h2>
                    @if ($freelancer->skills->isEmpty())
                        <p class="text-xs text-[var(--shg-muted)]">لم تُضف مهارات بعد.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($freelancer->skills as $skill)
                                <a href="{{ route('freelancers.index', ['skill' => $skill->slug]) }}" class="rounded-lg border border-[var(--shg-border)] bg-[var(--shg-bg)] px-3 py-1 text-xs text-[var(--shg-text)] hover:border-emerald-500/60">{{ $skill->name }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </section>
@endsection
