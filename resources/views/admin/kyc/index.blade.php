@extends('layouts.app')

@section('title', 'توثيق الهوية — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-bold">مراجعة طلبات توثيق الهوية (KYC)</h1>
        @include('admin._nav')

        <div class="flex flex-wrap gap-2 text-xs">
            @foreach (['pending' => 'قيد المراجعة', 'approved' => 'مقبول', 'rejected' => 'مرفوض', 'all' => 'الكل'] as $key => $label)
                <a href="{{ route('admin.kyc.index', ['status' => $key]) }}" class="rounded-full px-3.5 py-1.5 border {{ $status === $key ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200' : 'border-[var(--shg-border)] text-[var(--shg-muted)]' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="space-y-3">
            @forelse ($requests as $item)
                <div class="shg-card p-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-bold">{{ $item->user->name }} <span class="text-xs text-[var(--shg-muted)]">({{ $item->user->email }})</span></p>
                        <p class="text-xs text-[var(--shg-muted)]">{{ $item->user->role->label() }} · {{ $item->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-status-badge :tone="$item->status->tone()" :label="$item->status->label()" />
                        <a href="{{ route('admin.kyc.show', $item) }}" class="shg-btn-ghost rounded-xl px-4 py-2 text-xs">معاينة الصور الخاصة</a>
                    </div>
                </div>
            @empty
                <x-empty-state title="لا توجد طلبات توثيق في هذه القائمة" />
            @endforelse
        </div>
        {{ $requests->links() }}
    </section>
@endsection
