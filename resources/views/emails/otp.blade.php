@extends('emails.layout')

@section('body')
    <h1 style="margin:0 0 12px;font-size:20px;color:#eef5f1;">{{ $purposeLabel }}</h1>
    <p style="margin:0 0 20px;font-size:15px;line-height:1.7;color:#93a89c;">
        استخدم رمز التحقق التالي لإكمال العملية. الرمز صالح لمدة {{ $expiryMinutes }} دقائق فقط ولا يُسمح بمشاركته مع أي شخص.
    </p>
    <div style="background:#080c0a;border:1px solid #10b981;border-radius:12px;padding:18px;text-align:center;font-size:32px;letter-spacing:10px;font-weight:bold;color:#10b981;direction:ltr;">
        {{ $code }}
    </div>
@endsection
