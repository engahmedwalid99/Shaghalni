@extends('layouts.app')

@section('title', 'الأسعار ونسبة الخدمة — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <h1 class="text-3xl sm:text-4xl font-bold">شفافية كاملة في الأسعار والعمولة</h1>
            <p class="text-[var(--shg-muted)] leading-relaxed">لا رسوم خفية ولا اشتراكات شهرية. نشر المشاريع وتقديم العروض مجانيان تمامًا.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="shg-card p-6 text-center space-y-2">
                <p class="text-sm text-[var(--shg-muted)]">نشر المشاريع</p>
                <p class="text-3xl font-bold text-emerald-300">مجاني</p>
                <p class="text-xs text-[var(--shg-muted)]">للعملاء دون أي التزام مالي حتى قبول عرض.</p>
            </div>
            <div class="shg-card p-6 text-center space-y-2 border-emerald-500/40">
                <p class="text-sm text-[var(--shg-muted)]">نسبة خدمة المنصة</p>
                <p class="text-3xl font-bold" style="color: var(--shg-primary);">{{ $commissionPercent }}%</p>
                <p class="text-xs text-[var(--shg-muted)]">تُحتسب فقط من قيمة الصفقة المكتملة.</p>
            </div>
            <div class="shg-card p-6 text-center space-y-2">
                <p class="text-sm text-[var(--shg-muted)]">الحد الأدنى للسحب</p>
                <p class="text-3xl font-bold">{{ \App\ValueObjects\Money::formatUsdCents($withdrawalMinCents) }}</p>
                <p class="text-xs text-[var(--shg-muted)]">متاح بعد {{ $holdDays }} يوم عمل من تأكيد الاستلام.</p>
            </div>
        </div>

        <div class="shg-card p-6 sm:p-8 space-y-4" x-data="{ gross: 500, bps: {{ $commissionBps }}, egp: {{ $egpRatePiasters }} }">
            <h2 class="text-xl font-bold">حاسبة صافي الربح الفورية</h2>
            <p class="text-sm text-[var(--shg-muted)]">جرّب أي قيمة عرض لترى عمولة المنصة وصافي أرباح المستقل وما يعادلها بالجنيه المصري عند الدفع عبر Paymob.</p>
            <div class="grid gap-4 sm:grid-cols-4 items-end">
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">قيمة العرض ($)</label>
                    <input type="number" x-model="gross" min="5" step="5" class="shg-input" dir="ltr">
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] p-3">
                    <span class="block text-xs text-[var(--shg-muted)]">نسبة الخدمة ({{ $commissionPercent }}%)</span>
                    <strong class="text-amber-300" x-text="'$' + ((Math.round((Number(gross || 0) * 100) * bps / 10000)) / 100).toFixed(2)"></strong>
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] p-3">
                    <span class="block text-xs text-[var(--shg-muted)]">صافي ربح المستقل</span>
                    <strong class="text-emerald-300" x-text="'$' + ((Math.max(0, Math.round(Number(gross || 0) * 100) - Math.round((Number(gross || 0) * 100) * bps / 10000))) / 100).toFixed(2)"></strong>
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] p-3">
                    <span class="block text-xs text-[var(--shg-muted)]">المقابل المحلي (Paymob)</span>
                    <strong x-text="((Math.round(Number(gross || 0) * egp)) / 100).toFixed(2) + ' ج.م'"></strong>
                </div>
            </div>
        </div>
    </section>
@endsection
