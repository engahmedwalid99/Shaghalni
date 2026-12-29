@extends('layouts.app')

@section('title', 'المستقلون — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold">دليل المستقلين</h1>
            <p class="mt-1 text-sm text-[var(--shg-muted)]">تعرّف على المستقلين الموثّقين وأصحاب التقييمات المرتفعة في مختلف التخصصات.</p>
        </div>

        <form method="GET" action="{{ route('freelancers.index') }}" class="shg-card p-5 mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs text-[var(--shg-muted)] mb-1">بحث</label>
                <input type="search" name="q" value="{{ $q }}" placeholder="الاسم، المسمى الوظيفي، النبذة..." class="shg-input">
            </div>
            <div>
                <label class="block text-xs text-[var(--shg-muted)] mb-1">المهارة</label>
                <select name="skill" class="shg-input">
                    <option value="">الكل</option>
                    @foreach ($skills as $skill)
                        <option value="{{ $skill['slug'] }}" @selected($skillSlug === $skill['slug'])>{{ $skill['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-4 pb-2 text-sm">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="verified" value="1" @checked($verified) class="accent-emerald-500">
                    <span>موثّق</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="top_rated" value="1" @checked($topRated) class="accent-emerald-500">
                    <span>ممتاز</span>
                </label>
            </div>
            <button type="submit" class="shg-btn-primary rounded-xl py-2.5 text-sm cursor-pointer">تطبيق الفلاتر</button>
        </form>

        @if ($freelancers->isEmpty())
            <x-empty-state title="لا يوجد مستقلون مطابقون" description="جرّب تغيير المهارة أو إلغاء بعض الفلاتر." :actionUrl="route('freelancers.index')" actionLabel="عرض الجميع" />
        @else
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($freelancers as $freelancer)
                    <a href="{{ route('freelancers.show', $freelancer) }}" class="shg-card p-6 hover:border-emerald-500/60 transition flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            <x-avatar :user="$freelancer" size="md" />
                            <div class="flex-1 min-w-0">
                                <h2 class="font-bold text-base wrap-anywhere">{{ $freelancer->name }}</h2>
                                <p class="text-xs text-[var(--shg-muted)] wrap-anywhere">{{ $freelancer->title ?? 'مستقل على شغلني' }}</p>
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    @if ($freelancer->is_verified)
                                        <x-status-badge tone="emerald" label="موثّق" />
                                    @endif
                                    @if ($freelancer->hasPassedSkillAssessment())
                                        <x-status-badge tone="sky" :label="$freelancer->verifiedSpecialty?->name_ar ? 'مجتاز: '.$freelancer->verifiedSpecialty->name_ar : 'مهارة موثّقة'" />
                                    @endif
                                    @if ($freelancer->is_top_rated)
                                        <x-status-badge tone="amber" label="ممتاز" />
                                    @endif
                                </div>
                            </div>
                        </div>

                        <p class="text-sm text-[var(--shg-muted)] leading-relaxed line-clamp-3 wrap-anywhere">{{ $freelancer->bio ?? 'لا توجد نبذة بعد.' }}</p>

                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($freelancer->skills->take(4) as $skill)
                                <span class="rounded-md border border-[var(--shg-border)] bg-[var(--shg-bg)] px-2 py-0.5 text-xs text-[var(--shg-muted)]">{{ $skill->name }}</span>
                            @endforeach
                        </div>

                        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-[var(--shg-border)] pt-3 text-xs text-[var(--shg-muted)]">
                            <span class="inline-flex items-center gap-1 text-amber-300"><x-icon name="star" class="h-3.5 w-3.5" />{{ $freelancer->formattedRating() }} ({{ $freelancer->rating_count }})</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="check-circle" class="h-3.5 w-3.5" />{{ $freelancer->completed_deals_count }} صفقة</span>
                            @if ($freelancer->formattedHourlyRate())
                                <span class="inline-flex items-center gap-1 font-semibold text-emerald-300"><x-icon name="dollar" class="h-3.5 w-3.5" />{{ $freelancer->formattedHourlyRate() }}/س</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $freelancers->links() }}
            </div>
        @endif
    </section>
@endsection
