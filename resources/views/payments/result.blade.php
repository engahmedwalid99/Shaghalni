@extends('layouts.app')

@section('title', 'نتيجة عملية الدفع — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-lg px-4 py-14 sm:px-6">
        <div class="shg-card p-8 space-y-5 text-center">
            <x-status-badge :tone="$payment->status->tone()" :label="$payment->status->label()" />

            @if ($payment->status->value === 'paid')
                <h1 class="text-2xl font-bold text-emerald-300">تم تأكيد الدفع بنجاح</h1>
                <p class="text-sm text-[var(--shg-muted)]">تم تأكيد العملية من الخادم بأمان. المبلغ: <strong class="text-[var(--shg-text)]">{{ $payment->formattedUsdAmount() }}</strong></p>
            @elseif ($payment->status->value === 'refunded')
                <h1 class="text-2xl font-bold text-sky-300">تم استرداد المبلغ للمحفظة</h1>
                <p class="text-sm text-[var(--shg-muted)]">{{ $payment->failure_reason }}</p>
            @elseif ($payment->status->value === 'failed')
                <h1 class="text-2xl font-bold text-rose-300">لم تكتمل عملية الدفع</h1>
                <p class="text-sm text-[var(--shg-muted)]">{{ $payment->failure_reason ?? 'لم يتغير أي شيء في حالة المشروع ويمكنك المحاولة مجددًا.' }}</p>
            @else
                <h1 class="text-2xl font-bold text-amber-300">بانتظار تأكيد البوابة</h1>
                <p class="text-sm text-[var(--shg-muted)]">ننتظر تأكيدًا رسميًا من خادم بوابة الدفع قبل تفعيل الصفقة أو إضافة الرصيد.</p>
            @endif

            <p class="text-xs text-[var(--shg-muted)]" dir="ltr">Reference: {{ $payment->reference }}</p>

            <div class="flex flex-wrap justify-center gap-3 pt-2">
                @if ($deal?->conversation)
                    <a href="{{ route('messages.show', $deal->conversation) }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">فتح محادثة الصفقة</a>
                @endif
                <a href="{{ route('wallet.index') }}" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm">المحفظة والرصيد</a>
                <a href="{{ route('dashboard') }}" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm">لوحة الحساب</a>
            </div>
        </div>
    </section>
@endsection
