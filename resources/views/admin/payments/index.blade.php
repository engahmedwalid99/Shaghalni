@extends('layouts.app')

@section('title', 'المدفوعات والإعدادات المالية — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-bold">المدفوعات والإعدادات المالية</h1>
        @include('admin._nav')

        <div class="shg-card p-6 space-y-4">
            <h2 class="text-lg font-bold">إعدادات المنصة المالية القابلة للضبط</h2>
            <form method="POST" action="{{ route('admin.payments.settings') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">نسبة العمولة (Basis Points: 1000 = 10%)</label>
                    <input type="number" name="commission_rate_bps" value="{{ $platformSettings['commission_rate_bps'] }}" required class="shg-input" dir="ltr">
                </div>
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">سعر صرف الجنيه (قروش لكل دولار: 5000 = 50 ج.م)</label>
                    <input type="number" name="egp_rate_piasters" value="{{ $platformSettings['egp_rate_piasters'] }}" required class="shg-input" dir="ltr">
                </div>
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">مدة تعليق الأرباح (أيام عمل بدون جمعة/سبت)</label>
                    <input type="number" name="earnings_hold_business_days" value="{{ $platformSettings['earnings_hold_business_days'] }}" required class="shg-input" dir="ltr">
                </div>
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">الحد الأدنى للسحب (سنتات: 1000 = $10)</label>
                    <input type="number" name="withdrawal_min_cents" value="{{ $platformSettings['withdrawal_min_cents'] }}" required class="shg-input" dir="ltr">
                </div>
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">الحد اليومي للسحب (سنتات: 50000 = $500)</label>
                    <input type="number" name="withdrawal_daily_limit_cents" value="{{ $platformSettings['withdrawal_daily_limit_cents'] }}" required class="shg-input" dir="ltr">
                </div>
                <div>
                    <label class="block text-xs text-[var(--shg-muted)] mb-1">فترة حماية السحب بعد تعديل حساس (ساعات)</label>
                    <input type="number" name="security_cooldown_hours" value="{{ $platformSettings['security_cooldown_hours'] }}" required class="shg-input" dir="ltr">
                </div>
                <div class="sm:col-span-2 lg:col-span-3 flex flex-wrap items-center justify-between gap-4 pt-2">
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="require_kyc_for_first_withdrawal" value="1" @checked($platformSettings['require_kyc_for_first_withdrawal']) class="accent-emerald-500">
                        <span>اشتراط توثيق الهوية قبل السحب</span>
                    </label>
                    <button type="submit" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm cursor-pointer">حفظ الإعدادات</button>
                </div>
            </form>
        </div>

        <div class="shg-card p-6 space-y-3 overflow-x-auto">
            <h2 class="text-lg font-bold">المدفوعات</h2>
            <table class="w-full text-sm text-right">
                <thead class="text-xs text-[var(--shg-muted)] border-b border-[var(--shg-border)]">
                    <tr>
                        <th class="py-2 px-2">المرجع</th>
                        <th class="py-2 px-2">المستخدم</th>
                        <th class="py-2 px-2">الغرض</th>
                        <th class="py-2 px-2">البوابة</th>
                        <th class="py-2 px-2">المبلغ</th>
                        <th class="py-2 px-2">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--shg-border)]">
                    @foreach ($payments as $pay)
                        <tr>
                            <td class="py-2.5 px-2 text-xs" dir="ltr">{{ $pay->reference }}</td>
                            <td class="py-2.5 px-2">{{ $pay->user->name }}</td>
                            <td class="py-2.5 px-2">{{ $pay->purpose->label() }}</td>
                            <td class="py-2.5 px-2">{{ $pay->gateway->value }}</td>
                            <td class="py-2.5 px-2 font-semibold">{{ $pay->formattedUsdAmount() }}</td>
                            <td class="py-2.5 px-2"><x-status-badge :tone="$pay->status->tone()" :label="$pay->status->label()" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $payments->links() }}
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="shg-card p-6 space-y-3">
                <h2 class="text-base font-bold">أحدث مخالفات منع التحايل</h2>
                @forelse ($violations as $v)
                    <div class="border-b border-[var(--shg-border)] pb-2 text-xs space-y-1">
                        <p><strong>{{ $v->user->name }}</strong> — {{ $v->severity }} ({{ implode(', ', $v->detected_types ?? []) }})</p>
                        <p class="text-[var(--shg-muted)] wrap-anywhere">{{ $v->excerpt_masked }}</p>
                    </div>
                @empty
                    <p class="text-xs text-[var(--shg-muted)]">لا توجد مخالفات مسجّلة.</p>
                @endforelse
            </div>
            <div class="shg-card p-6 space-y-3">
                <h2 class="text-base font-bold">أحدث سجلات التدقيق (Audit Log)</h2>
                @forelse ($auditLogs as $log)
                    <div class="border-b border-[var(--shg-border)] pb-2 text-xs flex justify-between gap-2">
                        <span class="wrap-anywhere">{{ $log->action }} — {{ $log->actor?->name ?? 'النظام' }}</span>
                        <span class="text-[var(--shg-muted)] shrink-0">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-xs text-[var(--shg-muted)]">لا توجد سجلات بعد.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
