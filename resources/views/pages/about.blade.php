@extends('layouts.app')
@section('title', 'من نحن')

@section('content')
<x-page-header icon="users" title="من نحن" subtitle="{{ config('app.name') }} مكان واحد بيجمع صاحب المشروع بالمستقل المناسب، من غير تعقيد ولا ضجيج." />

<div class="mx-auto max-w-6xl px-4 py-16">
    <div class="grid items-start gap-12 lg:grid-cols-2">
        <div>
            <h2 class="font-display text-3xl font-bold">فكرتنا</h2>
            <p class="mt-4 leading-9 text-ink-700">
                لقينا إن أصحاب المشاريع بيضيّعوا وقت في دوّر على حد يتثق فيه، والمستقلين الشاطرين بيتوهوا وسط مشاريع مش واضحة. فبنينا منصة بسيطة: العميل ينشر، الإدارة تراجع، والمستقل يقدّم عرض واضح بسعر ومدة.
            </p>
            <p class="mt-4 leading-9 text-ink-700">
                المراجعة قبل النشر مش شكليات. بنتأكد إن كل مشروع مفهوم ومحترم، علشان وقت المستقل وفلوس العميل ميضيعوش.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('how-it-works') }}" class="btn btn-primary"><x-icon name="sparkles" class="size-4" /> كيف تعمل المنصة</a>
                <a href="{{ route('contact') }}" class="btn btn-outline"><x-icon name="mail" class="size-4" /> تواصل معانا</a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['shield-check', 'مراجعة قبل النشر', 'كل مشروع بيعدّي على الإدارة وبعدها يظهر.'],
                ['eye', 'وضوح', 'سعر ومدة وخطة تنفيذ في كل عرض.'],
                ['handshake', 'احترام الطرفين', 'قواعد ثابتة للعميل والمستقل.'],
                ['zap', 'بساطة', 'من النشر للتنفيذ بدون خطوات زيادة.'],
            ] as [$icon, $title, $text])
                <div class="panel card-hover p-5">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-lapis-600 text-white"><x-icon :name="$icon" class="size-5" /></span>
                    <h3 class="mt-4 font-bold">{{ $title }}</h3>
                    <p class="mt-1.5 text-sm leading-7 text-ink-500">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection