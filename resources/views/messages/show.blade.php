@extends('layouts.app')

@section('title', 'محادثة الصفقة: '.$deal->project->title)

@section('content')
    @php
        $isClient = $user->id === $deal->client_id;
        $isFreelancer = $user->id === $deal->freelancer_id;
        $other = $isClient ? $conversation->freelancer : $conversation->client;
    @endphp
    <section class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-center justify-between gap-2">
            <a href="{{ route('messages.index') }}" class="text-sm text-[var(--shg-muted)] hover:text-[var(--shg-text)]">← كل المحادثات</a>
            <div class="flex items-center gap-2">
                <x-status-badge :tone="$deal->status->tone()" :label="$deal->status->label()" />
                @if ($deal->pending_action)
                    <x-status-badge tone="amber" :label="$deal->pending_action->label()" />
                @endif
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="lg:col-span-2 shg-card flex flex-col h-[74vh] min-h-[520px] overflow-hidden"
                 x-data="shagalniChat({
                     conversationId: {{ $conversation->id }},
                     currentUserId: {{ $user->id }},
                     currentUserName: @js($user->name),
                     storeUrl: @js(route('messages.store', $conversation)),
                     historyUrl: @js(route('messages.history', $conversation)),
                     readUrl: @js(route('messages.read', $conversation)),
                     initialMessages: @js($initialMessages),
                     hasMore: @js($hasMore),
                 })">
                <div class="border-b border-[var(--shg-border)] px-5 py-3.5 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h1 class="font-bold text-base truncate">{{ $deal->project->title }}</h1>
                        <p class="text-xs text-[var(--shg-muted)]">مع: {{ $other?->name }} <span x-show="typingUser" x-cloak class="text-emerald-300 mr-2" x-text="typingUser + ' يكتب الآن...'"></span></p>
                    </div>
                    <span class="text-xs text-[var(--shg-muted)] shrink-0">صفقة #{{ $deal->id }}</span>
                </div>

                <div x-ref="scrollBox" class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                    <div x-show="hasMore" class="text-center pb-2">
                        <button type="button" @click="loadOlder()" :disabled="loadingOlder" class="shg-btn-ghost rounded-full px-4 py-1 text-xs cursor-pointer">
                            <span x-text="loadingOlder ? 'جارٍ التحميل...' : 'تحميل رسائل أقدم'"></span>
                        </button>
                    </div>

                    <template x-for="msg in messages" :key="msg.id">
                        <div>
                            <template x-if="msg.type === 'system'">
                                <div class="my-2 text-center">
                                    <span class="inline-block rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] px-3.5 py-1.5 text-xs text-[var(--shg-muted)] wrap-anywhere" x-text="msg.body"></span>
                                </div>
                            </template>

                            <template x-if="msg.type !== 'system'">
                                <div class="flex" :class="msg.sender_id === currentUserId ? 'justify-start' : 'justify-end'">
                                    <div class="max-w-[82%] rounded-2xl px-4 py-2.5 text-sm space-y-1.5 wrap-anywhere"
                                         :class="msg.sender_id === currentUserId ? 'bg-emerald-500/18 border border-emerald-500/30 text-[var(--shg-text)]' : 'bg-[var(--shg-surface-elevated)] border border-[var(--shg-border)] text-[var(--shg-text)]'">
                                        <p x-show="msg.body" class="whitespace-pre-line leading-relaxed" x-text="msg.body"></p>
                                        <template x-if="msg.attachment">
                                            <a :href="msg.attachment.url" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-[var(--shg-bg)] px-3 py-1.5 text-xs text-emerald-300 hover:underline">
                                                <span x-text="msg.attachment.name"></span>
                                            </a>
                                        </template>
                                        <div class="flex items-center justify-end gap-2 text-[10px] text-[var(--shg-muted)]">
                                            <span x-text="formatTime(msg.created_at)"></span>
                                            <template x-if="msg.sender_id === currentUserId">
                                                <span x-text="msg.read_at ? '✓✓ مقروءة' : (msg.delivered_at ? '✓✓' : '✓')"></span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                @if ($conversation->involvesUser($user))
                    <div class="border-t border-[var(--shg-border)] p-4 space-y-2">
                        <p x-show="errorText" x-cloak class="rounded-lg bg-rose-500/15 border border-rose-500/30 px-3 py-1.5 text-xs text-rose-200" x-text="errorText"></p>
                        <form @submit.prevent="send()" class="flex items-end gap-2">
                            <label class="shg-btn-ghost inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl cursor-pointer" title="إرفاق ملف">
                                <input type="file" class="sr-only" @change="uploadAttachment($event)" :disabled="uploadingAttachment">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                            </label>
                            <textarea x-model="draft" @input="notifyTyping()" @keydown.enter.exact.prevent="send()" rows="1" maxlength="4000" placeholder="اكتب رسالتك هنا... (ممنوع مشاركة بيانات التواصل الخارجية)" class="shg-input resize-none min-h-[44px] max-h-32"></textarea>
                            <button type="submit" :disabled="sending || uploadingAttachment" class="shg-btn-primary h-11 rounded-xl px-5 text-sm shrink-0 cursor-pointer">
                                <span x-text="sending ? '...' : 'إرسال'"></span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <aside class="space-y-4">
                <div class="shg-card p-5 space-y-4">
                    <h2 class="text-sm font-bold text-[var(--shg-muted)]">لوحة الصفقة</h2>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between gap-2">
                            <dt class="text-[var(--shg-muted)]">قيمة الصفقة</dt>
                            <dd class="font-bold text-emerald-300">{{ $deal->formattedGrossAmount() }}</dd>
                        </div>
                        @if ($isFreelancer)
                            <div class="flex justify-between gap-2">
                                <dt class="text-[var(--shg-muted)]">صافي أرباحك</dt>
                                <dd class="font-bold">{{ $deal->formattedNetAmount() }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between gap-2">
                            <dt class="text-[var(--shg-muted)]">الحالة</dt>
                            <dd>{{ $deal->status->label() }}</dd>
                        </div>
                        @if ($deal->earnings_available_at)
                            <div class="flex justify-between gap-2">
                                <dt class="text-[var(--shg-muted)]">تاريخ تحرير الأرباح</dt>
                                <dd>{{ $deal->earnings_available_at->format('Y-m-d') }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($deal->pending_action && $deal->pending_note)
                        <div class="rounded-xl bg-[var(--shg-bg)] border border-amber-500/30 p-3 text-xs text-amber-200 wrap-anywhere">
                            <strong>ملاحظة الطلب المعلّق:</strong> {{ $deal->pending_note }}
                        </div>
                    @endif

                    @if ($deal->status->value === 'active' && $conversation->involvesUser($user))
                        <div class="space-y-2 border-t border-[var(--shg-border)] pt-4">
                            @if ($deal->pending_action === null)
                                @if ($isFreelancer)
                                    <x-confirm-modal triggerLabel="تسليم العمل" triggerClass="w-full shg-btn-primary rounded-xl py-2.5 text-sm" title="طلب تسليم العمل" message="أضف ملاحظة مختصرة للتسليم ليتمكن العميل من مراجعتها وتأكيد الاستلام.">
                                        <form method="POST" action="{{ route('deals.deliver', $deal) }}" id="deliver-form" class="space-y-3">
                                            @csrf
                                            <textarea name="note" rows="3" placeholder="روابط أو ملاحظات التسليم..." class="shg-input text-sm"></textarea>
                                        </form>
                                        <x-slot:action>
                                            <button type="submit" form="deliver-form" class="shg-btn-primary rounded-xl px-4 py-2 text-sm cursor-pointer">إرسال التسليم</button>
                                        </x-slot:action>
                                    </x-confirm-modal>
                                @endif

                                <x-confirm-modal triggerLabel="طلب إلغاء الصفقة" triggerClass="w-full shg-btn-ghost rounded-xl py-2 text-sm text-rose-300" title="طلب إلغاء الصفقة" message="لن تُلغى الصفقة إلا بموافقة الطرف الآخر. عند الموافقة يعود المبلغ لرصيد العميل داخل المنصة.">
                                    <form method="POST" action="{{ route('deals.cancel', $deal) }}" id="cancel-req-form">
                                        @csrf
                                        <textarea name="note" rows="2" placeholder="سبب طلب الإلغاء..." class="shg-input text-sm"></textarea>
                                    </form>
                                    <x-slot:action>
                                        <button type="submit" form="cancel-req-form" class="rounded-xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white cursor-pointer">إرسال طلب الإلغاء</button>
                                    </x-slot:action>
                                </x-confirm-modal>
                            @elseif ($deal->pending_action->value === 'delivery')
                                @if ($isClient)
                                    <x-confirm-modal triggerLabel="تأكيد استلام العمل" triggerClass="w-full shg-btn-primary rounded-xl py-2.5 text-sm" title="تأكيد استلام العمل" message="بتأكيدك الاستلام تكتمل الصفقة وتُضاف الأرباح فورًا للرصيد المعلّق للمستقل.">
                                        <x-slot:action>
                                            <form method="POST" action="{{ route('deals.confirm', $deal) }}">
                                                @csrf
                                                <button type="submit" class="shg-btn-primary rounded-xl px-4 py-2 text-sm cursor-pointer">نعم، أُؤكد الاستلام</button>
                                            </form>
                                        </x-slot:action>
                                    </x-confirm-modal>

                                    <x-confirm-modal triggerLabel="طلب تعديلات" triggerClass="w-full shg-btn-ghost rounded-xl py-2 text-sm" title="طلب تعديلات على العمل" message="وضح التعديلات المطلوبة وستبقى الصفقة نشطة.">
                                        <form method="POST" action="{{ route('deals.revisions', $deal) }}" id="rev-form">
                                            @csrf
                                            <textarea name="note" rows="3" placeholder="تفاصيل التعديلات المطلوبة..." class="shg-input text-sm"></textarea>
                                        </form>
                                        <x-slot:action>
                                            <button type="submit" form="rev-form" class="shg-btn-primary rounded-xl px-4 py-2 text-sm cursor-pointer">إرسال طلب التعديل</button>
                                        </x-slot:action>
                                    </x-confirm-modal>
                                @elseif ($deal->pending_by === $user->id)
                                    <form method="POST" action="{{ route('deals.pending.withdraw', $deal) }}">
                                        @csrf
                                        <button type="submit" class="w-full shg-btn-ghost rounded-xl py-2 text-sm cursor-pointer">سحب طلب التسليم</button>
                                    </form>
                                @endif
                            @elseif ($deal->pending_action->value === 'cancel')
                                @if ($deal->pending_by === $user->id)
                                    <form method="POST" action="{{ route('deals.pending.withdraw', $deal) }}">
                                        @csrf
                                        <button type="submit" class="w-full shg-btn-ghost rounded-xl py-2 text-sm cursor-pointer">سحب طلب الإلغاء</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('deals.cancel.approve', $deal) }}">
                                        @csrf
                                        <button type="submit" class="w-full rounded-xl bg-rose-500 py-2 text-sm font-semibold text-white cursor-pointer">موافقة على الإلغاء</button>
                                    </form>
                                    <form method="POST" action="{{ route('deals.cancel.reject', $deal) }}">
                                        @csrf
                                        <button type="submit" class="w-full shg-btn-ghost rounded-xl py-2 text-sm cursor-pointer">رفض الإلغاء ومتابعة العمل</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    @endif
                </div>

                @if ($deal->status->value === 'completed' && ! $hasReviewed && $conversation->involvesUser($user))
                    <div class="shg-card p-5 space-y-3">
                        <h2 class="text-sm font-bold">تقييم {{ $other?->name }}</h2>
                        <form method="POST" action="{{ route('deals.review', $deal) }}" class="space-y-3">
                            @csrf
                            <select name="rating" required class="shg-input text-sm">
                                <option value="5">★★★★★ — ممتاز (5/5)</option>
                                <option value="4">★★★★ — جيد جدًا (4/5)</option>
                                <option value="3">★★★ — جيد (3/5)</option>
                                <option value="2">★★ — مقبول (2/5)</option>
                                <option value="1">★ — ضعيف (1/5)</option>
                            </select>
                            <textarea name="comment" rows="3" placeholder="اكتب رأيك في التعامل (اختياري)..." class="shg-input text-sm"></textarea>
                            <button type="submit" class="w-full shg-btn-primary rounded-xl py-2 text-sm cursor-pointer">إرسال التقييم</button>
                        </form>
                    </div>
                @endif

                @if ($conversation->involvesUser($user))
                    <div class="shg-card p-5" x-data="{ reportOpen: false }">
                        <button type="button" @click="reportOpen = !reportOpen" class="w-full text-xs text-rose-300 hover:underline cursor-pointer">الإبلاغ عن المحادثة أو مخالفة</button>
                        <form x-show="reportOpen" x-cloak method="POST" action="{{ route('messages.report', $conversation) }}" class="mt-3 space-y-3">
                            @csrf
                            <select name="reason" required class="shg-input text-xs">
                                @foreach ($reportReasons as $reason)
                                    <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                                @endforeach
                            </select>
                            <textarea name="details" rows="3" required minlength="10" placeholder="اشرح تفاصيل البلاغ..." class="shg-input text-xs"></textarea>
                            <button type="submit" class="w-full rounded-xl bg-rose-500/20 border border-rose-500/40 py-2 text-xs text-rose-200 cursor-pointer">إرسال البلاغ للإدارة</button>
                        </form>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
