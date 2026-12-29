@extends('layouts.app')

@section('title', 'توثيق الهوية — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">توثيق الهوية (KYC)</h1>
                <p class="text-sm text-[var(--shg-muted)] mt-1">تُرفع الصور مباشرة وبشكل خاص ومشفّر، وتُضغط في المتصفح وتُزال بيانات EXIF قبل الإرسال.</p>
            </div>
            @if ($user->is_verified)
                <x-status-badge tone="emerald" label="حسابك موثّق ✓" />
            @endif
        </div>

        @if ($latest)
            <div class="shg-card p-6 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold">آخر طلب توثيق</h2>
                    <x-status-badge :tone="$latest->status->tone()" :label="$latest->status->label()" />
                </div>
                @if ($latest->rejection_reason)
                    <p class="text-sm text-rose-300">سبب الرفض: {{ $latest->rejection_reason }}</p>
                @endif
                <p class="text-xs text-[var(--shg-muted)]">الروابط الموقّتة للملفات الخاصة صالحة لخمس دقائق فقط.</p>
            </div>
        @endif

        @if (! $user->is_verified && (! $latest || $latest->status->value === 'rejected'))
            <div class="shg-card p-6 sm:p-8 space-y-6" x-data="{
                frontId: '', backId: '', selfieId: '', busy: {}, errorMsg: '',
                async uploadSlot(event, purpose, target) {
                    const file = event.target.files?.[0];
                    if (!file) return;
                    this.busy[target] = true;
                    this.errorMsg = '';
                    try {
                        const id = await window.ShagalniMedia.uploadDirect(file, purpose);
                        this[target] = id;
                    } catch (err) {
                        this.errorMsg = err.message || 'فشل رفع الصورة.';
                    } finally {
                        this.busy[target] = false;
                    }
                }
            }">
                <p x-show="errorMsg" x-cloak class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-200" x-text="errorMsg"></p>

                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ([
                        ['slot' => 'frontId', 'purpose' => 'kyc_front', 'label' => '1. وجه البطاقة / الجواز'],
                        ['slot' => 'backId', 'purpose' => 'kyc_back', 'label' => '2. ظهر البطاقة'],
                        ['slot' => 'selfieId', 'purpose' => 'kyc_selfie', 'label' => '3. صورة سيلفي مع البطاقة'],
                    ] as $item)
                        <label class="rounded-2xl border border-dashed border-[var(--shg-border)] bg-[var(--shg-bg)] p-5 text-center cursor-pointer hover:border-emerald-500/60 transition space-y-2">
                            <input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="uploadSlot($event, '{{ $item['purpose'] }}', '{{ $item['slot'] }}')">
                            <span class="block text-sm font-semibold">{{ $item['label'] }}</span>
                            <span class="block text-xs" :class="{{ $item['slot'] }} ? 'text-emerald-300' : 'text-[var(--shg-muted)]'" x-text="busy['{{ $item['slot'] }}'] ? 'جارٍ الضغط والرفع...' : ({{ $item['slot'] }} ? 'تم الرفع بنجاح ✓' : 'اختر صورة واضحة')"></span>
                        </label>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('kyc.store') }}" class="flex justify-end">
                    @csrf
                    <input type="hidden" name="front_asset_id" :value="frontId">
                    <input type="hidden" name="back_asset_id" :value="backId">
                    <input type="hidden" name="selfie_asset_id" :value="selfieId">
                    <button type="submit" :disabled="!frontId || !backId || !selfieId" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm disabled:opacity-40 cursor-pointer">إرسال طلب التوثيق للمراجعة</button>
                </form>
            </div>
        @endif
    </section>
@endsection
