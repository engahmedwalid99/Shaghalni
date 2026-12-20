@extends('layouts.app')
@section('title', 'كيف تعمل المنصة')

@section('content')
<x-page-header icon="sparkles" title="كيف تعمل المنصة" subtitle="خطوات واضحة للعميل وللمستقل، من أول مشروع لحد التسليم." />

<div class="mx-auto max-w-6xl space-y-16 px-4 py-16">
    @foreach ([
        ['للعملاء', 'briefcase', 'bg-lapis-600', [
            ['user-plus', 'سجّل كعميل', 'أنشئ حساب مجاني واختار نوع الحساب «عميل».'],
            ['file-text', 'انشر مشروعك', 'اكتب العنوان والتفاصيل والميزانية والموعد، واختار التصنيف.'],
            ['shield-check', 'استنى المراجعة', 'الإدارة بتراجع المشروع. لو اترفض هتشوف السبب وتقدر تعدّل وتعيد الإرسال.'],
            ['message-square', 'قارن العروض', 'بعد النشر بيوصلك عروض بسعر ومدة تنفيذ وخطة من كل مستقل.'],
            ['handshake', 'اقبل عرض', 'قبولك لعرض بيبدأ المشروع ويقفل باقي العروض.'],
            ['circle-check', 'استلم واقفل', 'لما تستلم الشغل كامل اقفل المشروع كمكتمل.'],
        ]],
        ['للمستقلين', 'laptop', 'bg-saffron-400 !text-ink', [
            ['user-plus', 'سجّل كمستقل', 'أنشئ حساب واختار نوع الحساب «مستقل».'],
            ['search', 'دوّر على مشروع', 'تصفّح المشاريع المنشورة، وفلتر بالتصنيف أو الكلمة.'],
            ['send', 'قدّم عرضك', 'اكتب خطتك وسعرك ومدة التنفيذ. عرض واحد لكل مشروع.'],
            ['clock', 'استنى الرد', 'تابع حالة عروضك من صفحة «عروضي»، وتقدر تسحب العرض قبل الرد.'],
            ['rocket', 'ابدأ التنفيذ', 'لما عرضك يتقبل المشروع بيظهر في «شغلي الحالي».'],
        ]],
    ] as [$who, $whoIcon, $badge, $steps])
        <section>
            <div class="flex items-center gap-3">
                <span class="flex size-11 items-center justify-center rounded-xl {{ $badge }} text-white"><x-icon :name="$whoIcon" class="size-5" /></span>
                <h2 class="font-display text-3xl font-bold">{{ $who }}</h2>
            </div>

            <ol class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($steps as $i => [$icon, $title, $text])
                    <li class="panel card-hover relative p-6">
                        <span class="absolute end-5 top-4 font-display text-4xl font-bold text-ink-100">{{ $i + 1 }}</span>
                        <x-icon :name="$icon" class="size-7 text-lapis-600" />
                        <h3 class="mt-4 text-lg font-bold">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-7 text-ink-500">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
    @endforeach

    <div class="relative overflow-hidden rounded-3xl bg-lapis-900 px-8 py-12 text-center text-white">
        <div class="bg-grid pointer-events-none absolute inset-0 opacity-40"></div>
        <div class="relative">
            <h2 class="font-display text-3xl font-bold">عندك سؤال؟</h2>
            <p class="mt-2 text-lapis-100">ممكن تلاقي إجابته في الأسئلة الشائعة.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('faq') }}" class="btn btn-accent"><x-icon name="circle-help" class="size-4" /> الأسئلة الشائعة</a>
                @guest <a href="{{ route('register') }}" class="btn border border-white/25 text-white hover:bg-white/10">ابدأ دلوقتي</a> @endguest
            </div>
        </div>
    </div>
</div>
@endsection