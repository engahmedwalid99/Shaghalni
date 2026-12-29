@extends('layouts.app')

@section('title', 'تواصل معنا — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2 items-stretch">
            <div class="shg-card p-7 sm:p-9 space-y-6">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-300"><x-icon name="message" class="h-3.5 w-3.5" />الدعم الفني</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">تواصل مع فريق {{ config('shagalni.name') }}</h1>
                    <p class="text-sm text-[var(--shg-muted)]">أرسل استفسارك أو ملاحظتك وسيرد عليك فريق الدعم على بريدك الإلكتروني.</p>
                </div>

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm mb-1">الاسم</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="shg-input">
                        </div>
                        <div>
                            <label class="block text-sm mb-1">البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="shg-input" dir="ltr">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm mb-1">الموضوع</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required class="shg-input">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">الرسالة</label>
                        <textarea name="message" rows="5" required minlength="15" class="shg-input">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full shg-btn-primary inline-flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm cursor-pointer"><x-icon name="send" />إرسال الرسالة</button>
                </form>
            </div>

            <x-auth-illustration
                type="contact"
                title="نحن هنا لمساعدتك دائمًا"
                subtitle="فريق دعم شغلني يتابع استفساراتك ومقترحاتك وبلاغات الصفقات بأسرع وقت ممكن."
            />
        </div>
    </section>
@endsection
