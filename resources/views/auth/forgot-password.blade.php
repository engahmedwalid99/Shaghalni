@extends('layouts.app')

@section('title', 'نسيت كلمة المرور — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2 items-stretch">
            <div class="shg-card p-7 sm:p-9 space-y-6 flex flex-col justify-center">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-300"><x-icon name="shield" class="h-3.5 w-3.5" />استعادة آمنة للحساب</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">استعادة كلمة المرور</h1>
                    <p class="text-sm text-[var(--shg-muted)] leading-relaxed">أدخل بريدك الإلكتروني لنرسل لك رابطًا موقّعًا قصير العمر لإعادة تعيين كلمة المرور.</p>
                </div>

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-medium">البريد الإلكتروني</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="shg-input" dir="ltr">
                    </div>
                    <button type="submit" class="w-full shg-btn-primary inline-flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm cursor-pointer"><x-icon name="send" />إرسال رابط الاستعادة</button>
                </form>

                <p class="text-center text-sm">
                    <a href="{{ route('login') }}" class="text-[var(--shg-muted)] hover:text-[var(--shg-text)]">العودة لتسجيل الدخول</a>
                </p>
            </div>

            <x-auth-illustration
                type="forgot"
                title="حماية حسابك أولويتنا"
                subtitle="روابط إعادة التعيين موقّعة ومؤقتة وتنتهي تلقائيًا بعد استخدامها مرة واحدة."
            />
        </div>
    </section>
@endsection
