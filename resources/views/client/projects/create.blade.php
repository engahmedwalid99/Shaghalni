@extends('layouts.app')

@section('title', 'نشر مشروع جديد — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">انشر مشروعك مجانًا</h1>
            <p class="text-sm text-[var(--shg-muted)] mt-1">سيُراجع المشروع سريعًا من فريق الإدارة قبل ظهوره للمستقلين، ولا يُدفع أي مبلغ إلا عند قبولك عرضًا.</p>
        </div>

        <form method="POST" action="{{ route('client.projects.store') }}" class="shg-card p-6 sm:p-8 space-y-6">
            @csrf
            @include('client.projects._form')
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-[var(--shg-border)]">
                <a href="{{ route('client.projects.index') }}" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm">إلغاء</a>
                <button type="submit" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm cursor-pointer">إرسال المشروع للمراجعة</button>
            </div>
        </form>
    </section>
@endsection
