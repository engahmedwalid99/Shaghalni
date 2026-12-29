@extends('layouts.app')

@section('title', 'تأكيد البريد الإلكتروني — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="shg-card p-7 space-y-6 text-center">
            <h1 class="text-2xl font-bold">تأكيد البريد الإلكتروني</h1>
            <p class="text-sm text-[var(--shg-muted)] leading-relaxed">
                أرسلنا رمز تحقق مكوّنًا من 6 أرقام إلى
                <span class="font-semibold text-[var(--shg-text)]" dir="ltr">{{ auth()->user()->email }}</span>.
                الرمز صالح لمدة 10 دقائق (الحد الأقصى 5 محاولات).
            </p>

            <form method="POST" action="{{ route('verification.verify') }}" class="space-y-4">
                @csrf
                <input type="text" name="code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required placeholder="000000" class="shg-input text-center text-2xl tracking-[0.5em] font-bold" dir="ltr">
                <button type="submit" class="w-full shg-btn-primary rounded-xl py-2.5 text-sm cursor-pointer">تأكيد الرمز</button>
            </form>

            <form method="POST" action="{{ route('verification.resend') }}" class="pt-1">
                @csrf
                <button type="submit" class="text-sm hover:underline cursor-pointer" style="color: var(--shg-primary);">إعادة إرسال الرمز (بعد 60 ثانية)</button>
            </form>
        </div>
    </section>
@endsection
