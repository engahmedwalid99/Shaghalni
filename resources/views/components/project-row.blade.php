@props(['project'])
<a href="{{ route('projects.show', $project) }}" class="group flex items-stretch gap-5 border-b border-ink-200 bg-white px-5 py-5 transition first:rounded-t-xl last:rounded-b-xl last:border-b-0 hover:bg-lapis-50/60">
    <div class="min-w-0 flex-1">
        <h3 class="text-lg font-bold leading-snug text-ink transition group-hover:text-lapis-700">{{ $project->title }}</h3>
        <p class="mt-1.5 line-clamp-2 max-w-2xl text-sm leading-relaxed text-ink-500">{{ Str::limit(strip_tags($project->description), 170) }}</p>
        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-ink-500">
            <span class="rounded-md bg-lapis-50 px-2 py-0.5 font-semibold text-lapis-700">{{ $project->category->name }}</span>
            <span class="flex items-center gap-1"><x-icon name="file-text" class="size-3.5" /> {{ $project->proposals_count ?? 0 }} عرض</span>
            <span class="flex items-center gap-1"><x-icon name="clock" class="size-3.5" /> {{ ($project->approved_at ?? $project->created_at)->diffForHumans() }}</span>
        </div>
    </div>
    <div class="flex shrink-0 flex-col justify-center border-s border-ink-200 ps-5 text-end">
        <span class="text-xs text-ink-500">الميزانية</span>
        <span class="mt-0.5 whitespace-nowrap text-lg font-extrabold text-lapis-700">${{ number_format($project->budget_min) }}–{{ number_format($project->budget_max) }}</span>
    </div>
</a>