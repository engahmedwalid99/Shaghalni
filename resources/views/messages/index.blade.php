@extends('layouts.app')

@section('title', 'الرسائل — '.config('shagalni.name'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">المحادثات والصفقات</h1>
            <p class="text-sm text-[var(--shg-muted)] mt-1">تُفتح محادثة خاصة تلقائيًا لكل صفقة بعد تأكيد الدفع.</p>
        </div>

        @if ($conversations->isEmpty())
            <x-empty-state title="لا توجد محادثات بعد" description="عند قبول عرض وإتمام الدفع ستظهر محادثة الصفقة هنا فورًا." :actionUrl="route('projects.index')" actionLabel="تصفّح المشاريع" />
        @else
            <div class="space-y-3">
                @foreach ($conversations as $conv)
                    @php
                        $other = $conv->otherParticipantFor($user);
                        $unread = $conv->unreadCountFor($user);
                    @endphp
                    <a href="{{ route('messages.show', $conv) }}" class="shg-card p-5 flex items-center gap-4 hover:border-emerald-500/60 transition">
                        <x-avatar :user="$other" size="md" />
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-bold text-base wrap-anywhere">{{ $conv->deal->project->title }}</h2>
                                <x-status-badge :tone="$conv->deal->status->tone()" :label="$conv->deal->status->label()" />
                                @if ($conv->deal->pending_action)
                                    <x-status-badge tone="amber" :label="$conv->deal->pending_action->label()" />
                                @endif
                            </div>
                            <p class="text-xs text-[var(--shg-muted)] truncate">
                                {{ $other?->name }} — {{ $conv->lastMessage?->body ?? 'لا توجد رسائل بعد.' }}
                            </p>
                        </div>
                        <div class="text-left shrink-0 space-y-1">
                            <p class="text-xs text-[var(--shg-muted)]">{{ $conv->last_message_at?->diffForHumans() }}</p>
                            @if ($unread > 0)
                                <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-emerald-500 px-2 text-xs font-bold text-[#04130d]">{{ $unread }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-6">{{ $conversations->links() }}</div>
        @endif
    </section>
@endsection
