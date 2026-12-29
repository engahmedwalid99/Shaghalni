@extends('emails.layout')

@section('body')
    <h1 style="margin:0 0 12px;font-size:20px;color:#eef5f1;">إعادة تعيين كلمة المرور</h1>
    <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#93a89c;">
        تلقّينا طلبًا لإعادة تعيين كلمة المرور الخاصة بحسابك في {{ config('shagalni.name') }}. الرابط التالي صالح لمدة {{ $expiryMinutes }} دقيقة فقط.
    </p>
    <p style="margin:24px 0;">
        <a href="{{ $resetUrl }}" style="display:inline-block;background:#10b981;color:#04130d;text-decoration:none;font-weight:bold;padding:12px 24px;border-radius:10px;">
            إعادة تعيين كلمة المرور
        </a>
    </p>
    <p style="margin:0;font-size:13px;color:#93a89c;">
        ملاحظة أمنية: عند تغيير كلمة المرور سيتم تسجيل الخروج من جميع الأجهزة وتفعيل حماية مؤقتة للسحب لمدة 72 ساعة.
    </p>
@endsection
