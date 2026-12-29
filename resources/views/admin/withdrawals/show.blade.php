@extends('layouts.app')

@section('title', 'ملف السحب المالي — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <a href="{{ route('admin.withdrawals.index') }}" class="text-sm text-[var(--shg-muted)]">← العودة لطلبات السحب</a>
        @include('admin._nav')

        <div class="shg-card p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold">{{ $withdrawal->formattedAmount() }} — {{ $user->name }}</h1>
                    <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $withdrawal->reference }} · {{ $withdrawal->method->label() }} · Account: {{ $withdrawal->account_details_encrypted }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @if ($withdrawal->requires_enhanced_review)
                        <x-status-badge tone="rose" label="تجاوز الحد اليومي — مراجعة مشددة" />
                    @endif
                    <x-status-badge :tone="$withdrawal->status->tone()" :label="$withdrawal->status->label()" />
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-4 text-sm">
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] p-4">
                    <span class="block text-xs text-[var(--shg-muted)]">الرصيد المتاح</span>
                    <strong class="text-emerald-300">{{ $user->wallet?->formattedAvailable() ?? '$0' }}</strong>
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] p-4">
                    <span class="block text-xs text-[var(--shg-muted)]">الرصيد المعلّق</span>
                    <strong class="text-amber-300">{{ $user->wallet?->formattedPending() ?? '$0' }}</strong>
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] p-4">
                    <span class="block text-xs text-[var(--shg-muted)]">المحجوز للسحب</span>
                    <strong class="text-sky-300">{{ $user->wallet?->formattedHeld() ?? '$0' }}</strong>
                </div>
                <div class="rounded-xl bg-[var(--shg-bg)] border border-[var(--shg-border)] p-4">
                    <span class="block text-xs text-[var(--shg-muted)]">إجمالي الأرباح / المسحوب</span>
                    <strong>{{ $user->wallet?->formattedTotalEarned() ?? '$0' }} / {{ $user->wallet?->formattedTotalWithdrawn() ?? '$0' }}</strong>
                </div>
            </div>

            @if (in_array($withdrawal->status->value, ['pending_review', 'approved'], true))
                <div class="grid gap-4 border-t border-[var(--shg-border)] pt-5 md:grid-cols-3">
                    @if ($withdrawal->status->value === 'pending_review')
                        <form method="POST" action="{{ route('admin.withdrawals.approve', $withdrawal) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full shg-btn-ghost rounded-xl py-2.5 text-sm cursor-pointer">الموافقة المبدئية</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.withdrawals.transfer', $withdrawal) }}" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="transfer_reference" placeholder="مرجع التحويل البنكي..." class="shg-input text-xs" dir="ltr">
                        <button type="submit" class="w-full shg-btn-primary rounded-xl py-2 text-sm cursor-pointer">تسجيل «تم التحويل»</button>
                    </form>
                    <form method="POST" action="{{ route('admin.withdrawals.reject', $withdrawal) }}" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="reason" required minlength="6" placeholder="سبب الرفض..." class="shg-input text-xs">
                        <button type="submit" class="w-full rounded-xl bg-rose-500 py-2 text-sm font-semibold text-white cursor-pointer">رفض وإرجاع المبلغ</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="shg-card p-6 space-y-3">
                <h2 class="text-base font-bold">أرباح المستخدم من المشاريع</h2>
                @forelse ($dealEarnings as $deal)
                    <div class="flex justify-between gap-2 border-b border-[var(--shg-border)] pb-2 text-sm">
                        <span class="wrap-anywhere">{{ $deal->project->title }} ({{ $deal->status->label() }})</span>
                        <strong class="text-emerald-300 shrink-0">{{ $deal->formattedNetAmount() }}</strong>
                    </div>
                @empty
                    <p class="text-xs text-[var(--shg-muted)]">لا توجد صفقات كمستقل.</p>
                @endforelse
            </div>

            <div class="shg-card p-6 space-y-3">
                <h2 class="text-base font-bold">سجل الإيداعات</h2>
                @forelse ($deposits as $dep)
                    <div class="flex justify-between gap-2 border-b border-[var(--shg-border)] pb-2 text-sm">
                        <span dir="ltr" class="text-xs">{{ $dep->reference }} ({{ $dep->gateway->value }})</span>
                        <span>{{ $dep->formattedUsdAmount() }} · {{ $dep->status->label() }}</span>
                    </div>
                @empty
                    <p class="text-xs text-[var(--shg-muted)]">لا توجد إيداعات.</p>
                @endforelse
            </div>
        </div>

        <div class="shg-card p-6 space-y-3">
            <h2 class="text-base font-bold">تاريخ طلبات السحب والحركات المالية</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-right">
                    <thead class="text-[var(--shg-muted)] border-b border-[var(--shg-border)]">
                        <tr>
                            <th class="py-2 px-2">المرجع</th>
                            <th class="py-2 px-2">النوع</th>
                            <th class="py-2 px-2">المبلغ</th>
                            <th class="py-2 px-2">الوصف</th>
                            <th class="py-2 px-2">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--shg-border)]">
                        @foreach ($ledger as $entry)
                            <tr>
                                <td class="py-2 px-2" dir="ltr">{{ $entry->reference }}</td>
                                <td class="py-2 px-2">{{ $entry->type->label() }}</td>
                                <td class="py-2 px-2 font-bold {{ $entry->direction->value === 'credit' ? 'text-emerald-300' : 'text-rose-300' }}">{{ $entry->formattedAmount() }}</td>
                                <td class="py-2 px-2 text-[var(--shg-muted)] wrap-anywhere">{{ $entry->description }}</td>
                                <td class="py-2 px-2">{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
