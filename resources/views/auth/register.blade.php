@extends('layouts.app')

@section('title', 'إنشاء حساب — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2 items-stretch">
            <div class="shg-card p-7 sm:p-9 space-y-6 flex flex-col justify-center">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-300"><x-icon name="sparkles" class="h-3.5 w-3.5" />حساب واحد للعميل والمستقل</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">انضم إلى {{ config('shagalni.name') }}</h1>
                    <p class="text-sm text-[var(--shg-muted)]">اختر دورك ويمكنك تبديله لاحقًا من الإعدادات دون فقدان بياناتك</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-2 gap-3" x-data="{ role: '{{ old('role', request('role') === 'freelancer' ? 'freelancer' : 'client') }}' }">
                        <label @click="role = 'client'" :class="role === 'client' ? 'border-emerald-500 bg-emerald-500/10' : 'border-[var(--shg-border)] bg-[var(--shg-bg)]'" class="cursor-pointer rounded-xl border p-3.5 text-center transition space-y-1">
                            <input type="radio" name="role" value="client" class="sr-only" :checked="role === 'client'">
                            <span class="inline-flex items-center justify-center gap-1.5 text-sm font-bold"><x-icon name="briefcase" class="h-4 w-4 text-emerald-300" />عميل</span>
                            <span class="block text-xs text-[var(--shg-muted)]">أنشر مشاريع وأوظّف</span>
                        </label>
                        <label @click="role = 'freelancer'" :class="role === 'freelancer' ? 'border-emerald-500 bg-emerald-500/10' : 'border-[var(--shg-border)] bg-[var(--shg-bg)]'" class="cursor-pointer rounded-xl border p-3.5 text-center transition space-y-1">
                            <input type="radio" name="role" value="freelancer" class="sr-only" :checked="role === 'freelancer'">
                            <span class="inline-flex items-center justify-center gap-1.5 text-sm font-bold"><x-icon name="user" class="h-4 w-4 text-emerald-300" />مستقل</span>
                            <span class="block text-xs text-[var(--shg-muted)]">أقدّم عروضًا وأنفّذ</span>
                        </label>
                    </div>

                    <div class="space-y-1.5">
                        <label for="name" class="block text-sm font-medium">الاسم الكامل</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required class="shg-input">
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-medium">البريد الإلكتروني</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="shg-input" dir="ltr">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="password" class="block text-sm font-medium">كلمة المرور</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" class="shg-input" dir="ltr">
                        </div>
                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="block text-sm font-medium">تأكيد كلمة المرور</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="shg-input" dir="ltr">
                        </div>
                    </div>
                    <p class="text-xs text-[var(--shg-muted)]">استخدم 10 أحرف على الأقل تتضمن حروفًا وأرقامًا.</p>

                    <label class="flex items-start gap-2.5 text-xs text-[var(--shg-muted)] leading-relaxed">
                        <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded border-[var(--shg-border)] accent-emerald-500">
                        <span>أوافق على <a href="{{ route('terms') }}" class="underline text-[var(--shg-text)]">الشروط والأحكام</a> و<a href="{{ route('privacy') }}" class="underline text-[var(--shg-text)]">سياسة الخصوصية</a> وقواعد <a href="{{ route('escrow') }}" class="underline text-[var(--shg-text)]">الضمان المالي</a>.</span>
                    </label>

                    <button type="submit" class="w-full shg-btn-primary inline-flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm cursor-pointer"><x-icon name="check-circle" />إنشاء الحساب والبدء فورًا</button>
                </form>

                <a href="{{ route('auth.google') }}" class="flex w-full items-center justify-center gap-2 shg-btn-ghost rounded-xl py-2.5 text-sm">
                    <span>التسجيل السريع عبر Google</span>
                </a>

                <p class="text-center text-sm text-[var(--shg-muted)]">
                    لديك حساب بالفعل؟
                    <a href="{{ route('login') }}" class="font-semibold hover:underline" style="color: var(--shg-primary);">سجّل الدخول</a>
                </p>
            </div>

            <x-auth-illustration
                type="register"
                title="ابدأ رحلتك في شغلني خلال ثوانٍ"
                subtitle="انشر مشروعك مجانًا أو قدّم عروضك على مشاريع حقيقية بنظام ضمان مالي يحفظ حقوقك بالكامل."
            />
        </div>
    </section>
@endsection
