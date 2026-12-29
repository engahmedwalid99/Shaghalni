<?php

namespace App\Actions\Deals;

use App\Actions\Wallet\EnsureWalletAction;
use App\Enums\DealPendingAction;
use App\Enums\DealStatus;
use App\Enums\LedgerDirection;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\Enums\MessageType;
use App\Enums\ProjectStatus;
use App\Events\DealStateUpdated;
use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\LedgerEntry;
use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\BusinessDayCalculator;
use App\Services\CacheInvalidator;
use App\Services\Notifier;
use App\Services\SettingsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class ManageDealAction
{
    public function __construct(
        private readonly EnsureWalletAction $wallets,
        private readonly BusinessDayCalculator $businessDays,
        private readonly SettingsService $settings,
        private readonly AuditLogger $audit,
        private readonly CacheInvalidator $cache,
        private readonly Notifier $notifier,
    ) {}

    public function requestDelivery(Deal $deal, User $freelancer, ?string $note = null): Deal
    {
        return DB::transaction(function () use ($deal, $freelancer, $note): Deal {
            $locked = Deal::query()->whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if ($locked->freelancer_id !== $freelancer->id) {
                abort(403);
            }

            if ($locked->status !== DealStatus::Active) {
                throw ValidationException::withMessages(['deal' => 'لا يمكن تسليم صفقة غير نشطة.']);
            }

            if ($locked->pending_action !== null) {
                throw ValidationException::withMessages(['deal' => 'يوجد طلب معلّق حاليًا في هذه الصفقة.']);
            }

            $locked->update([
                'pending_action' => DealPendingAction::Delivery,
                'pending_by' => $freelancer->id,
                'pending_at' => now(),
                'pending_note' => $note ? mb_substr(trim($note), 0, 1000) : null,
            ]);

            $this->postSystemMessage(
                $locked,
                'delivery_requested',
                'قام المستقل بإرسال طلب تسليم العمل بانتظار تأكيد العميل.',
            );

            $this->audit->log('deal.delivery_requested', $freelancer, $locked);
            $this->broadcastDealState($locked);

            $this->notifier->notify(
                user: $locked->client,
                category: 'deal_delivery',
                title: 'طلب تسليم عمل جديد',
                body: "قام {$freelancer->name} بتسليم العمل. يرجى المراجعة وتأكيد الاستلام أو طلب تعديلات.",
                url: route('messages.show', $locked->conversation),
                sendEmail: true,
            );

            return $locked;
        });
    }

    public function requestRevisions(Deal $deal, User $client, ?string $note = null): Deal
    {
        return DB::transaction(function () use ($deal, $client, $note): Deal {
            $locked = Deal::query()->whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if ($locked->client_id !== $client->id) {
                abort(403);
            }

            if ($locked->status !== DealStatus::Active || $locked->pending_action !== DealPendingAction::Delivery) {
                throw ValidationException::withMessages(['deal' => 'لا يوجد طلب تسليم معلّق.']);
            }

            $locked->update([
                'pending_action' => null,
                'pending_by' => null,
                'pending_at' => null,
                'pending_note' => null,
            ]);

            $detail = $note ? ' الملاحظات: '.mb_substr(trim($note), 0, 500) : '';
            $this->postSystemMessage(
                $locked,
                'revisions_requested',
                'طلب العميل تعديلات على العمل وتبقى الصفقة نشطة.'.$detail,
            );

            $this->audit->log('deal.revisions_requested', $client, $locked);
            $this->broadcastDealState($locked);

            $this->notifier->notify(
                user: $locked->freelancer,
                category: 'deal_delivery',
                title: 'طلب تعديلات على التسليم',
                body: 'أعاد العميل طلب التسليم مع طلب تعديلات.'.$detail,
                url: route('messages.show', $locked->conversation),
                sendEmail: false,
            );

            return $locked;
        });
    }

    public function confirmDelivery(Deal $deal, User $client): Deal
    {
        $holdDays = $this->settings->holdBusinessDays();

        return DB::transaction(function () use ($deal, $client, $holdDays): Deal {
            $locked = Deal::query()->whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if ($locked->client_id !== $client->id) {
                abort(403);
            }

            if ($locked->status !== DealStatus::Active) {
                throw ValidationException::withMessages(['deal' => 'الصفقة ليست نشطة.']);
            }

            $availableAt = $this->businessDays->addBusinessDays(now(), $holdDays);

            $locked->update([
                'status' => DealStatus::Completed,
                'pending_action' => null,
                'pending_by' => null,
                'pending_at' => null,
                'pending_note' => null,
                'completed_at' => now(),
                'earnings_available_at' => $availableAt,
            ]);

            Project::query()->whereKey($locked->project_id)->update([
                'status' => ProjectStatus::Completed,
            ]);

            $freelancer = User::query()->whereKey($locked->freelancer_id)->lockForUpdate()->firstOrFail();
            $freelancerWallet = $this->wallets->lockForUser($freelancer);

            $freelancerWallet->increment('pending_cents', $locked->net_amount_cents);
            $freelancerWallet->increment('total_earned_cents', $locked->net_amount_cents);
            $freelancer->increment('completed_deals_count');
            $client->increment('completed_deals_count');

            LedgerEntry::query()->create([
                'user_id' => $freelancer->id,
                'wallet_id' => $freelancerWallet->id,
                'type' => LedgerType::Earning,
                'direction' => LedgerDirection::Credit,
                'amount_cents' => $locked->net_amount_cents,
                'balance_bucket' => 'pending',
                'status' => LedgerStatus::Pending,
                'reference' => 'DEAL-'.$locked->id,
                'idempotency_key' => 'deal-earning-'.$locked->id,
                'related_type' => Deal::class,
                'related_id' => $locked->id,
                'available_at' => $availableAt,
                'description' => "أرباح معلّقة من الصفقة #{$locked->id} (تُحرَّر بعد {$holdDays} يوم عمل)",
                'created_at' => now(),
            ]);

            $dateText = $availableAt->format('Y-m-d');
            $this->postSystemMessage(
                $locked,
                'delivery_confirmed',
                "أكد العميل استلام العمل واكتملت الصفقة! أُضيفت {$locked->formattedNetAmount()} إلى الرصيد المعلّق للمستقل وتُحرَّر في {$dateText}.",
            );

            $this->audit->log('deal.completed', $client, $locked, [
                'net_amount_cents' => $locked->net_amount_cents,
                'available_at' => $availableAt->toIso8601String(),
            ]);
            $this->cache->invalidateStats();
            $this->broadcastDealState($locked);

            $this->notifier->notify(
                user: $freelancer,
                category: 'earnings',
                title: 'تم تأكيد الاستلام وإضافة أرباح معلّقة',
                body: "أُضيف مبلغ {$locked->formattedNetAmount()} إلى رصيدك المعلّق، وسيصبح قابلًا للسحب بتاريخ {$dateText}.",
                url: route('wallet.index'),
                sendEmail: true,
            );

            return $locked;
        });
    }

    public function requestCancellation(Deal $deal, User $actor, ?string $reason = null): Deal
    {
        return DB::transaction(function () use ($deal, $actor, $reason): Deal {
            $locked = Deal::query()->whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if (! $locked->involvesUser($actor)) {
                abort(403);
            }

            if ($locked->status !== DealStatus::Active) {
                throw ValidationException::withMessages(['deal' => 'لا يمكن طلب إلغاء صفقة غير نشطة.']);
            }

            if ($locked->pending_action !== null) {
                throw ValidationException::withMessages(['deal' => 'يوجد طلب معلّق بالفعل في هذه الصفقة.']);
            }

            $locked->update([
                'pending_action' => DealPendingAction::Cancel,
                'pending_by' => $actor->id,
                'pending_at' => now(),
                'pending_note' => $reason ? mb_substr(trim($reason), 0, 1000) : null,
            ]);

            $this->postSystemMessage(
                $locked,
                'cancel_requested',
                "قدّم {$actor->name} طلبًا لإلغاء الصفقة بانتظار موافقة الطرف الآخر.",
            );

            $this->audit->log('deal.cancel_requested', $actor, $locked);
            $this->broadcastDealState($locked);

            $other = $actor->id === $locked->client_id ? $locked->freelancer : $locked->client;
            $this->notifier->notify(
                user: $other,
                category: 'deal_cancel',
                title: 'طلب إلغاء صفقة',
                body: "قدّم {$actor->name} طلبًا لإلغاء الصفقة. يرجى الرد بالموافقة أو الرفض.",
                url: route('messages.show', $locked->conversation),
                sendEmail: true,
            );

            return $locked;
        });
    }

    public function approveCancellation(Deal $deal, User $actor): Deal
    {
        return DB::transaction(function () use ($deal, $actor): Deal {
            $locked = Deal::query()->whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if (! $locked->involvesUser($actor)) {
                abort(403);
            }

            if ($locked->status !== DealStatus::Active || $locked->pending_action !== DealPendingAction::Cancel) {
                throw ValidationException::withMessages(['deal' => 'لا يوجد طلب إلغاء معلّق.']);
            }

            if ($locked->pending_by === $actor->id) {
                throw ValidationException::withMessages(['deal' => 'لا يمكنك الموافقة على طلبك بنفسك.']);
            }

            $locked->update([
                'status' => DealStatus::Cancelled,
                'pending_action' => null,
                'pending_by' => null,
                'pending_at' => null,
                'pending_note' => null,
                'cancelled_at' => now(),
            ]);

            Project::query()->whereKey($locked->project_id)->update([
                'status' => ProjectStatus::Cancelled,
            ]);

            $client = User::query()->whereKey($locked->client_id)->lockForUpdate()->firstOrFail();
            $clientWallet = $this->wallets->lockForUser($client);
            $clientWallet->increment('available_cents', $locked->gross_amount_cents);

            LedgerEntry::query()->create([
                'user_id' => $client->id,
                'wallet_id' => $clientWallet->id,
                'type' => LedgerType::Refund,
                'direction' => LedgerDirection::Credit,
                'amount_cents' => $locked->gross_amount_cents,
                'balance_bucket' => 'available',
                'status' => LedgerStatus::Posted,
                'reference' => 'DEAL-CANCEL-'.$locked->id,
                'idempotency_key' => 'deal-refund-'.$locked->id,
                'related_type' => Deal::class,
                'related_id' => $locked->id,
                'description' => "استرداد مبلغ الصفقة الملغاة #{$locked->id} إلى المحفظة",
                'created_at' => now(),
            ]);

            $this->postSystemMessage(
                $locked,
                'cancel_approved',
                "تمت الموافقة على الإلغاء وأُعيد مبلغ {$locked->formattedGrossAmount()} إلى رصيد العميل داخل المنصة.",
            );

            $this->audit->log('deal.cancelled_refunded', $actor, $locked, [
                'refund_cents' => $locked->gross_amount_cents,
            ]);
            $this->cache->invalidateProjects();
            $this->broadcastDealState($locked);

            $this->notifier->notify(
                user: $client,
                category: 'deal_cancel',
                title: 'تم إلغاء الصفقة واسترداد المبلغ',
                body: "أُعيد مبلغ {$locked->formattedGrossAmount()} إلى محفظتك داخل المنصة.",
                url: route('wallet.index'),
                sendEmail: true,
            );

            $this->notifier->notify(
                user: $locked->freelancer,
                category: 'deal_cancel',
                title: 'تم إلغاء الصفقة بالاتفاق',
                body: 'تم تأكيد إلغاء الصفقة وإغلاقها.',
                url: route('messages.show', $locked->conversation),
                sendEmail: false,
            );

            return $locked;
        });
    }

    public function rejectCancellation(Deal $deal, User $actor): Deal
    {
        return DB::transaction(function () use ($deal, $actor): Deal {
            $locked = Deal::query()->whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if (! $locked->involvesUser($actor)) {
                abort(403);
            }

            if ($locked->status !== DealStatus::Active || $locked->pending_action !== DealPendingAction::Cancel) {
                throw ValidationException::withMessages(['deal' => 'لا يوجد طلب إلغاء معلّق.']);
            }

            if ($locked->pending_by === $actor->id) {
                throw ValidationException::withMessages(['deal' => 'يمكنك سحب الطلب بدل رفضه.']);
            }

            $requester = User::query()->find($locked->pending_by);

            $locked->update([
                'pending_action' => null,
                'pending_by' => null,
                'pending_at' => null,
                'pending_note' => null,
            ]);

            $this->postSystemMessage(
                $locked,
                'cancel_rejected',
                "رفض {$actor->name} طلب إلغاء الصفقة وتبقى نشطة.",
            );

            $this->audit->log('deal.cancel_rejected', $actor, $locked);
            $this->broadcastDealState($locked);

            if ($requester) {
                $this->notifier->notify(
                    user: $requester,
                    category: 'deal_cancel',
                    title: 'تم رفض طلب الإلغاء',
                    body: "رفض {$actor->name} طلب إلغاء الصفقة. يمكنكم التواصل داخل المحادثة.",
                    url: route('messages.show', $locked->conversation),
                    sendEmail: false,
                );
            }

            return $locked;
        });
    }

    public function withdrawPendingAction(Deal $deal, User $actor): Deal
    {
        return DB::transaction(function () use ($deal, $actor): Deal {
            $locked = Deal::query()->whereKey($deal->id)->lockForUpdate()->firstOrFail();

            if ($locked->pending_by !== $actor->id || $locked->pending_action === null) {
                throw ValidationException::withMessages(['deal' => 'لا يوجد طلب خاص بك لسحبه.']);
            }

            $previous = $locked->pending_action;

            $locked->update([
                'pending_action' => null,
                'pending_by' => null,
                'pending_at' => null,
                'pending_note' => null,
            ]);

            $label = $previous === DealPendingAction::Delivery ? 'طلب تسليم العمل' : 'طلب إلغاء الصفقة';
            $this->postSystemMessage($locked, 'action_withdrawn', "قام {$actor->name} بسحب {$label}.");
            $this->audit->log('deal.pending_withdrawn', $actor, $locked);
            $this->broadcastDealState($locked);

            return $locked;
        });
    }

    private function postSystemMessage(Deal $deal, string $eventCode, string $body): void
    {
        $conversation = Conversation::query()->where('deal_id', $deal->id)->first();

        if (! $conversation) {
            return;
        }

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => null,
            'type' => MessageType::System,
            'system_event' => $eventCode,
            'body' => $body,
            'delivered_at' => now(),
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => now(),
        ]);

        try {
            if (config('broadcasting.default') !== 'null') {
                event(MessageSent::fromMessage($message));
            }
        } catch (Throwable) {
        }
    }

    private function broadcastDealState(Deal $deal): void
    {
        $conversation = $deal->conversation;

        if (! $conversation) {
            return;
        }

        try {
            if (config('broadcasting.default') !== 'null') {
                event(new DealStateUpdated($conversation->id, [
                    'status' => $deal->status->value,
                    'status_label' => $deal->status->label(),
                    'pending_action' => $deal->pending_action?->value,
                    'pending_by' => $deal->pending_by,
                    'pending_note' => $deal->pending_note,
                ]));
            }
        } catch (Throwable) {
        }
    }
}
