@extends('layouts.app')

@section('title', 'طلبات السحب — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-bold">مراجعة طلبات السحب</h1>
        @include('admin._nav')

        <div class="flex flex-wrap gap-2 text-xs">
            @foreach (['pending_review' => 'قيد المراجعة', 'approved' => 'تمت الموافقة', 'transferred' => 'تم التحويل', 'rejected' => 'مرفوض', 'all' => 'الكل'] as $key => $label)
                <a href="{{ route('admin.withdrawals.index', ['status' => $key]) }}" class="rounded-full px-3.5 py-1.5 border {{ $status === $key ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200' : 'border-[var(--shg-border)] text-[var(--shg-muted)]' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="space-y-3">
            @forelse ($withdrawals as $wd)
                <div class="shg-card p-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-bold">{{ $wd->user->name }} — <span class="text-emerald-300">{{ $wd->formattedAmount() }}</span> @if ($wd->requires_enhanced_review)<x-status-badge tone="rose" label="مراجعة مشددة" />@endif</p>
                        <p class="text-xs text-[var(--shg-muted)]" dir="ltr">{{ $wd->reference }} · {{ $wd->method->label() }} · {{ $wd->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-status-badge :tone="$wd->status->tone()" :label="$wd->status->label()" />
                        <a href="{{ route('admin.withdrawals.show', $wd) }}" class="shg-btn-ghost rounded-xl px-4 py-2 text-xs">فحص الحساب الكامل</a>
                    </div>
                </div>
            @empty
                <x-empty-state title="لا توجد طلبات سحب في هذه القائمة" />
            @endforelse
        </div>
        {{ $withdrawals->links() }}
    </section>
@endsection
