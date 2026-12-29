@extends('layouts.app')

@section('title', 'اختبار: '.$attempt->specialty->name_ar.' — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8 space-y-6 select-none"
             style="user-select: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none;"
             @copy.prevent
             @cut.prevent
             @contextmenu.prevent
             @dragstart.prevent
             x-data="{
                 step: 0,
                 total: {{ $questions->count() }},
                 remaining: {{ $remainingSeconds }},
                 answers: {},
                 timerId: null,
                 submitting: false,
                 init() {
                     if (this.remaining <= 0) {
                         this.autoSubmit();
                         return;
                     }
                     this.timerId = setInterval(() => {
                         if (this.remaining > 0) {
                             this.remaining--;
                         }
                         if (this.remaining <= 0) {
                             clearInterval(this.timerId);
                             this.autoSubmit();
                         }
                     }, 1000);
                 },
                 formatTime() {
                     const m = Math.floor(this.remaining / 60);
                     const s = this.remaining % 60;
                     return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                 },
                 currentQuestionId() {
                     const ids = @js($questions->pluck('id')->values()->all());
                     return ids[this.step];
                 },
                 canAdvance() {
                     return this.answers[this.currentQuestionId()] !== undefined;
                 },
                 next() {
                     if (this.step < this.total - 1 && this.canAdvance()) {
                         this.step++;
                     }
                 },
                 prev() {
                     if (this.step > 0) {
                         this.step--;
                     }
                 },
                 autoSubmit() {
                     if (this.submitting) return;
                     this.submitting = true;
                     this.$refs.examForm.submit();
                 }
             }">
        <div class="shg-card p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-0.5">
                <h1 class="text-xl sm:text-2xl font-extrabold">{{ $attempt->specialty->name_ar }}</h1>
                <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $attempt->specialty->name_en }} · Pass: {{ $passPercent }}%</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 text-sm font-extrabold"
                     :class="remaining <= 30 ? 'border-rose-500/50 bg-rose-500/15 text-rose-300' : 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300'"
                     dir="ltr">
                    <x-icon name="clock" class="h-4 w-4" />
                    <span x-text="formatTime()"></span>
                </div>
                <span class="rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] px-3 py-2 text-xs font-bold text-[var(--shg-muted)]">
                    سؤال <span class="text-[var(--shg-text)]" x-text="step + 1"></span> / {{ $questions->count() }}
                </span>
            </div>
        </div>

        <div class="h-2 w-full rounded-full bg-[var(--shg-surface-elevated)] overflow-hidden">
            <div class="h-full rounded-full transition-all duration-300"
                 style="background-color: var(--shg-primary);"
                 :style="`width: ${Math.round(((step + 1) / total) * 100)}%`"></div>
        </div>

        <form x-ref="examForm" method="POST" action="{{ route('assessments.attempts.submit', $attempt) }}" @submit="submitting = true; if (timerId) clearInterval(timerId);">
            @csrf

            @foreach ($questions as $index => $question)
                <div x-show="step === {{ $index }}" x-cloak class="shg-card p-6 sm:p-8 space-y-5" dir="ltr">
                    <div class="flex items-center justify-between text-xs text-[var(--shg-muted)]">
                        <span>Question {{ $index + 1 }} of {{ $questions->count() }}</span>
                        <span>Copying disabled</span>
                    </div>

                    <p class="font-bold text-lg leading-relaxed text-[var(--shg-text)]">
                        {{ $question->question }}
                    </p>

                    <div class="space-y-3">
                        @foreach ((array) $question->options as $optIndex => $option)
                            <label class="flex items-start gap-3 rounded-xl border px-4 py-3.5 text-sm cursor-pointer transition"
                                   :class="answers[{{ $question->id }}] === {{ $optIndex }} ? 'border-emerald-500 bg-emerald-500/12 text-[var(--shg-text)]' : 'border-[var(--shg-border)] bg-[var(--shg-bg)] hover:border-emerald-500/50'">
                                <input type="radio"
                                       name="answers[{{ $question->id }}]"
                                       value="{{ $optIndex }}"
                                       @change="answers[{{ $question->id }}] = {{ $optIndex }}"
                                       class="mt-1 accent-emerald-500 shrink-0">
                                <span class="leading-relaxed">{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="mt-6 flex items-center justify-between gap-3">
                <button type="button" @click="prev()" :disabled="step === 0" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm disabled:opacity-40 cursor-pointer">
                    السؤال السابق
                </button>

                <button type="button" x-show="step < total - 1" @click="next()" :disabled="!canAdvance()" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm disabled:opacity-40 cursor-pointer">
                    السؤال التالي ←
                </button>

                <button type="submit" x-show="step === total - 1" x-cloak :disabled="!canAdvance() || submitting" class="shg-btn-primary rounded-xl px-7 py-2.5 text-sm disabled:opacity-40 cursor-pointer">
                    <span x-text="submitting ? 'جارٍ التصحيح...' : 'إنهاء الاختبار وعرض النتيجة'"></span>
                </button>
            </div>
        </form>

        <p class="text-center text-xs text-[var(--shg-muted)]">
            تنبيه: تحديد النصوص والنسخ معطّل داخل الاختبار، ويُسلَّم الامتحان تلقائيًا عند انتهاء الوقت المحدد.
        </p>
    </section>
@endsection
