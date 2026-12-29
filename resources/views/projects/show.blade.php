@extends('layouts.app')

@section('title', $project->title.' — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('projects.index') }}" class="text-sm text-[var(--shg-muted)] hover:text-[var(--shg-text)]">← العودة إلى المشاريع</a>
            <x-status-badge :tone="$project->status->tone()" :label="$project->status->label()" />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                <article class="shg-card p-6 sm:p-8 space-y-5">
                    <h1 class="text-2xl sm:text-3xl font-bold leading-snug wrap-anywhere">{{ $project->title }}</h1>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($project->skills as $skill)
                            <a href="{{ route('projects.index', ['skill' => $skill->slug]) }}" class="rounded-lg border border-[var(--shg-border)] bg-[var(--shg-bg)] px-3 py-1 text-xs text-[var(--shg-muted)] hover:text-[var(--shg-text)]">{{ $skill->name }}</a>
                        @endforeach
                    </div>

                    <div class="border-t border-[var(--shg-border)] pt-5 text-[15px] leading-8 text-[#dce8e1] whitespace-pre-line wrap-anywhere">{{ $project->description }}</div>
                </article>

                @if ($isOwner)
                    <div class="shg-card p-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-bold">إدارة مشروعك والعروض ({{ $proposals->count() }})</h2>
                            <p class="text-sm text-[var(--shg-muted)]">راجع العروض المقدّمة واتخذ قرارك بالرفض أو القبول مع الدفع المضمون.</p>
                        </div>
                        <a href="{{ route('client.projects.show', $project) }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm shrink-0">لوحة إدارة العروض</a>
                    </div>
                @elseif (auth()->check() && auth()->user()->isFreelancer() && $project->canAcceptProposals())
                    @if ($myProposal)
                        <div class="shg-card p-6 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="text-lg font-bold">عرضك المقدّم</h2>
                                <x-status-badge :tone="$myProposal->status->tone()" :label="$myProposal->status->label()" />
                            </div>
                            <div class="grid gap-3 sm:grid-cols-3 text-sm">
                                <div class="rounded-xl bg-[var(--shg-bg)] p-3 border border-[var(--shg-border)]">
                                    <span class="text-xs text-[var(--shg-muted)] block">قيمة العرض</span>
                                    <span class="font-bold">{{ $myProposal->formattedAmount() }}</span>
                                </div>
                                <div class="rounded-xl bg-[var(--shg-bg)] p-3 border border-[var(--shg-border)]">
                                    <span class="text-xs text-[var(--shg-muted)] block">عمولة المنصة ({{ $myProposal->commissionPercent() }})</span>
                                    <span class="font-bold text-amber-300">{{ $myProposal->formattedCommission() }}</span>
                                </div>
                                <div class="rounded-xl bg-[var(--shg-bg)] p-3 border border-[var(--shg-border)]">
                                    <span class="text-xs text-[var(--shg-muted)] block">صافي ما ستستلمه</span>
                                    <span class="font-bold text-emerald-300">{{ $myProposal->formattedNetAmount() }}</span>
                                </div>
                            </div>
                            <p class="text-sm text-[var(--shg-muted)] whitespace-pre-line wrap-anywhere">{{ $myProposal->cover_letter }}</p>

                            @if ($myProposal->canBeEdited())
                                <div x-data="{ editing: false }" class="pt-2 border-t border-[var(--shg-border)]">
                                    <button type="button" @click="editing = !editing" class="shg-btn-ghost rounded-xl px-4 py-2 text-sm cursor-pointer">
                                        تعديل العرض (متاح حتى {{ $myProposal->editable_until->format('H:i') }})
                                    </button>
                                    <form x-show="editing" x-cloak method="POST" action="{{ route('freelancer.proposals.update', $myProposal) }}" class="mt-4 space-y-4">
                                        @csrf
                                        @method('PATCH')
                                        <div class="grid gap-4 sm:grid-cols-2">
                                            <div>
                                                <label class="block text-sm mb-1">القيمة بالدولار</label>
                                                <input type="number" name="amount" step="0.01" min="5" value="{{ number_format($myProposal->amount_cents / 100, 2, '.', '') }}" required class="shg-input">
                                            </div>
                                            <div>
                                                <label class="block text-sm mb-1">المدة بالأيام</label>
                                                <input type="number" name="duration_days" min="1" max="365" value="{{ $myProposal->duration_days }}" required class="shg-input">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm mb-1">التفاصيل</label>
                                            <textarea name="cover_letter" rows="4" required class="shg-input">{{ $myProposal->cover_letter }}</textarea>
                                        </div>
                                        <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm cursor-pointer">حفظ التعديل</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @elseif (! auth()->user()->hasPassedSkillAssessment())
                        <div class="shg-card p-6 border-amber-500/40 bg-amber-500/[0.05] flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="space-y-1">
                                <h2 class="text-lg font-bold text-amber-200 inline-flex items-center gap-2"><x-icon name="award" class="h-5 w-5" />اختبر خبرتك أولًا لتقديم العروض</h2>
                                <p class="text-sm text-[var(--shg-muted)]">اختر تخصصك وأجب عن أسئلة إنجليزية سريعة. عند تحقيق <strong class="text-emerald-300">70% فأكثر</strong> يمكنك تقديم العروض فورًا.</p>
                            </div>
                            <a href="{{ route('assessments.index') }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm shrink-0 text-center">ابدأ اختبار التخصص</a>
                        </div>
                    @else
                        <div class="shg-card p-6 space-y-5" x-data="{ amount: '{{ old('amount', (int) ($project->budget_min_cents / 100)) }}', rateBps: {{ $commissionRateBps }} }">
                            <div>
                                <h2 class="text-lg font-bold">قدّم عرضك مجانًا</h2>
                                <p class="text-xs text-[var(--shg-muted)] mt-1">يُمنع مشاركة رقم الهاتف أو البريد أو حسابات التواصل الاجتماعي أو طلب الدفع خارج المنصة.</p>
                            </div>

                            <form method="POST" action="{{ route('freelancer.proposals.store', $project) }}" class="space-y-4">
                                @csrf
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="amount" class="block text-sm mb-1">قيمة العرض (بالدولار $)</label>
                                        <input id="amount" type="number" name="amount" x-model="amount" step="0.01" min="5" required class="shg-input" dir="ltr">
                                    </div>
                                    <div>
                                        <label for="duration_days" class="block text-sm mb-1">مدة التنفيذ (بالأيام)</label>
                                        <input id="duration_days" type="number" name="duration_days" value="{{ old('duration_days', $project->duration_days) }}" min="1" max="365" required class="shg-input" dir="ltr">
                                    </div>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] p-4 text-sm">
                                    <div>
                                        <span class="text-xs text-[var(--shg-muted)] block">نسبة خدمة المنصة (<span x-text="(rateBps / 100).toFixed(rateBps % 100 === 0 ? 0 : 2)"></span>%)</span>
                                        <span class="font-bold text-amber-300" x-text="'$' + ((Math.round((Number(amount || 0) * 100) * rateBps / 10000)) / 100).toFixed(2)"></span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-[var(--shg-muted)] block">صافي ما ستستلمه</span>
                                        <span class="font-bold text-emerald-300" x-text="'$' + ((Math.max(0, Math.round(Number(amount || 0) * 100) - Math.round((Number(amount || 0) * 100) * rateBps / 10000))) / 100).toFixed(2)"></span>
                                    </div>
                                </div>

                                <div>
                                    <label for="cover_letter" class="block text-sm mb-1">تفاصيل عرضك وخطة التنفيذ</label>
                                    <textarea id="cover_letter" name="cover_letter" rows="5" required minlength="30" placeholder="اشرح خبرتك المناسبة لهذا المشروع وخطتك الزمنية للتسليم..." class="shg-input">{{ old('cover_letter') }}</textarea>
                                </div>

                                <button type="submit" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm cursor-pointer">إرسال العرض</button>
                            </form>
                        </div>
                    @endif
                @elseif (! auth()->check() && $project->canAcceptProposals())
                    <div class="shg-card p-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-base font-bold">هل أنت مستقل وتريد تنفيذ هذا المشروع؟</h2>
                            <p class="text-sm text-[var(--shg-muted)]">سجّل دخولك أو أنشئ حساب مستقل مجانًا لتقديم عرضك.</p>
                        </div>
                        <a href="{{ route('register', ['role' => 'freelancer']) }}" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm shrink-0">سجّل كمستقل</a>
                    </div>
                @endif
            </div>

            <aside class="space-y-4">
                <div class="shg-card p-6 space-y-4">
                    <h2 class="text-sm font-bold text-[var(--shg-muted)]">بطاقة المشروع</h2>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-2 border-b border-[var(--shg-border)] pb-2.5">
                            <dt class="text-[var(--shg-muted)]">الميزانية</dt>
                            <dd class="font-bold text-emerald-300">{{ $project->formattedBudgetRange() }}</dd>
                        </div>
                        <div class="flex justify-between gap-2 border-b border-[var(--shg-border)] pb-2.5">
                            <dt class="text-[var(--shg-muted)]">المدة المقترحة</dt>
                            <dd class="font-semibold">{{ $project->duration_days }} يوم</dd>
                        </div>
                        @if ($project->deadline_at)
                            <div class="flex justify-between gap-2 border-b border-[var(--shg-border)] pb-2.5">
                                <dt class="text-[var(--shg-muted)]">الموعد المستهدف</dt>
                                <dd class="font-semibold">{{ $project->deadline_at->format('Y-m-d') }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between gap-2 border-b border-[var(--shg-border)] pb-2.5">
                            <dt class="text-[var(--shg-muted)]">مستوى الخبرة</dt>
                            <dd class="font-semibold">{{ $project->experience_level->label() }}</dd>
                        </div>
                        <div class="flex justify-between gap-2 border-b border-[var(--shg-border)] pb-2.5">
                            <dt class="text-[var(--shg-muted)]">عدد العروض</dt>
                            <dd class="font-semibold">{{ $project->proposals_count }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-[var(--shg-muted)]">تاريخ النشر</dt>
                            <dd>{{ $project->published_at?->diffForHumans() ?? $project->created_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="shg-card p-6 space-y-3">
                    <h2 class="text-sm font-bold text-[var(--shg-muted)]">صاحب المشروع</h2>
                    <a href="{{ route('clients.show', $project->client) }}" class="flex items-center gap-3 hover:opacity-90">
                        <x-avatar :user="$project->client" size="md" />
                        <div>
                            <p class="font-bold">{{ $project->client->name }} @if ($project->client->is_verified)<span class="text-emerald-400 text-xs">✓ موثّق</span>@endif</p>
                            <p class="text-xs text-[var(--shg-muted)]">صفقات مكتملة: {{ $project->client->completed_deals_count }} · تقييم: {{ $project->client->formattedClientRating() }}</p>
                        </div>
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
