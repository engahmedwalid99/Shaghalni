@extends('layouts.app')

@section('title', 'غير مصرح بالوصول — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-xl px-4 py-24 text-center space-y-5">
        <p class="text-6xl font-bold text-rose-400">403</p>
        <h1 class="text-2xl font-bold">غير مصرح لك بالوصول إلى هذه الصفحة</h1>
        <p class="text-[var(--shg-muted)]">تأكد من تسجيل الدخول بالحساب والدور المناسبين لهذه العملية.</p>
        <div class="flex justify-center gap-3 pt-2">
            <a href="{{ route('home') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">العودة للرئيسية</a>
        </div>
    </section>
@endsection
