@extends('layouts.app')
@section('title', 'إضافة مشروع')

@section('content')
<div class="mx-auto max-w-3xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">إضافة مشروع جديد</h1>
    <p class="mt-2 text-sm text-ink-500">الإدارة هتراجع المشروع قبل ما يظهر للمستقلين.</p>
    <div class="mt-6">@include('client.projects._form')</div>
</div>
@endsection
