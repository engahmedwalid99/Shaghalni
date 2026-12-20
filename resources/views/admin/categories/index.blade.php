@extends('layouts.app')
@section('title', 'التصنيفات')

@section('content')
<div class="mx-auto max-w-3xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">التصنيفات</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 flex gap-2">
        @csrf
        <div class="flex-1">
            <input name="name" value="{{ old('name') }}" class="input" placeholder="اسم تصنيف جديد" aria-label="اسم التصنيف" required>
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>
        <button class="btn btn-primary shrink-0">إضافة</button>
    </form>

    <div class="panel mt-6 divide-y divide-ink-100">
        @forelse ($categories as $category)
            <div class="flex flex-wrap items-center gap-3 px-5 py-3">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex flex-1 gap-2">
                    @csrf @method('PUT')
                    <input name="name" value="{{ $category->name }}" class="input" aria-label="اسم التصنيف" required>
                    <button class="btn btn-outline shrink-0">حفظ</button>
                </form>
                <span class="text-xs text-ink-500">{{ $category->projects_count }} مشروع</span>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('تمسح التصنيف؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm border border-red-200 text-red-700 hover:bg-red-50" @disabled($category->projects_count > 0)>مسح</button>
                </form>
            </div>
        @empty
            <p class="px-5 py-10 text-center text-sm text-ink-500">مفيش تصنيفات.</p>
        @endforelse
    </div>
</div>
@endsection
