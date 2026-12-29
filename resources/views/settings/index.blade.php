@extends('layouts.app')

@section('title', 'الإعدادات — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold">إعدادات الحساب</h1>
                <p class="text-sm text-[var(--shg-muted)] mt-1">إدارة الملف الشخصي، الأمان، الدور، الإشعارات، وتوثيق الهوية.</p>
            </div>
            <a href="{{ route('kyc.index') }}" class="shg-btn-ghost rounded-xl px-4 py-2 text-sm">
                توثيق الهوية {{ $user->is_verified ? '✓ موثّق' : '' }}
            </a>
        </div>

        <div class="shg-card p-6 space-y-5">
            <h2 class="text-lg font-bold">الصورة الشخصية</h2>
            <form method="POST" action="{{ route('settings.avatar') }}" enctype="multipart/form-data" class="flex flex-col gap-4 sm:flex-row sm:items-center">
                @csrf
                @method('PATCH')
                <x-avatar :user="$user" size="lg" rounded="2xl" />
                <div class="flex-1 space-y-2">
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required class="shg-input text-sm">
                    <p class="text-xs text-[var(--shg-muted)]">JPG أو PNG أو WebP بحد أقصى 3 ميجابايت. ستظهر صورتك في المشاريع والعروض ودليل المستقلين والمحادثات.</p>
                </div>
                <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2.5 text-sm shrink-0 cursor-pointer">رفع الصورة</button>
            </form>
        </div>

        <div class="shg-card p-6 space-y-5">
            <h2 class="text-lg font-bold">البيانات الشخصية وملف المستقل</h2>
            <form method="POST" action="{{ route('settings.profile') }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm mb-1">الاسم الكامل</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="shg-input">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">المسمى الوظيفي</label>
                        <input type="text" name="title" value="{{ old('title', $user->title) }}" placeholder="مثال: مهندس Laravel" class="shg-input">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">الجنسية</label>
                        <input type="text" name="nationality" value="{{ old('nationality', $user->nationality) }}" placeholder="مصر / السعودية / ..." class="shg-input">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">سعر الساعة التقريبي ($)</label>
                        <input type="number" name="hourly_rate" step="0.01" min="1" value="{{ old('hourly_rate', $user->hourly_rate_cents ? number_format($user->hourly_rate_cents / 100, 2, '.', '') : '') }}" class="shg-input" dir="ltr">
                    </div>
                </div>
                <div>
                    <label class="block text-sm mb-1">النبذة التعريفية</label>
                    <textarea name="bio" rows="4" class="shg-input">{{ old('bio', $user->bio) }}</textarea>
                </div>
                <div>
                    <p class="text-sm mb-2">المهارات</p>
                    @php $userSkillIds = $user->skills->pluck('id')->all(); @endphp
                    <div class="grid gap-2 sm:grid-cols-2 md:grid-cols-3">
                        @foreach ($skills as $skill)
                            <label class="flex items-center gap-2 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] px-3 py-2 text-xs cursor-pointer">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array($skill->id, $userSkillIds)) class="accent-emerald-500">
                                <span>{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="shg-btn-primary rounded-xl px-6 py-2.5 text-sm cursor-pointer">حفظ الملف الشخصي</button>
            </form>
        </div>

        @if (! $user->isAdmin())
            <div class="shg-card p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold">تبديل الدور (عميل / مستقل)</h2>
                    <p class="text-sm text-[var(--shg-muted)]">دورك الحالي: <strong class="text-emerald-300">{{ $user->role->label() }}</strong>. تبقى كافة مشاريعك وعروضك ورصيدك محفوظة.</p>
                </div>
                <form method="POST" action="{{ route('settings.role') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $user->isClient() ? 'freelancer' : 'client' }}">
                    <button type="submit" class="shg-btn-ghost rounded-xl px-5 py-2.5 text-sm cursor-pointer">
                        التبديل إلى وضع {{ $user->isClient() ? 'المستقل' : 'العميل' }}
                    </button>
                </form>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">تغيير كلمة المرور</h2>
                <p class="text-xs text-[var(--shg-muted)]">عند التغيير تُنهى بقية الجلسات ويُفعَّل قفل أمان للسحب لمدة 72 ساعة.</p>
                <form method="POST" action="{{ route('settings.password') }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    @if ($user->password !== null)
                        <input type="password" name="current_password" required placeholder="كلمة المرور الحالية" class="shg-input" dir="ltr">
                    @endif
                    <input type="password" name="password" required placeholder="كلمة المرور الجديدة" class="shg-input" dir="ltr">
                    <input type="password" name="password_confirmation" required placeholder="تأكيد كلمة المرور الجديدة" class="shg-input" dir="ltr">
                    <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2 text-sm cursor-pointer">تحديث كلمة المرور</button>
                </form>
            </div>

            <div class="shg-card p-6 space-y-4">
                <h2 class="text-lg font-bold">بيانات حساب السحب (مشفّرة)</h2>
                <p class="text-xs text-[var(--shg-muted)]">تُشفَّر البيانات قبل التخزين وأي تعديل يفعّل فترة حماية للسحب مدتها 72 ساعة.</p>
                <form method="POST" action="{{ route('settings.payout') }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="payout_method" required class="shg-input">
                        @foreach ($methods as $method)
                            <option value="{{ $method->value }}" @selected($user->payout_method === $method->value)>{{ $method->label() }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="payout_details" required value="{{ $user->payout_details_encrypted ?? '' }}" placeholder="رقم IBAN / المحفظة / PayPal" class="shg-input" dir="ltr">
                    <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2 text-sm cursor-pointer">حفظ حساب السحب</button>
                </form>
            </div>
        </div>

        <div class="shg-card p-6 space-y-4">
            <h2 class="text-lg font-bold">تغيير البريد الإلكتروني</h2>
            <p class="text-xs text-[var(--shg-muted)]">البريد الحالي: <strong dir="ltr">{{ $user->email }}</strong>. يبقى فعّالًا حتى تؤكد البريد الجديد برمز التحقق المكون من 6 أرقام.</p>
            <form method="POST" action="{{ route('settings.email.request') }}" class="flex flex-col gap-2 sm:flex-row">
                @csrf
                <input type="email" name="new_email" required placeholder="البريد الإلكتروني الجديد" class="shg-input flex-1" dir="ltr">
                <button type="submit" class="shg-btn-ghost rounded-xl px-5 py-2 text-sm cursor-pointer">إرسال رمز التحقق</button>
            </form>
            @if ($user->pending_email)
                <form method="POST" action="{{ route('settings.email.confirm') }}" class="flex flex-col gap-2 sm:flex-row pt-2 border-t border-[var(--shg-border)]">
                    @csrf
                    <input type="text" name="code" inputmode="numeric" maxlength="6" required placeholder="رمز التحقق المرسل إلى {{ $user->pending_email }}" class="shg-input flex-1" dir="ltr">
                    <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2 text-sm cursor-pointer">تأكيد تغيير البريد</button>
                </form>
            @endif
        </div>

        <div class="shg-card p-6 space-y-4">
            <h2 class="text-lg font-bold">تفضيلات الإشعارات</h2>
            <form method="POST" action="{{ route('settings.notifications') }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div class="grid gap-3 sm:grid-cols-2 text-sm">
                    @foreach ([
                        'proposal_new' => 'عرض جديد على مشروعي',
                        'proposal_decision' => 'قرار العميل على عرضي',
                        'payment' => 'الدفع الناجح أو الفاشل',
                        'message' => 'رسالة جديدة في المحادثة',
                        'deal_delivery' => 'طلب التسليم أو تأكيد الاستلام',
                        'deal_cancel' => 'طلب الإلغاء والرد عليه',
                        'earnings' => 'إضافة أو تحرير الأرباح',
                        'withdrawal' => 'تحديثات طلبات السحب',
                        'project_status' => 'مراجعة وحالة المشاريع',
                        'kyc' => 'تحديثات توثيق الهوية',
                    ] as $key => $label)
                        <label class="flex items-center gap-2.5 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] px-3.5 py-2.5 cursor-pointer">
                            <input type="checkbox" name="prefs[{{ $key }}]" value="1" @checked($user->wantsNotification($key)) class="accent-emerald-500">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="shg-btn-primary rounded-xl px-5 py-2 text-sm cursor-pointer">حفظ التفضيلات</button>
            </form>
        </div>

        <div class="shg-card p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold">الأجهزة والجلسات النشطة</h2>
                <form method="POST" action="{{ route('settings.sessions.logout-all') }}">
                    @csrf
                    <button type="submit" class="rounded-xl border border-rose-500/40 px-4 py-1.5 text-xs text-rose-300 cursor-pointer">تسجيل الخروج من كل الأجهزة الأخرى</button>
                </form>
            </div>
            <div class="space-y-2">
                @foreach ($sessions as $sess)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[var(--shg-border)] bg-[var(--shg-bg)] px-4 py-3 text-sm">
                        <div>
                            <p class="font-medium">{{ $sess->device_label }} @if ($sess->session_id === $currentSessionId)<x-status-badge tone="emerald" label="الجهاز الحالي" />@endif</p>
                            <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $sess->ip_address }} · {{ $sess->last_active_at?->diffForHumans() }}</p>
                        </div>
                        @if ($sess->session_id !== $currentSessionId)
                            <form method="POST" action="{{ route('settings.sessions.revoke', $sess) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-300 hover:underline cursor-pointer">إنهاء الجلسة</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
