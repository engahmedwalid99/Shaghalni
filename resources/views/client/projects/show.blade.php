@extends('layouts.app')

@section('title', $project->title.' — إدارة العروض')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-bold wrap-anywhere">{{ $project->title }}</h1>
                    <x-status-badge :tone="$project->status->tone()" :label="$project->status->label()" />
                </div>
                <p class="text-sm text-[var(--shg-muted)]">{{ $project->formattedBudgetRange() }} · {{ $project->duration_days }} يوم · {{ $project->proposals->count() }} عرض</p>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                @if ($project->deal?->conversation)
                    <a href="{{ route('messages.show', $project->deal->conversation) }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm">فتح محادثة الصفقة</a>
                @endif
                @if ($project->canBeEditedByClient())
                    <a href="{{ route('client.projects.edit', $project) }}" class="shg-btn-ghost rounded-xl px-4 py-2 text-sm">تعديل</a>
                @endif
                @if ($project->accepted_proposal_id === null && $project->status->value === 'open')
                    <x-confirm-modal
                        triggerLabel="إلغاء المشروع"
                        triggerClass="rounded-xl border border-rose-500/40 px-4 py-2 text-sm text-rose-300 hover:bg-rose-500/10"
                        title="إلغاء المشروع"
                        message="هل تريد إلغاء هذا المشروع وإيقاف استقبال العروض؟ يمكنك إعادة فتحه لاحقًا."
                    >
                        <x-slot:action>
                            <form method="POST" action="{{ route('client.projects.status', $project) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="rounded-xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white cursor-pointer">تأكيد الإلغاء</button>
                            </form>
                        </x-slot:action>
                    </x-confirm-modal>
                @elseif ($project->accepted_proposal_id === null && $project->status->value === 'cancelled')
                    <form method="POST" action="{{ route('client.projects.status', $project) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="open">
                        <button type="submit" class="shg-btn-primary rounded-xl px-4 py-2 text-sm cursor-pointer">إعادة فتح المشروع</button>
                    </form>
                @endif
            </div>
        </div>

        @if ($project->status->value === 'rejected' && $project->rejection_reason)
            <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                <strong>سبب رفض النشر:</strong> {{ $project->rejection_reason }}
            </div>
        @endif

        <div class="space-y-4">
            <h2 class="text-xl font-bold">العروض المقدّمة ({{ $project->proposals->count() }})</h2>
            @if ($project->proposals->isEmpty())
                <x-empty-state title="لا توجد عروض بعد" description="بمجرد نشر المشروع سيظهر للمستقلين وتبدأ العروض بالوصول هنا." />
            @else
                @foreach ($project->proposals as $proposal)
                    @php
                        $egpPiasters = \App\ValueObjects\Money::fromCents($proposal->amount_cents)->toEgpPiasters($egpRatePiasters);
                        $egpFormatted = \App\ValueObjects\Money::formatEgpPiasters($egpPiasters);
                    @endphp
                    <div class="shg-card p-6 space-y-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <a href="{{ route('freelancers.show', $proposal->freelancer) }}" class="flex items-center gap-3">
                                <x-avatar :user="$proposal->freelancer" size="md" />
                                <div>
                                    <p class="font-bold">{{ $proposal->freelancer->name }} @if ($proposal->freelancer->is_verified)<span class="text-emerald-400 text-xs">✓ موثّق</span>@endif @if ($proposal->freelancer->is_top_rated)<span class="text-amber-300 text-xs">★ ممتاز</span>@endif</p>
                                    <p class="text-xs text-[var(--shg-muted)]">{{ $proposal->freelancer->title ?? 'مستقل' }} · ★ {{ $proposal->freelancer->formattedRating() }} ({{ $proposal->freelancer->completed_deals_count }} صفقة)</p>
                                </div>
                            </a>
                            <div class="flex flex-wrap items-center gap-3">
                                <div class="text-left sm:text-left">
                                    <p class="text-xl font-bold text-emerald-300">{{ $proposal->formattedAmount() }}</p>
                                    <p class="text-xs text-[var(--shg-muted)]">المدة: {{ $proposal->duration_days }} يوم</p>
                                </div>
                                <x-status-badge :tone="$proposal->status->tone()" :label="$proposal->status->label()" />
                            </div>
                        </div>

                        <p class="text-sm leading-7 text-[#dce8e1] whitespace-pre-line wrap-anywhere">{{ $proposal->cover_letter }}</p>

                        @if ($project->canAcceptProposals() && $proposal->status->value !== 'accepted')
                            <div class="flex flex-wrap items-center gap-2 border-t border-[var(--shg-border)] pt-4" x-data="{ payOpen: false, gateway: '{{ $walletAvailableCents >= $proposal->amount_cents ? 'wallet' : 'paymob' }}' }">
                                <button type="button" @click="payOpen = true" class="shg-btn-primary rounded-xl px-5 py-2 text-sm cursor-pointer">قبول العرض والدفع</button>

                                @if ($proposal->status->value === 'pending')
                                    <x-confirm-modal
                                        triggerLabel="رفض"
                                        triggerClass="shg-btn-ghost rounded-xl px-4 py-2 text-sm text-rose-300"
                                        title="رفض العرض"
                                        message="هل تريد رفض هذا العرض؟ يمكنك التراجع وقبوله لاحقًا ما دام المشروع مفتوحًا."
                                    >
                                        <x-slot:action>
                                            <form method="POST" action="{{ route('client.proposals.reject', $proposal) }}">
                                                @csrf
                                                <button type="submit" class="rounded-xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white cursor-pointer">تأكيد الرفض</button>
                                            </form>
                                        </x-slot:action>
                                    </x-confirm-modal>
                                @endif

                                <div x-show="payOpen" x-cloak @keydown.escape.window="payOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
                                    <div @click.outside="payOpen = false" class="shg-card w-full max-w-lg p-6 space-y-5">
                                        <h3 class="text-xl font-bold">تأكيد قبول العرض والدفع في الضمان</h3>
                                        <p class="text-sm text-[var(--shg-muted)] leading-relaxed">
                                            سيُحتجز مبلغ <strong class="text-[var(--shg-text)]">{{ $proposal->formattedAmount() }}</strong> لدى منصة {{ config('shagalni.name') }} ولن يُحرَّر للمستقل إلا بعد تأكيدك استلام العمل. لا نجمع بيانات بطاقتك أبدًا.
                                        </p>

                                        <form method="POST" action="{{ route('client.proposals.pay', $proposal) }}" class="space-y-4">
                                            @csrf
                                            <input type="hidden" name="idempotency_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">

                                            <div class="space-y-2.5 text-sm">
                                                <label class="flex items-start gap-3 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-3.5 cursor-pointer" :class="gateway === 'paymob' ? 'border-emerald-500' : ''">
                                                    <input type="radio" name="gateway" value="paymob" x-model="gateway" class="mt-1 accent-emerald-500">
                                                    <div>
                                                        <span class="font-bold block">Paymob — بطاقات Visa / Mastercard / Meeza</span>
                                                        <span class="text-xs text-[var(--shg-muted)]">يُحصَّل محليًا بما يعادل <strong class="text-emerald-300">{{ $egpFormatted }}</strong> (سعر الصرف: {{ number_format($egpRatePiasters / 100, 2) }} ج.م / $)</span>
                                                    </div>
                                                </label>

                                                <label class="flex items-start gap-3 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-3.5 cursor-pointer" :class="gateway === 'paypal' ? 'border-emerald-500' : ''">
                                                    <input type="radio" name="gateway" value="paypal" x-model="gateway" class="mt-1 accent-emerald-500">
                                                    <div>
                                                        <span class="font-bold block">PayPal — دفع دولي</span>
                                                        <span class="text-xs text-[var(--shg-muted)]">يُحصَّل بالدولار الأمريكي مباشرةً: <strong>{{ $proposal->formattedAmount() }}</strong></span>
                                                    </div>
                                                </label>

                                                <label class="flex items-start gap-3 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-3.5 {{ $walletAvailableCents < $proposal->amount_cents ? 'opacity-50' : 'cursor-pointer' }}" :class="gateway === 'wallet' ? 'border-emerald-500' : ''">
                                                    <input type="radio" name="gateway" value="wallet" x-model="gateway" @disabled($walletAvailableCents < $proposal->amount_cents) class="mt-1 accent-emerald-500">
                                                    <div>
                                                        <span class="font-bold block">الدفع من رصيد المحفظة</span>
                                                        <span class="text-xs text-[var(--shg-muted)]">رصيدك المتاح حاليًا: {{ \App\ValueObjects\Money::formatUsdCents($walletAvailableCents) }}</span>
                                                    </div>
                                                </label>
                                            </div>

                                            <div class="flex justify-end gap-2 pt-2">
                                                <button type="button" @click="payOpen = false" class="shg-btn-ghost rounded-xl px-4 py-2 text-sm cursor-pointer">إغلاق</button>
                                                <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2 text-sm cursor-pointer">المتابعة للدفع الآمن</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    </section>
@endsection
