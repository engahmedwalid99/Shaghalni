@extends('layouts.app')
@section('title', 'المستخدمون')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">المستخدمون</h1>

    <form method="GET" class="mt-6 grid gap-3 sm:grid-cols-[1fr_12rem_auto]">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="بحث بالاسم أو الإيميل" aria-label="بحث">
        <select name="role" class="input" aria-label="النوع">
            <option value="">كل الأنواع</option>
            @foreach (['client' => 'عملاء', 'freelancer' => 'مستقلين', 'admin' => 'أدمن'] as $value => $label)
                <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">بحث</button>
    </form>

    <div class="panel mt-6 overflow-x-auto">
        <table class="w-full min-w-[40rem]">
            <thead class="border-b border-ink-200 bg-ink-50">
                <tr><th class="th">الاسم</th><th class="th">النوع</th><th class="th">الحالة</th><th class="th">انضم</th><th class="th"></th></tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse ($users as $user)
                    <tr>
                        <td class="td"><p class="font-semibold">{{ $user->name }}</p><p class="text-xs text-ink-500">{{ $user->email }}</p></td>
                        <td class="td">{{ ['admin' => 'أدمن', 'client' => 'عميل', 'freelancer' => 'مستقل'][$user->role] ?? $user->role }}</td>
                        <td class="td">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $user->is_active ? 'bg-emerald-50 text-emerald-800 ring-emerald-200' : 'bg-red-50 text-red-700 ring-red-200' }}">{{ $user->is_active ? 'نشط' : 'موقوف' }}</span>
                        </td>
                        <td class="td whitespace-nowrap text-ink-500">{{ $user->created_at->diffForHumans() }}</td>
                        <td class="td text-end">
                            @unless ($user->isAdmin())
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" onsubmit="return confirm('{{ $user->is_active ? 'توقف الحساب ده؟' : 'تفعّل الحساب ده؟' }}')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-outline btn-sm">{{ $user->is_active ? 'إيقاف' : 'تفعيل' }}</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="td py-10 text-center text-ink-500">مفيش نتائج.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
</div>
@endsection
