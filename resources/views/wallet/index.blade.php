@extends('layouts.app')

@section('title', 'الرصيد والمحفظة — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">الرصيد والمحفظة</h1>
            <p class="text-sm text-[var(--shg-muted)] mt-1">سجل مالي غير قابل للتعديل لكل حركة داخل {{ config('shagalni.name') }}.</p>
        </div>

        @if ($user->isInWithdrawalCooldown())
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-200">
                <strong>تنبيه حماية السحب:</strong>
                السحب معلّق مؤقتًا بسبب «{{ $user->security_cooldown_reason ?? 'تعديل إعدادات أمنية' }}»، ويُفتح مجددًا في
                <strong dir="ltr">{{ $user->security_cooldown_until?->format('Y-m-d H:i') }}</strong>.
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">قابل للسحب</p>
                <p class="text-2xl font-bold text-emerald-300">{{ $wallet->formattedAvailable() }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">معلّق (قيد الحماية)</p>
                <p class="text-2xl font-bold text-amber-300">{{ $wallet->formattedPending() }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">محجوز لطلبات السحب</p>
                <p class="text-2xl font-bold text-sky-300">{{ $wallet->formattedHeld() }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">إجمالي الأرباح</p>
                <p class="text-2xl font-bold">{{ $wallet->formattedTotalEarned() }}</p>
            </div>
            <div class="shg-card p-5 space-y-1">
                <p class="text-xs text-[var(--shg-muted)]">تم سحبه</p>
                <p class="text-2xl font-bold">{{ $wallet->formattedTotalWithdrawn() }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">شحن الرصيد</h2>
                <p class="text-xs text-[var(--shg-muted)]">سعر الصرف الحالي لـ Paymob: {{ number_format($egpRatePiasters / 100, 2) }} ج.م لكل دولار.</p>
                <form method="POST" action="{{ route('wallet.topup') }}" class="space-y-4" x-data="{ amount: '50', rate: {{ $egpRatePiasters }} }">
                    @csrf
                    <input type="hidden" name="idempotency_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm mb-1">المبلغ بالدولار ($)</label>
                            <input type="number" name="amount" x-model="amount" step="0.01" min="5" required class="shg-input" dir="ltr">
                        </div>
                        <div>
                            <label class="block text-sm mb-1">البوابة</label>
                            <select name="gateway" class="shg-input">
                                <option value="paymob">Paymob (محلي بالجنيه المصري)</option>
                                <option value="paypal">PayPal (دولي بالدولار)</option>
                            </select>
                        </div>
                    </div>
                    <p class="text-xs text-[var(--shg-muted)]">ما يعادل عبر Paymob: <strong class="text-emerald-300" x-text="((Math.round(Number(amount || 0) * rate)) / 100).toFixed(2) + ' ج.م'"></strong></p>
                    <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm cursor-pointer">متابعة لشحن المحفظة</button>
                </form>
            </div>

            <div class="shg-card p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-bold">طلب سحب الأرباح</h2>
                    <span class="text-xs text-[var(--shg-muted)]">الحد الأدنى {{ \App\ValueObjects\Money::formatUsdCents($minWithdrawalCents) }}</span>
                </div>

                @if ($requireKyc && ! $user->is_verified)
                    <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-3 text-xs text-amber-200 flex items-center justify-between gap-2">
                        <span>يتطلب السحب توثيق الهوية أولًا لحماية حسابك.</span>
                        <a href="{{ route('kyc.index') }}" class="underline font-bold shrink-0">توثيق الهوية</a>
                    </div>
                @endif

                <form method="POST" action="{{ route('wallet.withdrawals.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="idempotency_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm mb-1">المبلغ ($)</label>
                            <input type="number" name="amount" step="0.01" min="{{ (int) ($minWithdrawalCents / 100) }}" required class="shg-input" dir="ltr">
                        </div>
                        <div>
                            <label class="block text-sm mb-1">وسيلة الاستلام</label>
                            <select name="method" required class="shg-input">
                                @foreach ($methods as $method)
                                    <option value="{{ $method->value }}" @selected($user->payout_method === $method->value)>{{ $method->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm mb-1">بيانات حساب الاستلام (تُحفظ مشفّرة)</label>
                        <input type="text" name="account_details" required value="{{ old('account_details', $user->payout_details_encrypted ?? '') }}" placeholder="رقم IBAN / رقم المحفظة / بريد PayPal" class="shg-input" dir="ltr">
                    </div>
                    <p class="text-xs text-[var(--shg-muted)]">الحد اليومي: {{ \App\ValueObjects\Money::formatUsdCents($dailyLimitCents) }} (المبالغ الأعلى تخضع لمراجعة إضافية).</p>
                    <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm cursor-pointer">تقديم طلب السحب</button>
                </form>
            </div>
        </div>

        @if ($pendingSchedules->isNotEmpty())
            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">تواريخ تحرير الأرباح المعلّقة</h2>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pendingSchedules as $sched)
                        <div class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 text-sm space-y-1">
                            <p class="font-bold text-amber-300">{{ $sched->formattedAmount() }}</p>
                            <p class="text-xs text-[var(--shg-muted)]">{{ $sched->reference }}</p>
                            <p class="text-xs">متاح للسحب في: <strong>{{ $sched->available_at?->format('Y-m-d') }}</strong></p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">طلبات السحب</h2>
                @if ($withdrawals->isEmpty())
                    <p class="text-sm text-[var(--shg-muted)]">لا توجد طلبات سحب بعد.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach ($withdrawals as $wd)
                            <div class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-3.5 text-sm space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold">{{ $wd->formattedAmount() }} · {{ $wd->method->label() }}</span>
                                    <x-status-badge :tone="$wd->status->tone()" :label="$wd->status->label()" />
                                </div>
                                <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $wd->reference }} · {{ $wd->created_at->format('Y-m-d') }}</p>
                                @if ($wd->rejection_reason)
                                    <p class="text-xs text-rose-300">السبب: {{ $wd->rejection_reason }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">الإيداعات والمدفوعات</h2>
                @if ($deposits->isEmpty())
                    <p class="text-sm text-[var(--shg-muted)]">لا توجد عمليات دفع بعد.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach ($deposits as $dep)
                            <div class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-3.5 text-sm space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold">{{ $dep->formattedUsdAmount() }} · {{ $dep->purpose->label() }}</span>
                                    <x-status-badge :tone="$dep->status->tone()" :label="$dep->status->label()" />
                                </div>
                                <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $dep->reference }} · {{ $dep->gateway->value }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="shg-card p-6 space-y-4">
            <h2 class="text-lg font-bold">سجل المعاملات الكامل (Append-Only Ledger)</h2>
            @if ($ledger->isEmpty())
                <p class="text-sm text-[var(--shg-muted)]">لا توجد حركات مسجّلة بعد.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="text-xs text-[var(--shg-muted)] border-b border-[var(--shg-border)]">
                            <tr>
                                <th class="py-2.5 px-2">المرجع</th>
                                <th class="py-2.5 px-2">النوع</th>
                                <th class="py-2.5 px-2">الحالة</th>
                                <th class="py-2.5 px-2">الوصف</th>
                                <th class="py-2.5 px-2">المبلغ</th>
                                <th class="py-2.5 px-2">التاريخ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--shg-border)]">
                            @foreach ($ledger as $entry)
                                <tr>
                                    <td class="py-3 px-2 text-xs text-[var(--shg-muted)]" dir="ltr">{{ $entry->reference }}</td>
                                    <td class="py-3 px-2 whitespace-nowrap">{{ $entry->type->label() }}</td>
                                    <td class="py-3 px-2 whitespace-nowrap text-xs">{{ $entry->status->label() }}</td>
                                    <td class="py-3 px-2 text-[var(--shg-muted)] wrap-anywhere">{{ $entry->description }}</td>
                                    <td class="py-3 px-2 font-bold whitespace-nowrap {{ $entry->direction->value === 'credit' ? 'text-emerald-300' : 'text-rose-300' }}">
                                        {{ $entry->direction->value === 'credit' ? '+' : '-' }}{{ $entry->formattedAmount() }}
                                    </td>
                                    <td class="py-3 px-2 text-xs text-[var(--shg-muted)] whitespace-nowrap">{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $ledger->links() }}</div>
            @endif
        </div>
    </section>
@endsection
