@extends('layouts.app')
@section('title', 'الأسئلة الشائعة')

@section('content')
<x-page-header icon="circle-help" title="الأسئلة الشائعة" subtitle="إجابات سريعة على أكتر الأسئلة اللي بتوصلنا." />

<div class="mx-auto max-w-3xl space-y-12 px-4 py-14">
    @foreach ([
        'عامة' => [
            ['التسجيل بيكلّف؟', 'لأ، إنشاء الحساب مجاني للعميل وللمستقل.'],
            ['الفرق بين حساب العميل وحساب المستقل؟', 'العميل بينشر مشاريع ويستقبل عروض ويقبل واحد منها. المستقل بيتصفح المشاريع ويقدم عروض. نوع الحساب بتختاره وقت التسجيل.'],
            ['هل ينفع أبقى عميل ومستقل بنفس الإيميل؟', 'كل حساب له نوع واحد. لو عايز النوعين استخدم إيميلين مختلفين.'],
        ],
        'للعملاء' => [
            ['ليه مشروعي مش ظاهر للمستقلين؟', 'كل مشروع بيتراجع من الإدارة الأول. هتلاقي حالته «بانتظار موافقة الإدارة» لحد ما يتوافق عليه.'],
            ['اترفض مشروعي، أعمل إيه؟', 'افتح المشروع هتلاقي سبب الرفض. عدّل المشروع وأعد إرساله، وهيرجع للمراجعة.'],
            ['أقدر أعدّل المشروع بعد النشر؟', 'لأ، التعديل متاح قبل النشر أو بعد الرفض بس، علشان العروض اللي وصلت تفضل مبنية على نفس التفاصيل.'],
            ['حصل إيه لما أقبل عرض؟', 'المشروع بيتحول لـ«قيد التنفيذ»، وباقي العروض بتترفض تلقائيًا.'],
        ],
        'للمستقلين' => [
            ['أقدم كام عرض على المشروع؟', 'عرض واحد لكل مشروع. تقدر تسحبه قبل ما العميل يرد، وتقدم عرض جديد بعدها.'],
            ['أعرف إزاي إن عرضي اتقبل؟', 'هتلاقي حالة العرض «مقبول» في صفحة «عروضي»، والمشروع بيظهر في «شغلي الحالي» في لوحة التحكم.'],
        ],
        'الدفع والأمان' => [
            ['المنصة بتتعامل مع الدفع؟', 'حاليًا لأ. الاتفاق على طريقة الدفع بيتم بين العميل والمستقل مباشرة. راجع الشروط والأحكام.'],
            ['بياناتي في أمان؟', 'كلمات المرور بتتخزن مشفّرة، وبنستخدم ملفات تعريف ارتباط ضرورية بس. التفاصيل في سياسة الخصوصية.'],
        ],
    ] as $group => $items)
        <section>
            <h2 class="font-display text-2xl font-bold">{{ $group }}</h2>
            <div class="mt-5 space-y-3">
                @foreach ($items as [$q, $a])
                    <details class="panel group">
                        <summary class="flex cursor-pointer items-center justify-between gap-4 p-5 font-semibold transition hover:text-lapis-700">
                            {{ $q }}
                            <x-icon name="chevron-down" class="size-5 shrink-0 text-ink-500 transition duration-200 group-open:rotate-180" />
                        </summary>
                        <p class="border-t border-ink-100 px-5 py-4 leading-8 text-ink-700">{{ $a }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endforeach

    <div class="panel flex flex-wrap items-center justify-between gap-4 p-6">
        <div>
            <p class="font-bold">ملقيتش إجابتك؟</p>
            <p class="text-sm text-ink-500">ابعتلنا ونرد عليك.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-primary"><x-icon name="mail" class="size-4" /> اتصل بنا</a>
    </div>
</div>
@endsection