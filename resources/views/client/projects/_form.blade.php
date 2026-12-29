<div class="space-y-5">
    <div class="space-y-1.5">
        <label for="title" class="block text-sm font-medium">عنوان المشروع</label>
        <input id="title" type="text" name="title" value="{{ old('title', $project->title ?? '') }}" required minlength="10" maxlength="180" placeholder="مثال: تطوير متجر إلكتروني سريع باستخدام Laravel" class="shg-input">
    </div>

    <div class="space-y-1.5">
        <label for="description" class="block text-sm font-medium">وصف المشروع وتفاصيله</label>
        <textarea id="description" name="description" rows="7" required minlength="40" placeholder="اشرح الهدف من المشروع والمخرجات المطلوبة وأي معايير قبول مهمة..." class="shg-input">{{ old('description', $project->description ?? '') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-1.5">
            <label for="budget_min" class="block text-sm font-medium">أقل ميزانية ($)</label>
            <input id="budget_min" type="number" name="budget_min" step="1" min="5" value="{{ old('budget_min', isset($project) ? (int) ($project->budget_min_cents / 100) : '') }}" required class="shg-input" dir="ltr">
        </div>
        <div class="space-y-1.5">
            <label for="budget_max" class="block text-sm font-medium">أعلى ميزانية ($)</label>
            <input id="budget_max" type="number" name="budget_max" step="1" min="5" value="{{ old('budget_max', isset($project) ? (int) ($project->budget_max_cents / 100) : '') }}" required class="shg-input" dir="ltr">
        </div>
        <div class="space-y-1.5">
            <label for="duration_days" class="block text-sm font-medium">المدة المتوقعة (أيام)</label>
            <input id="duration_days" type="number" name="duration_days" min="1" max="365" value="{{ old('duration_days', $project->duration_days ?? 14) }}" required class="shg-input" dir="ltr">
        </div>
        <div class="space-y-1.5">
            <label for="deadline_at" class="block text-sm font-medium">موعد التسليم (اختياري)</label>
            <input id="deadline_at" type="date" name="deadline_at" value="{{ old('deadline_at', isset($project) && $project->deadline_at ? $project->deadline_at->format('Y-m-d') : '') }}" class="shg-input" dir="ltr">
        </div>
    </div>

    <div class="space-y-1.5">
        <label for="experience_level" class="block text-sm font-medium">مستوى الخبرة المطلوب</label>
        <select id="experience_level" name="experience_level" required class="shg-input">
            @foreach ($levels as $level)
                <option value="{{ $level->value }}" @selected(old('experience_level', isset($project) ? $project->experience_level->value : 'intermediate') === $level->value)>{{ $level->label() }}</option>
            @endforeach
        </select>
    </div>

    <div class="space-y-2">
        <p class="text-sm font-medium">المهارات المطلوبة (من 1 إلى 8 مهارات)</p>
        @php
            $selectedSkills = old('skills', isset($project) ? $project->skills->pluck('id')->all() : []);
        @endphp
        <div class="grid gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($skills as $skill)
                <label class="flex items-center gap-2 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] px-3 py-2 text-sm cursor-pointer hover:border-emerald-500/60">
                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $selectedSkills)) class="accent-emerald-500">
                    <span>{{ $skill->name }}</span>
                </label>
            @endforeach
        </div>
    </div>
</div>
