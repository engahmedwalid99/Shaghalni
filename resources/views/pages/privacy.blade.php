@extends('layouts.app')

@section('title', 'سياسة الخصوصية — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-3xl font-bold">سياسة الخصوصية</h1>
        <div class="shg-card p-6 sm:p-8 space-y-5 text-sm leading-8 text-[var(--shg-muted)]">
            <h2 class="text-base font-bold text-[var(--shg-text)]">1. البيانات التي نجمعها</h2>
            <p>نجمع فقط البيانات اللازمة لتشغيل حسابك والصفقات، مثل الاسم والبريد الإلكتروني ومعلومات الملف المهني، وبيانات توثيق الهوية عند طلب التوثيق، وسجلات الجلسات لحماية حسابك.</p>
            <h2 class="text-base font-bold text-[var(--shg-text)]">2. بيانات الدفع والبطاقات</h2>
            <p>لا نجمع ولا نخزن أرقام البطاقات البنكية أو رموز CVV مطلقًا؛ تتم جميع المدفوعات عبر بوابات Paymob وPayPal المستضافة والمتوافقة مع معايير PCI. كما تُشفَّر بيانات حساب السحب في قاعدة البيانات.</p>
            <h2 class="text-base font-bold text-[var(--shg-text)]">3. وثائق الهوية (KYC)</h2>
            <p>تُحفظ صور توثيق الهوية في وحدة تخزين خاصة ومشفّرة، ولا يطّلع عليها إلا صاحب الطلب والمشرف المختص عبر روابط موقّتة قصيرة العمر مع سجل تدقيق لكل مشاهدة، وتُزال بيانات EXIF من الصور قبل الحفظ وتُحذف بعد انتهاء مدة الاحتفاظ القانونية.</p>
            <h2 class="text-base font-bold text-[var(--shg-text)]">4. ملفات تعريف الارتباط والأمان</h2>
            <p>نستخدم كوكيز جلسة آمنة (`HttpOnly`, `SameSite`, `Secure` في الإنتاج) لإبقاء جلستك محمية دون تتبّع إعلاني خارجي.</p>
        </div>
    </section>
@endsection
