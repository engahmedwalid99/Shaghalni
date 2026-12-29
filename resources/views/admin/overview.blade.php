@extends('layouts.app')

@section('title', 'لوحة الإدارة — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl sm:text-3xl font-bold">لوحة الإدارة</h1>
        @include('admin._nav')

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">إجمالي المستخدمين</p>
                <p class="text-2xl font-bold">{{ $stats['users'] }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">مشاريع تنتظر المراجعة</p>
                <p class="text-2xl font-bold text-amber-300">{{ $stats['pending_projects'] }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">توثيق هوية معلّق</p>
                <p class="text-2xl font-bold text-sky-300">{{ $stats['pending_kyc'] }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">طلبات سحب معلّقة</p>
                <p class="text-2xl font-bold text-emerald-300">{{ $stats['pending_withdrawals'] }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">مشاريع مفتوحة</p>
                <p class="text-2xl font-bold">{{ $stats['open_projects'] }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">صفقات نشطة</p>
                <p class="text-2xl font-bold">{{ $stats['active_deals'] }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">بلاغات مفتوحة</p>
                <p class="text-2xl font-bold text-rose-300">{{ $stats['open_reports'] }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">حجم المدفوعات المؤكدة</p>
                <p class="text-2xl font-bold text-emerald-300">{{ \App\ValueObjects\Money::formatUsdCents($stats['paid_volume_cents']) }}</p>
            </div>
        </div>

        <div class="shg-card p-6 space-y-4">
            <h2 class="text-lg font-bold">أحدث المدفوعات</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="text-xs text-[var(--shg-muted)] border-b border-[var(--shg-border)]">
                        <tr>
                            <th class="py-2 px-2">المرجع</th>
                            <th class="py-2 px-2">المستخدم</th>
                            <th class="py-2 px-2">البوابة</th>
                            <th class="py-2 px-2">المبلغ</th>
                            <th class="py-2 px-2">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--shg-border)]">
                        @foreach ($recentPayments as $pay)
                            <tr>
                                <td class="py-2.5 px-2 text-xs" dir="ltr">{{ $pay->reference }}</td>
                                <td class="py-2.5 px-2">{{ $pay->user->name }}</td>
                                <td class="py-2.5 px-2">{{ $pay->gateway->value }}</td>
                                <td class="py-2.5 px-2 font-semibold">{{ $pay->formattedUsdAmount() }}</td>
                                <td class="py-2.5 px-2"><x-status-badge :tone="$pay->status->tone()" :label="$pay->status->label()" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
