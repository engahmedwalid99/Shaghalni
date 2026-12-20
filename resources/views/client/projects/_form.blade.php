@php $editing = $project->exists; @endphp
<form method="POST" action="{{ $editing ? route('client.projects.update', $project) : route('client.projects.store') }}" class="panel space-y-5 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label for="title" class="label">عنوان المشروع</label>
        <input id="title" name="title" value="{{ old('title', $project->title) }}" class="input" required placeholder="مثال: تصميم موقع تعريفي لشركة مقاولات">
        @error('title') <p class="err">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="label">التصنيف</label>
        <select id="category_id" name="category_id" class="input" required>
            <option value="">اختار التصنيف</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="err">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="label">تفاصيل المشروع</label>
        <textarea id="description" name="description" rows="8" class="input" required placeholder="اشرح المطلوب، والمخرجات اللي هتستلمها، وأي ملاحظات مهمة.">{{ old('description', $project->description) }}</textarea>
        @error('description') <p class="err">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="budget_min" class="label">أقل ميزانية ($)</label>
            <input id="budget_min" type="number" step="0.01" min="5" name="budget_min" value="{{ old('budget_min', $project->budget_min) }}" class="input" required>
            @error('budget_min') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="budget_max" class="label">أعلى ميزانية ($)</label>
            <input id="budget_max" type="number" step="0.01" min="5" name="budget_max" value="{{ old('budget_max', $project->budget_max) }}" class="input" required>
            @error('budget_max') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="deadline" class="label">موعد التسليم (اختياري)</label>
            <input id="deadline" type="date" name="deadline" value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}" class="input">
            @error('deadline') <p class="err">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center gap-3 border-t border-ink-200 pt-5">
        <button class="btn btn-primary">{{ $editing ? 'حفظ وإعادة الإرسال للمراجعة' : 'إرسال للمراجعة' }}</button>
        <a href="{{ route('client.projects.index') }}" class="btn btn-ghost">إلغاء</a>
    </div>
</form>
