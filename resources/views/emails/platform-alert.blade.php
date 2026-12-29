@extends('emails.layout')

@section('body')
    <h1 style="margin:0 0 12px;font-size:20px;color:#eef5f1;">{{ $alertTitle }}</h1>
    <p style="margin:0 0 20px;font-size:15px;line-height:1.8;color:#cbd5e1;">
        {{ $alertBody }}
    </p>
    @if ($actionUrl && $actionLabel)
        <p style="margin:24px 0;">
            <a href="{{ $actionUrl }}" style="display:inline-block;background:#10b981;color:#04130d;text-decoration:none;font-weight:bold;padding:12px 24px;border-radius:10px;">
                {{ $actionLabel }}
            </a>
        </p>
    @endif
@endsection
