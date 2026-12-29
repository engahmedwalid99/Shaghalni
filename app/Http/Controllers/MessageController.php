<?php

namespace App\Http\Controllers;

use App\Actions\Chat\SendMessageAction;
use App\Enums\ReportReason;
use App\Http\Requests\ReportRequest;
use App\Http\Requests\SendMessageRequest;
use App\Models\Conversation;
use App\Models\MediaAsset;
use App\Models\Message;
use App\Models\Report;
use App\Services\AuditLogger;
use App\Services\MediaStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->where(function ($q) use ($user): void {
                $q->where('client_id', $user->id)
                    ->orWhere('freelancer_id', $user->id);
            })
            ->with([
                'deal:id,project_id,status,gross_amount_cents,pending_action',
                'deal.project:id,title',
                'client:id,name,avatar_path,is_verified',
                'freelancer:id,name,avatar_path,is_verified',
                'lastMessage:id,conversation_id,body,type,created_at',
            ])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->cursorPaginate(20);

        return view('messages.index', compact('conversations', 'user'));
    }

    public function show(
        Request $request,
        Conversation $conversation,
        SendMessageAction $sendAction,
        MediaStorageService $mediaStorage,
    ): View {
        Gate::authorize('view', $conversation);

        $user = $request->user();
        $conversation->load([
            'deal.project:id,title,slug',
            'deal.reviews',
            'client:id,name,avatar_path,is_verified',
            'freelancer:id,name,avatar_path,is_verified',
        ]);

        if ($conversation->involvesUser($user)) {
            $sendAction->markRead($conversation, $user);
        }

        $pageSize = (int) config('shagalni.chat.history_page_size', 30);
        $messages = $conversation->messages()
            ->with(['sender:id,name', 'attachment'])
            ->orderByDesc('id')
            ->limit($pageSize)
            ->get()
            ->reverse()
            ->values();

        $serializedMessages = $messages->map(fn (Message $m): array => $this->serializeMessage($m, $mediaStorage))->all();
        $hasMore = $conversation->messages()->count() > $messages->count();
        $reportReasons = ReportReason::cases();

        return view('messages.show', [
            'conversation' => $conversation,
            'deal' => $conversation->deal,
            'user' => $user,
            'initialMessages' => $serializedMessages,
            'hasMore' => $hasMore,
            'reportReasons' => $reportReasons,
            'hasReviewed' => $conversation->deal->reviews->contains('reviewer_id', $user->id),
        ]);
    }

    public function history(
        Request $request,
        Conversation $conversation,
        MediaStorageService $mediaStorage,
    ): JsonResponse {
        Gate::authorize('view', $conversation);

        $afterId = $request->integer('after');
        $beforeId = $request->integer('before');
        $pageSize = (int) config('shagalni.chat.history_page_size', 30);

        $query = $conversation->messages()->with(['sender:id,name', 'attachment']);

        if ($afterId > 0) {
            $messages = $query->where('id', '>', $afterId)->orderBy('id')->limit(100)->get();

            return response()->json([
                'messages' => $messages->map(fn (Message $m): array => $this->serializeMessage($m, $mediaStorage))->all(),
                'has_more' => false,
            ]);
        }

        if ($beforeId > 0) {
            $query->where('id', '<', $beforeId);
        }

        $messages = $query->orderByDesc('id')->limit($pageSize + 1)->get();
        $hasMore = $messages->count() > $pageSize;
        $sliced = $messages->take($pageSize)->reverse()->values();

        return response()->json([
            'messages' => $sliced->map(fn (Message $m): array => $this->serializeMessage($m, $mediaStorage))->all(),
            'has_more' => $hasMore,
        ]);
    }

    public function store(
        SendMessageRequest $request,
        Conversation $conversation,
        SendMessageAction $sendAction,
        MediaStorageService $mediaStorage,
    ): JsonResponse|RedirectResponse {
        Gate::authorize('send', $conversation);

        $attachment = null;
        $attachmentId = $request->validated('attachment_id');

        if ($attachmentId) {
            $attachment = MediaAsset::query()
                ->whereKey($attachmentId)
                ->where('owner_id', $request->user()->id)
                ->firstOrFail();
        }

        $message = $sendAction->execute(
            $conversation,
            $request->user(),
            $request->validated('body'),
            $attachment,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->serializeMessage($message, $mediaStorage),
            ], 201);
        }

        return back();
    }

    public function markRead(Request $request, Conversation $conversation, SendMessageAction $sendAction): JsonResponse
    {
        Gate::authorize('view', $conversation);

        $lastReadId = $conversation->involvesUser($request->user())
            ? $sendAction->markRead($conversation, $request->user())
            : 0;

        return response()->json(['last_read_message_id' => $lastReadId]);
    }

    public function report(ReportRequest $request, Conversation $conversation, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('report', $conversation);

        $messageId = $request->validated('message_id');

        if ($messageId !== null) {
            $valid = Message::query()
                ->whereKey($messageId)
                ->where('conversation_id', $conversation->id)
                ->exists();
            abort_unless($valid, 422);
        }

        $report = Report::query()->create([
            'reporter_id' => $request->user()->id,
            'conversation_id' => $conversation->id,
            'message_id' => $messageId,
            'reason' => $request->validated('reason'),
            'details' => $request->validated('details'),
        ]);

        $audit->log('report.created', $request->user(), $report, [
            'conversation_id' => $conversation->id,
            'reason' => $request->validated('reason'),
        ]);

        return back()->with('status', 'تم إرسال البلاغ للإدارة وسيتولى فريق الدعم مراجعته.');
    }

    private function serializeMessage(Message $message, MediaStorageService $mediaStorage): array
    {
        return [
            'id' => $message->id,
            'conversation_id' => $message->conversation_id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender?->name,
            'type' => $message->type->value,
            'body' => $message->body,
            'system_event' => $message->system_event,
            'attachment' => $message->attachment ? [
                'id' => $message->attachment->id,
                'name' => $message->attachment->original_name,
                'mime' => $message->attachment->detected_mime ?? $message->attachment->declared_mime,
                'size' => $message->attachment->size_bytes,
                'url' => $mediaStorage->createTemporaryViewUrl($message->attachment),
            ] : null,
            'delivered_at' => $message->delivered_at?->toIso8601String(),
            'read_at' => $message->read_at?->toIso8601String(),
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }
}
