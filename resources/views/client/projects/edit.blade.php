@extends('layouts.app')
@section('title', 'تعديل المشروع')

@section('content')
<div class="mx-auto max-w-3xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">تعديل المشروع</h1>
    @if ($project->status === 'rejected')
        <div class="mt-4 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold">سبب الرفض</p>
            <p class="mt-1">{{ $project->rejection_reason }}</p>
        </div>
    @endif
    <div class="mt-6">@include('client.projects._form')</div>
</div>
@endsection
