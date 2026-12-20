@extends('layouts.app')
@section('title', 'إنشاء حساب')

@section('content')
<div class="mx-auto max-w-md px-4 pt-14">
    <h1 class="font-display text-3xl font-bold">إنشاء حساب جديد</h1>

    <form method="POST" action="{{ route('register') }}" class="panel mt-6 space-y-5 p-6">
        @csrf

        <fieldset>
            <legend class="label">هتستخدم المنصة كـ</legend>
            <div class="grid grid-cols-2 gap-3">
                @foreach (['client' => ['عميل', 'عندي مشروع عايز أنفّذه'], 'freelancer' => ['مستقل', 'عايز أقدّم عروض وأشتغل']] as $value => [$title, $hint])
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="{{ $value }}" class="peer sr-only" @checked(old('role', 'client') === $value)>
                        <span class="block rounded-md border border-ink-200 p-3 text-sm transition peer-checked:border-lapis-600 peer-checked:bg-lapis-50 peer-focus-visible:ring-2 peer-focus-visible:ring-lapis-500">
                            <span class="block font-bold">{{ $title }}</span>
                            <span class="mt-0.5 block text-xs text-ink-500">{{ $hint }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('role') <p class="err">{{ $message }}</p> @enderror
        </fieldset>

        <div>
            <label for="name" class="label">الاسم</label>
            <input id="name" name="name" value="{{ old('name') }}" class="input" required autocomplete="name">
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="label">الإيميل</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autocomplete="email">
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="label">كلمة المرور</label>
            <input id="password" type="password" name="password" class="input" required autocomplete="new-password">
            <p class="mt-1 text-xs text-ink-500">8 حروف على الأقل.</p>
            @error('password') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="label">تأكيد كلمة المرور</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password">
        </div>
        <button class="btn btn-primary w-full">إنشاء الحساب</button>
    </form>

    <p class="mt-5 text-center text-sm text-ink-500">عندك حساب؟ <a href="{{ route('login') }}" class="font-semibold text-lapis-700 hover:underline">سجّل دخول</a></p>
</div>
@endsection
