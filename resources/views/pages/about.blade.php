@extends('layouts.app')

@section('title', 'من نحن — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8 space-y-8">
        <div class="space-y-3">
            <h1 class="text-3xl sm:text-4xl font-bold">عن منصة {{ config('shagalni.name') }}</h1>
            <p class="text-lg text-[var(--shg-muted)] leading-relaxed">{{ config('shagalni.tagline') }} — بنينا شغلني لتكون بيئة عمل حر عربية حديثة، سريعة، وآمنة ماليًا تركز على جوهر العمل الحقيقي: مشاريع واضحة، وعروض عادلة، وصفقات محمية.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="shg-card p-6 space-y-2">
                <h2 class="font-bold text-emerald-300">التركيز</h2>
                <p class="text-sm text-[var(--shg-muted)] leading-relaxed">لا خدمات مبعثرة ولا ضوضاء: كل مشروع يخضع لمراجعة جودة قبل نشره لاستقطاب مستقلين جادين.</p>
            </div>
            <div class="shg-card p-6 space-y-2">
                <h2 class="font-bold text-emerald-300">الضمان المالي</h2>
                <p class="text-sm text-[var(--shg-muted)] leading-relaxed">سجل مالي Append-Only، وتأكيد دفع خادمي، وقواعد واضحة تحفظ حق الطرفين حتى التسليم النهائي.</p>
            </div>
            <div class="shg-card p-6 space-y-2">
                <h2 class="font-bold text-emerald-300">السرعة والخصوصية</h2>
                <p class="text-sm text-[var(--shg-muted)] leading-relaxed">هندسة خفيفة وسريعة مع تشفير البيانات الحساسة وعدم تخزين أي بيانات بطاقات بنكية.</p>
            </div>
        </div>
    </section>
@endsection
