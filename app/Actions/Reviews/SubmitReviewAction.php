<?php

namespace App\Actions\Reviews;

use App\Enums\DealStatus;
use App\Models\Deal;
use App\Models\Review;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubmitReviewAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function execute(Deal $deal, User $reviewer, int $rating, ?string $comment = null): Review
    {
        if (! $deal->involvesUser($reviewer)) {
            abort(403);
        }

        if ($deal->status !== DealStatus::Completed) {
            throw ValidationException::withMessages([
                'rating' => 'يمكن التقييم فقط بعد اكتمال الصفقة.',
            ]);
        }

        $exists = Review::query()
            ->where('deal_id', $deal->id)
            ->where('reviewer_id', $reviewer->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'rating' => 'لقد قمت بتقييم هذه الصفقة مسبقًا.',
            ]);
        }

        $isClient = $reviewer->id === $deal->client_id;
        $revieweeId = $isClient ? $deal->freelancer_id : $deal->client_id;
        $roleReviewed = $isClient ? 'freelancer' : 'client';

        $review = DB::transaction(function () use ($deal, $reviewer, $revieweeId, $roleReviewed, $rating, $comment): Review {
            $review = Review::query()->create([
                'deal_id' => $deal->id,
                'reviewer_id' => $reviewer->id,
                'reviewee_id' => $revieweeId,
                'role_reviewed' => $roleReviewed,
                'rating' => max(1, min(5, $rating)),
                'comment' => $comment ? mb_substr(trim($comment), 0, 1000) : null,
            ]);

            $reviewee = User::query()->whereKey($revieweeId)->lockForUpdate()->firstOrFail();

            $stats = Review::query()
                ->where('reviewee_id', $revieweeId)
                ->where('role_reviewed', $roleReviewed)
                ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 0) as avg_rating')
                ->first();

            $count = (int) ($stats->total ?? 0);
            $avgX100 = (int) round(((float) ($stats->avg_rating ?? 0)) * 100);

            if ($roleReviewed === 'freelancer') {
                $reviewee->update([
                    'rating_avg_x100' => $avgX100,
                    'rating_count' => $count,
                ]);
            } else {
                $reviewee->update([
                    'client_rating_avg_x100' => $avgX100,
                    'client_rating_count' => $count,
                ]);
            }

            $this->audit->log('review.submitted', $reviewer, $review, [
                'deal_id' => $deal->id,
                'rating' => $review->rating,
                'role_reviewed' => $roleReviewed,
            ]);

            return $review;
        });

        $reviewee = User::query()->find($revieweeId);

        if ($reviewee) {
            $this->notifier->notify(
                user: $reviewee,
                category: 'deal_delivery',
                title: 'حصلت على تقييم جديد',
                body: "قام {$reviewer->name} بتقييمك بـ {$review->rating} من 5 نجوم.",
                url: route('messages.show', $deal->conversation),
                sendEmail: false,
            );
        }

        return $review;
    }
}
