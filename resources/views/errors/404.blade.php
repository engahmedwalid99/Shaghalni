@extends('layouts.app')

@section('title', 'الصفحة غير موجودة — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-xl px-4 py-24 text-center space-y-5">
        <p class="text-6xl font-bold text-[var(--shg-primary)]">404</p>
        <h1 class="text-2xl font-bold">تعذّر العثور على الصفحة المطلوبة</h1>
        <p class="text-[var(--shg-muted)]">ربما نُقل الرابط أو لم يعد متاحًا. يمكنك العودة إلى الصفحة الرئيسية أو تصفّح المشاريع المفتوحة.</p>
        <div class="flex justify-center gap-3 pt-2">
            <a href="{{ route('home') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">الرئيسية</a>
            <a href="{{ route('projects.index') }}" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm">تصفّح المشاريع</a>
        </div>
    </section>
@endsection
