@extends('layouts.app')

@section('title', 'فحص طلب التوثيق — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <a href="{{ route('admin.kyc.index') }}" class="text-sm text-[var(--shg-muted)]">← العودة لقائمة التوثيق</a>
        @include('admin._nav')

        <div class="shg-card p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl font-bold">{{ $kyc->user->name }}</h1>
                    <p class="text-sm text-[var(--shg-muted)]">{{ $kyc->user->email }} — روابط الصور موقّتة وصالحة لـ 5 دقائق فقط، وتم تسجيل المشاهدة في سجل التدقيق.</p>
                </div>
                <x-status-badge :tone="$kyc->status->tone()" :label="$kyc->status->label()" />
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                @foreach (['front' => 'وجه البطاقة', 'back' => 'ظهر البطاقة', 'selfie' => 'سيلفي مع البطاقة'] as $key => $label)
                    <div class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-3 space-y-2">
                        <p class="text-xs font-semibold">{{ $label }}</p>
                        @if ($urls[$key])
                            <img src="{{ $urls[$key] }}" alt="{{ $label }}" loading="lazy" class="w-full h-56 object-contain rounded-lg bg-black/40">
                        @else
                            <p class="text-xs text-rose-300">الصورة غير متوفرة أو حُذفت.</p>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($kyc->status->value === 'pending')
                <div class="grid gap-4 border-t border-[var(--shg-border)] pt-5 md:grid-cols-2">
                    <form method="POST" action="{{ route('admin.kyc.approve', $kyc) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full shg-btn-primary rounded-xl py-2.5 text-sm cursor-pointer">قبول ومنح شارة «موثّق»</button>
                    </form>
                    <form method="POST" action="{{ route('admin.kyc.reject', $kyc) }}" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="reason" required minlength="6" placeholder="سبب الرفض..." class="shg-input text-sm">
                        <button type="submit" class="w-full rounded-xl bg-rose-500 py-2.5 text-sm font-semibold text-white cursor-pointer">رفض الطلب</button>
                    </form>
                </div>
            @endif
        </div>
    </section>
@endsection
