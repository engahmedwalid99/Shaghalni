@extends('layouts.app')

@section('content')
@php
    $catIcons = [
        'برمجة وتطوير' => 'code', 'تصميم وجرافيك' => 'palette', 'كتابة وترجمة' => 'languages',
        'تسويق إلكتروني' => 'megaphone', 'فيديو وصوتيات' => 'video', 'استشارات وأعمال' => 'lightbulb',
    ];
@endphp

<section class="relative overflow-hidden bg-lapis-950 text-white">
    <div class="bg-grid pointer-events-none absolute inset-0"></div>
    <div class="glow pointer-events-none absolute -top-32 start-0 size-[28rem] rounded-full bg-lapis-600/50 blur-3xl"></div>
    <div class="glow pointer-events-none absolute -bottom-40 end-0 size-[26rem] rounded-full bg-saffron-400/25 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-14 px-4 pb-32 pt-16 md:pt-24 lg:grid-cols-[1.25fr_1fr]">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold ring-1 ring-white/20 backdrop-blur">
                <x-icon name="sparkles" class="size-4 text-saffron-400" /> منصة المشاريع الحرة
            </span>

            <h1 class="mt-6 font-display text-4xl font-bold leading-[1.35] md:text-6xl md:leading-[1.3]">
                حوّل فكرتك لمشروع منفّذ <span class="text-gradient">بإيد مستقلين شاطرين.</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-8 text-lapis-100">
                انشر مشروعك، الإدارة بتراجعه، وبعدها يوصلك عروض بسعر ومدة تنفيذ واضحين. وانت اللي بتختار.
            </p>

            <form action="{{ route('projects.index') }}" class="mt-9 flex max-w-xl items-center gap-2 rounded-2xl bg-white/10 p-2 ring-1 ring-white/20 backdrop-blur">
                <x-icon name="search" class="ms-3 size-5 shrink-0 text-lapis-200" />
                <input type="search" name="q" class="w-full bg-transparent px-2 py-2.5 text-white placeholder:text-lapis-200/70 focus:outline-none" placeholder="دوّر على مشروع: تصميم، برمجة، ترجمة…" aria-label="بحث">
                <button class="btn btn-accent shrink-0">بحث</button>
            </form>

            <div class="mt-8 flex flex-wrap gap-3">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-accent btn-lg"><x-icon name="rocket" class="size-5" /> انشر مشروعك</a>
                    <a href="{{ route('register') }}" class="btn btn-lg border border-white/25 text-white hover:bg-white/10"><x-icon name="briefcase" class="size-5" /> اشتغل كمستقل</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-accent btn-lg"><x-icon name="layout-dashboard" class="size-5" /> لوحة التحكم</a>
                @endguest
            </div>
        </div>

        {{-- تكوين بصري (توضيحي فقط) --}}
        <div class="relative hidden h-[26rem] lg:block" aria-hidden="true">
            <div class="float absolute start-0 top-6 w-72 rounded-2xl border border-white/15 bg-white/10 p-5 shadow-2xl shadow-black/30 backdrop-blur-xl">
                <div class="flex items-center justify-between">
                    <span class="rounded-md bg-saffron-400/20 px-2 py-0.5 text-xs font-semibold text-saffron-300">تصميم</span>
                    <span class="text-xs text-lapis-200">مشروع جديد</span>
                </div>
                <p class="mt-3 font-bold">تصميم هوية بصرية كاملة</p>
                <div class="mt-4 h-2 w-3/4 rounded-full bg-white/15"></div>
                <div class="mt-2 h-2 w-1/2 rounded-full bg-white/10"></div>
                <div class="mt-5 flex items-center justify-between border-t border-white/10 pt-4">
                    <span class="text-lg font-extrabold text-saffron-300">$150–300</span>
                    <span class="flex items-center gap-1 text-xs text-lapis-200"><x-icon name="file-text" class="size-3.5" /> عروض</span>
                </div>
            </div>

            <div class="float-delay absolute bottom-10 end-0 flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 shadow-2xl shadow-black/30 backdrop-blur-xl">
                <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-400/20"><x-icon name="badge-check" class="size-5 text-emerald-300" /></span>
                <div>
                    <p class="text-sm font-bold">اتوافق على مشروعك</p>
                    <p class="text-xs text-lapis-200">دلوقتي ظاهر للمستقلين</p>
                </div>
            </div>

            <div class="float absolute end-6 top-0 flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold backdrop-blur-xl">
                <x-icon name="message-square" class="size-4 text-saffron-300" /> وصلك عرض جديد
            </div>
        </div>
    </div>
</section>

<section class="relative z-10 mx-auto -mt-16 max-w-6xl px-4">
    <div class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-ink-200 bg-ink-200 shadow-xl shadow-lapis-900/10 lg:grid-cols-4">
        @foreach ([
            ['briefcase', $stats['projects'], 'مشروع منشور'],
            ['circle-check', $stats['completed'], 'مشروع مكتمل'],
            ['users', $stats['freelancers'], 'مستقل'],
            ['handshake', $stats['clients'], 'عميل'],
        ] as [$icon, $value, $label])
            <div class="flex items-center gap-4 bg-white p-5">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-lapis-50 text-lapis-600"><x-icon :name="$icon" class="size-6" /></span>
                <div>
                    <p class="text-2xl font-extrabold text-ink">{{ number_format($value) }}</p>
                    <p class="text-sm text-ink-500">{{ $label }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 pt-20">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-3xl font-bold">دوّر حسب التخصص</h2>
            <p class="mt-2 text-ink-500">اختار المجال وشوف المشاريع المفتوحة فيه.</p>
        </div>
    </div>
    <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3">
        @foreach ($categories as $category)
            <a href="{{ route('projects.index', ['category' => $category->id]) }}" class="panel card-hover group flex items-center gap-4 p-5">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-lapis-50 to-lapis-100 text-lapis-600 transition group-hover:from-lapis-600 group-hover:to-lapis-800 group-hover:text-white">
                    <x-icon :name="$catIcons[$category->name] ?? 'folder-open'" class="size-6" />
                </span>
                <div class="min-w-0">
                    <p class="truncate font-bold">{{ $category->name }}</p>
                    <p class="text-xs text-ink-500">{{ $category->projects_count }} مشروع مفتوح</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 pt-20">
    <div class="mb-6 flex items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-3xl font-bold">أحدث المشاريع</h2>
            <p class="mt-2 text-ink-500">مشاريع اتراجعت واتنشرت وبتستقبل عروض دلوقتي.</p>
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-outline btn-sm shrink-0">كل المشاريع <x-icon name="arrow-left" class="size-4" /></a>
    </div>

    @if ($projects->isEmpty())
        <div class="panel px-6 py-14 text-center">
            <x-icon name="inbox" class="mx-auto size-10 text-ink-300" />
            <p class="mt-3 font-semibold">لسه مفيش مشاريع منشورة.</p>
            <p class="text-sm text-ink-500">كن أول واحد ينشر مشروع.</p>
        </div>
    @else
        <div class="panel overflow-hidden">
            @foreach ($projects as $project)
                <x-project-row :project="$project" />
            @endforeach
        </div>
    @endif
</section>

<section class="mx-auto max-w-6xl px-4 pt-20">
    <div class="text-center">
        <h2 class="font-display text-3xl font-bold">إزاي بتشتغل المنصة؟</h2>
        <p class="mt-2 text-ink-500">من الفكرة للتسليم في أربع خطوات.</p>
    </div>
    <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['file-text', 'انشر مشروعك', 'اكتب التفاصيل والميزانية والموعد المطلوب.'],
            ['shield-check', 'الإدارة تراجع', 'بنتأكد إن المشروع واضح قبل ما يظهر للمستقلين.'],
            ['message-square', 'استلم العروض', 'مستقلين يقدموا سعر ومدة تنفيذ وخطة.'],
            ['handshake', 'اقبل وابدأ', 'اختار العرض المناسب وابدأ التنفيذ.'],
        ] as $i => [$icon, $title, $text])
            <div class="panel card-hover relative p-6">
                <span class="absolute end-5 top-5 font-display text-4xl font-bold text-ink-100">{{ $i + 1 }}</span>
                <span class="flex size-12 items-center justify-center rounded-xl bg-lapis-600 text-white shadow-lg shadow-lapis-600/30"><x-icon :name="$icon" class="size-6" /></span>
                <h3 class="mt-5 text-lg font-bold">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-7 text-ink-500">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 pt-20">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-lapis-700 via-lapis-800 to-lapis-950 px-8 py-14 text-white md:px-14">
        <div class="bg-grid pointer-events-none absolute inset-0 opacity-40"></div>
        <div class="glow pointer-events-none absolute -top-20 end-10 size-64 rounded-full bg-saffron-400/30 blur-3xl"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="font-display text-3xl font-bold leading-snug md:text-4xl">جاهز تبدأ؟</h2>
                <p class="mt-3 leading-8 text-lapis-100">سجّل كعميل وانشر مشروعك، أو كمستقل وقدّم عروضك على المشاريع المفتوحة. التسجيل مجاني.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-accent btn-lg"><x-icon name="user-plus" class="size-5" /> إنشاء حساب</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-accent btn-lg"><x-icon name="layout-dashboard" class="size-5" /> لوحة التحكم</a>
                @endguest
                <a href="{{ route('faq') }}" class="btn btn-lg border border-white/25 text-white hover:bg-white/10"><x-icon name="circle-help" class="size-5" /> الأسئلة الشائعة</a>
            </div>
        </div>
    </div>
</section>
@endsection