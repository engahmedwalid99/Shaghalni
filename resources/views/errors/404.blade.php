@extends('layouts.app')
@section('title', 'الصفحة مش موجودة')

@section('content')
<div class="mx-auto max-w-xl px-4 py-24 text-center">
    <span class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-lapis-50 text-lapis-600"><x-icon name="search" class="size-8" /></span>
    <p class="mt-6 font-display text-7xl font-bold text-lapis-700">404</p>
    <h1 class="mt-2 text-2xl font-bold">الصفحة مش موجودة</h1>
    <p class="mt-3 leading-8 text-ink-500">الرابط ممكن يكون غلط أو الصفحة اتنقلت. جرّب من الصفحة الرئيسية.</p>
    <div class="mt-8 flex justify-center gap-3">
        <a href="{{ route('home') }}" class="btn btn-primary"><x-icon name="house" class="size-4" /> الرئيسية</a>
        <a href="{{ url()->previous() }}" class="btn btn-outline">رجوع</a>
    </div>
</div>
@endsection