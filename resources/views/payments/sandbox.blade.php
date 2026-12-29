@extends('layouts.app')

@section('title', 'محاكاة الدفع الآمنة (بيئة التطوير) — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-lg px-4 py-14 sm:px-6">
        <div class="shg-card p-7 space-y-5 text-center">
            <x-status-badge tone="amber" label="وضع التطوير فقط — معطّل في الإنتاج" />
            <h1 class="text-2xl font-bold">بوابة دفع محاكاة ({{ $payment->gateway->label() }})</h1>
            <p class="text-sm text-[var(--shg-muted)] leading-relaxed">
                المرجع: <strong dir="ltr" class="text-[var(--shg-text)]">{{ $payment->reference }}</strong><br>
                المبلغ بالدولار: <strong class="text-emerald-300">{{ $payment->formattedUsdAmount() }}</strong><br>
                المبلغ المحصَّل: <strong>{{ $payment->formattedChargedAmount() }}</strong>
            </p>
            <p class="text-xs text-[var(--shg-muted)]">في الإنتاج يتم التحويل إلى صفحة Paymob أو PayPal المستضافة مع تحقق خادم كامل عبر HMAC / Capture.</p>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <form method="POST" action="{{ route('payments.sandbox.complete', $payment) }}">
                    @csrf
                    <input type="hidden" name="outcome" value="pay">
                    <button type="submit" class="w-full shg-btn-primary rounded-xl py-2.5 text-sm cursor-pointer">تأكيد دفع ناجح</button>
                </form>
                <form method="POST" action="{{ route('payments.sandbox.complete', $payment) }}">
                    @csrf
                    <input type="hidden" name="outcome" value="fail">
                    <button type="submit" class="w-full rounded-xl border border-rose-500/40 py-2.5 text-sm text-rose-300 hover:bg-rose-500/10 cursor-pointer">محاكاة فشل</button>
                </form>
            </div>
        </div>
    </section>
@endsection
