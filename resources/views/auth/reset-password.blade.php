@extends('layouts.app')

@section('title', 'إعادة تعيين كلمة المرور — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2 items-stretch">
            <div class="shg-card p-7 sm:p-9 space-y-6 flex flex-col justify-center">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-300"><x-icon name="lock" class="h-3.5 w-3.5" />كلمة مرور جديدة</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">تعيين كلمة مرور جديدة</h1>
                    <p class="text-sm text-[var(--shg-muted)] leading-relaxed">سيتم تسجيل الخروج من بقية الأجهزة وتفعيل حماية السحب لمدة 72 ساعة.</p>
                </div>

                <form method="POST" action="{{ $submitUrl }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-medium">كلمة المرور الجديدة</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="shg-input" dir="ltr">
                    </div>
                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-sm font-medium">تأكيد كلمة المرور</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="shg-input" dir="ltr">
                    </div>
                    <button type="submit" class="w-full shg-btn-primary inline-flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm cursor-pointer"><x-icon name="check-circle" />حفظ كلمة المرور</button>
                </form>
            </div>

            <x-auth-illustration
                type="reset"
                title="اختر كلمة مرور قوية"
                subtitle="استخدم 10 أحرف على الأقل تجمع بين الحروف والأرقام لحماية رصيدك وصفقاتك."
            />
        </div>
    </section>
@endsection
