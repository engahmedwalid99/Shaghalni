@extends('layouts.app')
@section('title', 'تصفّح المشاريع')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">المشاريع المتاحة</h1>

    <form method="GET" class="mt-6 grid gap-3 md:grid-cols-[1fr_14rem_12rem_auto]">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="ابحث في العناوين والوصف" aria-label="بحث">
        <select name="category" class="input" aria-label="التصنيف">
            <option value="">كل التصنيفات</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="sort" class="input" aria-label="الترتيب">
            <option value="">الأحدث</option>
            <option value="budget" @selected(request('sort') === 'budget')>الأعلى ميزانية</option>
        </select>
        <button class="btn btn-primary">تطبيق</button>
    </form>

    <div class="mt-6">
        @if ($projects->isEmpty())
            <div class="panel px-6 py-14 text-center">
                <p class="font-semibold">مفيش مشاريع مطابقة.</p>
                <p class="mt-1 text-sm text-ink-500">جرّب كلمة بحث تانية أو شيل الفلتر.</p>
                <a href="{{ route('projects.index') }}" class="btn btn-outline mt-4">مسح الفلاتر</a>
            </div>
        @else
            <p class="mb-2 text-sm text-ink-500">{{ $projects->total() }} مشروع</p>
            <div class="panel">
                @foreach ($projects as $project)
                    <x-project-row :project="$project" />
                @endforeach
            </div>
            <div class="mt-6">{{ $projects->links() }}</div>
        @endif
    </div>
</div>
@endsection
