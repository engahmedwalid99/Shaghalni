@extends('layouts.app')

@section('title', 'تسجيل الدخول — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2 items-stretch">
            <div class="shg-card p-7 sm:p-9 space-y-6 flex flex-col justify-center">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-300"><x-icon name="lock" class="h-3.5 w-3.5" />دخول آمن ومشفّر</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">مرحبًا بعودتك</h1>
                    <p class="text-sm text-[var(--shg-muted)]">سجّل الدخول إلى حسابك في {{ config('shagalni.name') }}</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-medium">البريد الإلكتروني</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="shg-input" dir="ltr">
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium">كلمة المرور</label>
                            <a href="{{ route('password.request') }}" class="text-xs hover:underline" style="color: var(--shg-primary);">نسيت كلمة المرور؟</a>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="shg-input" dir="ltr">
                    </div>

                    <label class="flex items-center gap-2 text-sm text-[var(--shg-muted)]">
                        <input type="checkbox" name="remember" value="1" class="rounded border-[var(--shg-border)] bg-[var(--shg-bg)] accent-emerald-500">
                        تذكّرني على هذا الجهاز
                    </label>

                    <button type="submit" class="w-full shg-btn-primary inline-flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm cursor-pointer"><x-icon name="login" />تسجيل الدخول</button>
                </form>

                <div class="relative flex items-center py-1">
                    <div class="flex-grow border-t border-[var(--shg-border)]"></div>
                    <span class="mx-3 text-xs text-[var(--shg-muted)]">أو</span>
                    <div class="flex-grow border-t border-[var(--shg-border)]"></div>
                </div>

                <a href="{{ route('auth.google') }}" class="flex w-full items-center justify-center gap-2 shg-btn-ghost rounded-xl py-2.5 text-sm">
                    <span>المتابعة عبر Google</span>
                </a>

                <p class="text-center text-sm text-[var(--shg-muted)]">
                    ليس لديك حساب؟
                    <a href="{{ route('register') }}" class="font-semibold hover:underline" style="color: var(--shg-primary);">أنشئ حسابًا جديدًا</a>
                </p>
            </div>

            <x-auth-illustration
                type="login"
                title="إدارة مشاريعك وصفقاتك بأمان"
                subtitle="كل محادثاتك ومدفوعاتك المحتجزة في الضمان محفوظة ومحمية داخل منصة شغلني."
            />
        </div>
    </section>
@endsection
