@extends('layouts.app')

@section('title', 'الضمان وحل النزاعات — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8 space-y-8">
        <div class="space-y-3">
            <h1 class="text-3xl sm:text-4xl font-bold">قواعد الضمان المالي (Escrow) وحل النزاعات</h1>
            <p class="text-[var(--shg-muted)] leading-relaxed">تحمي {{ config('shagalni.name') }} أموال العملاء وحقوق المستقلين عبر احتجاز قيمة الصفقة بالكامل داخل المنصة حتى يكتمل التسليم بالتراضي.</p>
        </div>

        <div class="shg-card p-6 sm:p-8 space-y-6 text-sm leading-8 text-[#dce8e1]">
            <div class="space-y-2">
                <h2 class="text-lg font-bold text-emerald-300">أولًا: حماية العميل</h2>
                <ul class="list-disc list-inside space-y-1 text-[var(--shg-muted)]">
                    <li>لا يُحوَّل المبلغ للمستقل قبل ضغطك على «تأكيد استلام العمل».</li>
                    <li>يمكنك طلب تعديلات بعد تسليم العمل وتبقى الصفقة نشطة حتى استيفاء المتفق عليه.</li>
                    <li>عند الإلغاء المتفق عليه يعود كامل المبلغ فورًا إلى محفظتك داخل المنصة.</li>
                </ul>
            </div>

            <div class="space-y-2">
                <h2 class="text-lg font-bold text-emerald-300">ثانيًا: حماية المستقل</h2>
                <ul class="list-disc list-inside space-y-1 text-[var(--shg-muted)]">
                    <li>لا تُفتح الصفقة ولا يبدأ التنفيذ إلا بعد تأكيد الخادم لحجز المبلغ ماليًا.</li>
                    <li>لا يستطيع العميل إلغاء الصفقة من طرف واحد؛ بل يتطلب الإلغاء موافقتك.</li>
                    <li>تدخل أرباحك الصافية الرصيد المعلّق فور التأكيد وتتحوّل تلقائيًا للسحب بعد {{ $holdDays }} يوم عمل (دون احتساب الجمعة والسبت).</li>
                </ul>
            </div>

            <div class="space-y-2">
                <h2 class="text-lg font-bold text-emerald-300">ثالثًا: حظر التعامل خارج المنصة</h2>
                <p class="text-[var(--shg-muted)]">يُمنع مشاركة أرقام الهواتف أو البريد أو حسابات التواصل الاجتماعي أو طلب الدفع خارج المنصة في العروض أو المحادثات. أي تعامل خارج {{ config('shagalni.name') }} يُفقد الطرفين حماية الضمان ويعرّض الحساب للتحذير أو الإيقاف.</p>
            </div>

            <div class="space-y-2">
                <h2 class="text-lg font-bold text-emerald-300">رابعًا: الإبلاغ وحل النزاعات والأمان المالي</h2>
                <p class="text-[var(--shg-muted)]">في حال حدوث خلاف، يمكن لأي طرف تقديم بلاغ من داخل محادثة الصفقة مع تحديد الرسالة والتفاصيل، ليقوم فريق الإدارة بمراجعة سجل المحادثة والاتفاق واتخاذ قرار عادل. كما يُعلَّق السحب لمدة {{ $cooldownHours }} ساعة بعد أي تغيير حساس في كلمة المرور أو البريد أو بيانات حساب السحب.</p>
            </div>
        </div>
    </section>
@endsection
