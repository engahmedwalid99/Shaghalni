@extends('layouts.app')

@section('title', 'كيف تعمل '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <h1 class="text-3xl sm:text-4xl font-bold">كيف تعمل منصة {{ config('shagalni.name') }}؟</h1>
            <p class="text-[var(--shg-muted)] leading-relaxed">نظام مشاريع صافٍ ومباشر بدون تشتيت: لا خدمات ولا معارض أعمال، بل مشروع واضح وعروض شفافة وصفقة محمية ماليًا من البداية حتى التسليم.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="shg-card p-7 space-y-4">
                <h2 class="text-xl font-bold" style="color: var(--shg-primary);">رحلة العميل (صاحب المشروع)</h2>
                <ol class="space-y-3 text-sm leading-relaxed text-[#dce8e1] list-decimal list-inside">
                    <li><strong>انشر مشروعك مجانًا:</strong> صف المطلوب وحدّد الميزانية بالدولار والمدة ومستوى الخبرة والمهارات المطلوبة.</li>
                    <li><strong>مراجعة الجودة:</strong> يراجع فريقنا المشروع سريعًا للتأكد من وضوح النطاق قبل ظهوره للمستقلين.</li>
                    <li><strong>قارن العروض:</strong> استلم عروضًا مفصّلة بالسعر والمدة وخطة التنفيذ، ويمكنك رفض أي عرض أو قبوله لاحقًا ما دام المشروع مفتوحًا.</li>
                    <li><strong>اقبل العرض بالدفع الآمن:</strong> عبر Paymob محليًا أو PayPal دوليًا أو رصيد محفظتك. لا يُقبل أي عرض إلا بعد تأكيد الدفع من الخادم.</li>
                    <li><strong>تابع داخل محادثة الصفقة:</strong> تواصل لحظيًا وتبادل الملفات، وعند استلام العمل اضغط «تأكيد الاستلام» أو اطلب تعديلات.</li>
                </ol>
            </div>

            <div class="shg-card p-7 space-y-4">
                <h2 class="text-xl font-bold" style="color: var(--shg-primary);">رحلة المستقل (مقدّم الخدمة)</h2>
                <ol class="space-y-3 text-sm leading-relaxed text-[#dce8e1] list-decimal list-inside">
                    <li><strong>جهّز ملفك المهني:</strong> أضف مسماك الوظيفي ونبذتك وسعرك ومهاراتك، ووثّق هويتك للحصول على شارة «موثّق».</li>
                    <li><strong>قدّم عروضك مجانًا:</strong> يظهر لك أمام عينيك «نسبة الخدمة ({{ $commissionPercent }}%)» و«صافي ما ستستلمه» قبل إرسال كل عرض.</li>
                    <li><strong>نفّذ بثقة بعد الاحتجاز:</strong> لا يبدأ التنفيذ إلا بعد احتجاز قيمة الصفقة فعليًا لدى المنصة.</li>
                    <li><strong>سلّم العمل داخل الصفقة:</strong> أرسل طلب «تسليم العمل» ليراجعه العميل ويؤكد الاستلام.</li>
                    <li><strong>استلم أرباحك:</strong> تدخل المستحقات فور التأكيد في الرصيد المعلّق وتصبح قابلة للسحب بعد {{ $holdDays }} يوم عمل (دون احتساب الجمعة والسبت).</li>
                </ol>
            </div>
        </div>
    </section>
@endsection
