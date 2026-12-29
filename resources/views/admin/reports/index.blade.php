@extends('layouts.app')

@section('title', 'البلاغات والدردشات — لوحة الإدارة')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <h1 class="text-2xl font-bold">البلاغات والمحادثات</h1>
        @include('admin._nav')

        <div class="space-y-4">
            @forelse ($reports as $report)
                <div class="shg-card p-6 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-bold">{{ $report->reason->label() }} — <span class="text-sm font-normal text-[var(--shg-muted)]">{{ $report->reporter->name }}</span></p>
                            <p class="text-xs text-[var(--shg-muted)]">الصفقة: {{ $report->conversation->deal->project->title }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :tone="$report->status->tone()" :label="$report->status->label()" />
                            <a href="{{ route('messages.show', $report->conversation) }}" class="shg-btn-ghost rounded-lg px-3 py-1.5 text-xs">فتح المحادثة</a>
                        </div>
                    </div>
                    <p class="text-sm wrap-anywhere">{{ $report->details }}</p>
                    @if ($report->message)
                        <p class="rounded-lg bg-[var(--shg-bg)] border border-[var(--shg-border)] p-3 text-xs text-amber-200 wrap-anywhere">الرسالة المبلَّغ عنها: {{ $report->message->body }}</p>
                    @endif
                    <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="flex flex-col gap-2 sm:flex-row border-t border-[var(--shg-border)] pt-3">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="shg-input sm:w-44 text-xs">
                            @foreach (\App\Enums\ReportStatus::cases() as $rs)
                                <option value="{{ $rs->value }}" @selected($report->status === $rs)>{{ $rs->label() }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="admin_note" value="{{ $report->admin_note }}" placeholder="ملاحظة إدارية..." class="shg-input flex-1 text-xs">
                        <button type="submit" class="shg-btn-primary rounded-xl px-4 py-2 text-xs cursor-pointer">حفظ</button>
                    </form>
                </div>
            @empty
                <x-empty-state title="لا توجد بلاغات" />
            @endforelse
        </div>
        {{ $reports->links() }}
    </section>
@endsection
