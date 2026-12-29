@extends('layouts.app')

@section('title', 'الأسئلة الشائعة — '.config('shagalni.name'))

@section('content')
    @php
        $groups = [
            [
                'name' => 'عام والحساب',
                'items' => [
                    ['q' => 'هل يمكنني العمل كعميل ومستقل بنفس الحساب؟', 'a' => 'نعم، حساب واحد يتيح لك التبديل بين دور العميل ودور المستقل من الإعدادات في أي وقت مع الاحتفاظ بجميع مشاريعك وعروضك ورصيدك.'],
                    ['q' => 'هل يوجد معرض أعمال أو خدمات جاهزة؟', 'a' => 'لا، منصة شغلني مخصصة بالكامل لنظام المشاريع والعروض والصفقات فقط لضمان التركيز والجودة.'],
                ],
            ],
            [
                'name' => 'الدفع والضمان المالي',
                'items' => [
                    ['q' => 'هل تقوم المنصة بحفظ بيانات البطاقة البنكية؟', 'a' => 'لا إطلاقًا. يتم الدفع عبر صفحات Paymob أو PayPal المستضافة والآمنة فقط، ولا تمر بيانات بطاقتك بخوادمنا مطلقًا.'],
                    ['q' => 'متى يُقبل عرض المستقل فعليًا؟', 'a' => 'لا يُقبل أي عرض إلا بعد إتمام الدفع وتأكيده من الخادم عبر توقيع البوابة الرسمي (Webhook/Capture).'],
                    ['q' => 'ماذا يحدث إذا تم إلغاء الصفقة؟', 'a' => 'عند طلب أحد الطرفين الإلغاء وموافقة الطرف الآخر، تُغلق الصفقة ويعود كامل المبلغ المدفوع إلى رصيد العميل داخل محفظة المنصة فورًا.'],
                ],
            ],
            [
                'name' => 'الأرباح والسحب',
                'items' => [
                    ['q' => 'ما هي نسبة خدمة المنصة؟', 'a' => 'النسبة الحالية هي '.$commissionPercent.'% فقط تُخصم من صافي الصفقة عند الاكتمال، وتُعرض بوضوح قبل إرسال العرض.'],
                    ['q' => 'متى تصبح الأرباح قابلة للسحب؟', 'a' => 'بعد تأكيد العميل استلام العمل تدخل الأرباح الرصيد المعلّق، ثم تتحوّل تلقائيًا إلى قابل للسحب بعد '.$holdDays.' يوم عمل (دون احتساب الجمعة والسبت).'],
                    ['q' => 'لماذا قد يُعلّق السحب مؤقتًا؟', 'a' => 'لحمايتك، يُمنع السحب لمدة 72 ساعة بعد تغيير كلمة المرور أو البريد الإلكتروني أو بيانات حساب الاستلام، ويُطلب توثيق الهوية قبل أول سحب.'],
                ],
            ],
        ];
    @endphp
    <section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8 space-y-8" x-data="{ query: '' }">
        <div class="text-center space-y-3">
            <h1 class="text-3xl font-bold">الأسئلة الشائعة</h1>
            <p class="text-sm text-[var(--shg-muted)]">ابحث فورًا عن إجابة سؤالك حول الدفع، الضمان، العروض، والسحب.</p>
            <input type="search" x-model="query" placeholder="ابحث في الأسئلة... مثال: سحب، Paymob، إلغاء" class="shg-input max-w-md mx-auto">
        </div>

        <div class="space-y-8">
            @foreach ($groups as $group)
                <div class="space-y-3">
                    <h2 class="text-lg font-bold" style="color: var(--shg-primary);">{{ $group['name'] }}</h2>
                    @foreach ($group['items'] as $item)
                        <div x-show="!query || @js($item['q'].' '.$item['a']).includes(query.trim())" x-data="{ open: false }" class="shg-card overflow-hidden">
                            <button type="button" @click="open = !open" class="w-full px-5 py-4 text-right font-semibold text-sm flex items-center justify-between gap-3 cursor-pointer">
                                <span>{{ $item['q'] }}</span>
                                <span x-text="open ? '−' : '+'" class="text-emerald-300 text-lg"></span>
                            </button>
                            <div x-show="open" x-cloak class="border-t border-[var(--shg-border)] px-5 py-4 text-sm text-[var(--shg-muted)] leading-relaxed">
                                {{ $item['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endsection
