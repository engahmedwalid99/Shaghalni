<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{ config('shagalni.name') }}</title>
</head>
<body style="margin:0;padding:24px;background:#080c0a;font-family:'Segoe UI',Tahoma,Arial,sans-serif;color:#eef5f1;direction:rtl;text-align:right;">
    <div style="max-width:560px;margin:0 auto;background:#101714;border:1px solid #22312a;border-radius:16px;padding:32px;">
        <div style="margin-bottom:24px;font-size:20px;font-weight:bold;color:#10b981;">
            {{ config('shagalni.name') }} — {{ config('shagalni.tagline') }}
        </div>
        @yield('body')
        <div style="margin-top:32px;padding-top:16px;border-top:1px solid #22312a;font-size:12px;color:#93a89c;">
            هذه رسالة آلية من منصة {{ config('shagalni.name') }}. إن لم تطلب هذا الإجراء يمكنك تجاهل الرسالة بأمان.
        </div>
    </div>
</body>
</html>
