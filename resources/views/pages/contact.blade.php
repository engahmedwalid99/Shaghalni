@extends('layouts.app')
@section('title', 'اتصل بنا')

@section('content')
<x-page-header icon="mail" title="اتصل بنا" subtitle="عندك سؤال أو مشكلة أو اقتراح؟ ابعتلنا وهنرد عليك." />

<div class="mx-auto grid max-w-6xl gap-8 px-4 py-14 lg:grid-cols-[1fr_1.4fr]">
    <aside class="space-y-4">
        <div class="panel p-5">
            <span class="flex size-11 items-center justify-center rounded-xl bg-lapis-50 text-lapis-600"><x-icon name="mail" class="size-5" /></span>
            <p class="mt-3 text-xs text-ink-500">البريد الإلكتروني</p>
            <a href="mailto:{{ config('mail.from.address') }}" class="font-bold hover:text-lapis-700">{{ config('mail.from.address') }}</a>
        </div>
        <div class="panel p-5">
            <span class="flex size-11 items-center justify-center rounded-xl bg-lapis-50 text-lapis-600"><x-icon name="clock" class="size-5" /></span>
            <p class="mt-3 text-xs text-ink-500">وقت الرد</p>
            <p class="font-bold">خلال يوم إلى يومين عمل</p>
        </div>
        <div class="panel p-5">
            <span class="flex size-11 items-center justify-center rounded-xl bg-lapis-50 text-lapis-600"><x-icon name="circle-help" class="size-5" /></span>
            <p class="mt-3 font-bold">قبل ما تبعت</p>
            <p class="mt-1 text-sm leading-7 text-ink-500">ممكن إجابتك تكون في <a href="{{ route('faq') }}" class="font-semibold text-lapis-700 hover:underline">الأسئلة الشائعة</a>.</p>
        </div>
    </aside>

    <form method="POST" action="{{ route('contact.store') }}" class="panel space-y-5 p-6 md:p-8">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="label">الاسم</label>
                <input id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" class="input" required autocomplete="name">
                @error('name') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="label">الإيميل</label>
                <input id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="input" required autocomplete="email">
                @error('email') <p class="err">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="subject" class="label">الموضوع</label>
            <input id="subject" name="subject" value="{{ old('subject') }}" class="input" required>
            @error('subject') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="message" class="label">الرسالة</label>
            <textarea id="message" name="message" rows="6" class="input" required>{{ old('message') }}</textarea>
            @error('message') <p class="err">{{ $message }}</p> @enderror
        </div>

        {{-- honeypot: مخفي عن المستخدمين الحقيقيين --}}
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>
        @error('website') <p class="err">{{ $message }}</p> @enderror

        <button class="btn btn-primary btn-lg"><x-icon name="send" class="size-5" /> إرسال الرسالة</button>
    </form>
</div>
@endsection