@extends('layouts.app')

@section('title', 'تصفّح المشاريع — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold">المشاريع المفتوحة</h1>
                <p class="mt-1 text-sm text-[var(--shg-muted)]">ابحث وفلتر حسب المهارة والميزانية ومستوى الخبرة وقدّم عرضك مجانًا.</p>
            </div>
            @if (auth()->check() && auth()->user()->isClient())
                <a href="{{ route('client.projects.create') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm shrink-0">انشر مشروعك</a>
            @endif
        </div>

        <form method="GET" action="{{ route('projects.index') }}" class="shg-card p-5 mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label class="block text-xs text-[var(--shg-muted)] mb-1">بحث نصي</label>
                <input type="search" name="q" value="{{ $q }}" placeholder="كلمة مفتاحية..." class="shg-input">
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
            <div>
                <label class="block text-xs text-[var(--shg-muted)] mb-1">مستوى الخبرة</label>
                <select name="experience" class="shg-input">
                    <option value="">الكل</option>
                    @foreach (\App\Enums\ExperienceLevel::cases() as $level)
                        <option value="{{ $level->value }}" @selected($experience === $level->value)>{{ $level->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">أدنى $</label>
                    <input type="number" name="budget_min" value="{{ $budgetMin }}" min="0" step="10" placeholder="50" class="shg-input">
                </div>
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">أعلى $</label>
                    <input type="number" name="budget_max" value="{{ $budgetMax }}" min="0" step="10" placeholder="2000" class="shg-input">
                </div>
            </div>
            <div>
                <label class="block text-xs text-[var(--shg-muted)] mb-1">الترتيب</label>
                <div class="flex gap-2">
                    <select name="sort" class="shg-input">
                        <option value="latest" @selected($sort === 'latest')>الأحدث</option>
                        <option value="budget_high" @selected($sort === 'budget_high')>الأعلى ميزانية</option>
                        <option value="budget_low" @selected($sort === 'budget_low')>الأقل ميزانية</option>
                        <option value="fewest_proposals" @selected($sort === 'fewest_proposals')>الأقل عروضًا</option>
                    </select>
                    <button type="submit" class="shg-btn-primary rounded-xl px-4 text-sm shrink-0 cursor-pointer">تصفية</button>
                </div>
            </div>
        </form>

        @if ($projects->isEmpty())
            <x-empty-state title="لا توجد مشاريع مطابقة" description="جرّب تخفيف الفلاتر أو البحث بكلمات أخرى." :actionUrl="route('projects.index')" actionLabel="إعادة تعيين الفلاتر" />
        @else
            <div class="grid gap-4">
                @foreach ($projects as $project)
                    <a href="{{ route('projects.show', $project) }}" class="shg-card block p-6 hover:border-emerald-500/60 transition space-y-3">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <h2 class="text-lg font-bold wrap-anywhere">{{ $project->title }}</h2>
                            <span class="shrink-0 rounded-lg bg-emerald-500/12 px-3 py-1 text-sm font-semibold text-emerald-300 whitespace-nowrap">{{ $project->formattedBudgetRange() }}</span>
                        </div>
                        <p class="text-sm text-[var(--shg-muted)] leading-relaxed wrap-anywhere">{{ mb_substr($project->description, 0, 220) }}{{ mb_strlen($project->description) > 220 ? '...' : '' }}</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($project->skills as $skill)
                                <span class="rounded-md border border-[var(--shg-border)] bg-[var(--shg-bg)] px-2.5 py-0.5 text-xs text-[var(--shg-muted)]">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 border-t border-[var(--shg-border)] pt-3 text-xs text-[var(--shg-muted)]">
                            <span class="inline-flex items-center gap-1.5"><x-avatar :user="$project->client" size="xs" />{{ $project->client->name }} @if ($project->client->is_verified)<x-icon name="badge-check" class="h-3.5 w-3.5 text-emerald-400" />@endif</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="award" class="h-3.5 w-3.5" />{{ $project->experience_level->label() }}</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="clock" class="h-3.5 w-3.5" />{{ $project->duration_days }} يوم</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="send" class="h-3.5 w-3.5" />{{ $project->proposals_count }} عرض</span>
                            <span class="mr-auto">{{ $project->published_at?->diffForHumans() }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        @endif
    </section>
@endsection
