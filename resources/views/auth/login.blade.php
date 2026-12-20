@extends('layouts.app')
@section('title', 'تسجيل الدخول')

@section('content')
<div class="mx-auto max-w-md px-4 pt-14">
    <h1 class="font-display text-3xl font-bold">تسجيل الدخول</h1>

    <form method="POST" action="{{ route('login') }}" class="panel mt-6 space-y-5 p-6">
        @csrf
        <div>
            <label for="email" class="label">الإيميل</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autofocus autocomplete="email">
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="label">كلمة المرور</label>
            <input id="password" type="password" name="password" class="input" required autocomplete="current-password">
            @error('password') <p class="err">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-ink-700">
            <input type="checkbox" name="remember" class="size-4 rounded border-ink-300 text-lapis-600"> فضّلني مسجّل دخول
        </label>
        <button class="btn btn-primary w-full">دخول</button>
    </form>

    <p class="mt-5 text-center text-sm text-ink-500">معندكش حساب؟ <a href="{{ route('register') }}" class="font-semibold text-lapis-700 hover:underline">أنشئ حساب</a></p>
</div>
@endsection
