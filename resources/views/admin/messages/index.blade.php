@extends('layouts.app')
@section('title', 'رسائل التواصل')

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-10">
    <h1 class="font-display text-3xl font-bold">رسائل التواصل</h1>

    @if ($messages->isEmpty())
        <div class="panel mt-6 px-6 py-14 text-center">
            <x-icon name="inbox" class="mx-auto size-10 text-ink-300" />
            <p class="mt-3 text-sm text-ink-500">مفيش رسائل لسه.</p>
        </div>
    @else
        <div class="mt-6 space-y-3">
            @foreach ($messages as $message)
                <details class="panel group">
                    <summary class="flex cursor-pointer items-center justify-between gap-4 p-4">
                        <div class="min-w-0">
                            <p class="truncate font-bold">{{ $message->subject }}</p>
                            <p class="truncate text-xs text-ink-500">{{ $message->name }} · {{ $message->email }} · {{ $message->created_at->diffForHumans() }}</p>
                        </div>
                        <x-icon name="chevron-down" class="size-5 shrink-0 text-ink-500 transition group-open:rotate-180" />
                    </summary>
                    <div class="border-t border-ink-100 p-4">
                        <p class="whitespace-pre-line text-sm leading-7 text-ink-700">{{ $message->message }}</p>
                        <div class="mt-4 flex gap-2">
                            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('رد: '.$message->subject) }}" class="btn btn-primary btn-sm"><x-icon name="mail" class="size-4" /> رد بالإيميل</a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('تمسح الرسالة؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm border border-red-200 text-red-700 hover:bg-red-50"><x-icon name="trash-2" class="size-4" /> مسح</button>
                            </form>
                        </div>
                    </div>
                </details>
            @endforeach
        </div>
        <div class="mt-6">{{ $messages->links() }}</div>
    @endif
</div>
@endsection