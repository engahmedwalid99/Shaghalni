@extends('layouts.app')

@section('title', 'المستخدمون والشارات — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-bold">إدارة المستخدمين والشارات</h1>
        @include('admin._nav')

        <form method="GET" action="{{ route('admin.users.index') }}" class="shg-card p-4 flex flex-col gap-3 sm:flex-row">
            <input type="search" name="q" value="{{ $q }}" placeholder="ابحث بالاسم أو البريد..." class="shg-input flex-1">
            <select name="role" class="shg-input sm:w-40">
                <option value="">كل الأدوار</option>
                <option value="client" @selected($role === 'client')>عميل</option>
                <option value="freelancer" @selected($role === 'freelancer')>مستقل</option>
                <option value="admin" @selected($role === 'admin')>مشرف</option>
            </select>
            <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2 text-sm cursor-pointer">بحث</button>
        </form>

        <div class="shg-card overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead class="text-xs text-[var(--shg-muted)] border-b border-[var(--shg-border)]">
                    <tr>
                        <th class="py-3 px-4">المستخدم</th>
                        <th class="py-3 px-4">الدور</th>
                        <th class="py-3 px-4">الحالة</th>
                        <th class="py-3 px-4">الشارات</th>
                        <th class="py-3 px-4">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--shg-border)]">
                    @foreach ($users as $u)
                        <tr>
                            <td class="py-3 px-4">
                                <p class="font-semibold">{{ $u->name }}</p>
                                <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $u->email }}</p>
                            </td>
                            <td class="py-3 px-4">{{ $u->role->label() }}</td>
                            <td class="py-3 px-4"><x-status-badge :tone="$u->is_active ? 'emerald' : 'rose'" :label="$u->is_active ? 'نشط' : 'موقوف'" /></td>
                            <td class="py-3 px-4 space-x-1 space-x-reverse">
                                @if ($u->is_verified)<x-status-badge tone="emerald" label="موثّق" />@endif
                                @if ($u->is_top_rated)<x-status-badge tone="amber" label="ممتاز" />@endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-wrap gap-1.5 text-xs">
                                    <form method="POST" action="{{ route('admin.users.badge', [$u, 'verified']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="shg-btn-ghost rounded-lg px-2.5 py-1 cursor-pointer">{{ $u->is_verified ? 'إلغاء موثّق' : 'منح موثّق' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.badge', [$u, 'top_rated']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="shg-btn-ghost rounded-lg px-2.5 py-1 cursor-pointer">{{ $u->is_top_rated ? 'إلغاء ممتاز' : 'منح ممتاز' }}</button>
                                    </form>
                                    @if ($u->id !== auth()->id())
                                        @if ($u->isAdmin())
                                            <x-confirm-modal
                                                triggerLabel="إلغاء الأدمن"
                                                triggerClass="rounded-lg border border-amber-500/40 px-2.5 py-1 text-amber-300"
                                                title="إزالة صلاحية المشرف"
                                                :message="'هل تريد تحويل '.$u->name.' إلى حساب عميل عادي وإلغاء صلاحيات الإدارة؟'"
                                            >
                                                <x-slot:action>
                                                    <form method="POST" action="{{ route('admin.users.role', $u) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="role" value="client">
                                                        <button type="submit" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-[#1a1302] cursor-pointer">تأكيد التحويل</button>
                                                    </form>
                                                </x-slot:action>
                                            </x-confirm-modal>
                                        @else
                                            <x-confirm-modal
                                                triggerLabel="جعله أدمن"
                                                triggerClass="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-2.5 py-1 text-emerald-300"
                                                title="ترقية المستخدم إلى مشرف (Admin)"
                                                :message="'اختر صلاحيات الإدارة للمستخدم '.$u->name.'.'"
                                            >
                                                <form id="promote-admin-{{ $u->id }}" method="POST" action="{{ route('admin.users.role', $u) }}" class="space-y-3 text-right">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="role" value="admin">
                                                    <label class="flex items-center gap-2 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3 py-2 text-xs font-semibold cursor-pointer">
                                                        <input type="checkbox" name="permissions[]" value="*" checked class="accent-emerald-500">
                                                        <span>كافة الصلاحيات (مشرف عام *)</span>
                                                    </label>
                                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                                        @foreach (config('shagalni.admin_permissions', []) as $permKey => $permLabel)
                                                            <label class="flex items-center gap-2 rounded-lg border border-[var(--shg-border)] bg-[var(--shg-bg)] px-2.5 py-1.5 cursor-pointer">
                                                                <input type="checkbox" name="permissions[]" value="{{ $permKey }}" class="accent-emerald-500">
                                                                <span>{{ $permLabel }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </form>
                                                <x-slot:action>
                                                    <button type="submit" form="promote-admin-{{ $u->id }}" class="shg-btn-primary rounded-xl px-4 py-2 text-sm cursor-pointer">ترقية إلى أدمن</button>
                                                </x-slot:action>
                                            </x-confirm-modal>
                                        @endif

                                        <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg border border-rose-500/40 px-2.5 py-1 text-rose-300 cursor-pointer">{{ $u->is_active ? 'إيقاف' : 'تفعيل' }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </section>
@endsection
