<?php

namespace App\Actions\Kyc;

use App\Enums\KycStatus;
use App\Enums\MediaPurpose;
use App\Models\KycVerification;
use App\Models\MediaAsset;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubmitKycAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function execute(User $user, int $frontAssetId, int $backAssetId, int $selfieAssetId): KycVerification
    {
        $hasPending = KycVerification::query()
            ->where('user_id', $user->id)
            ->where('status', KycStatus::Pending)
            ->exists();

        if ($hasPending) {
            throw ValidationException::withMessages([
                'kyc' => 'لديك طلب توثيق هوية قيد المراجعة حاليًا.',
            ]);
        }

        $front = $this->validateAsset($user, $frontAssetId, MediaPurpose::KycFront);
        $back = $this->validateAsset($user, $backAssetId, MediaPurpose::KycBack);
        $selfie = $this->validateAsset($user, $selfieAssetId, MediaPurpose::KycSelfie);

        $kyc = KycVerification::query()->create([
            'user_id' => $user->id,
            'front_asset_id' => $front->id,
            'back_asset_id' => $back->id,
            'selfie_asset_id' => $selfie->id,
            'status' => KycStatus::Pending,
        ]);

        $this->audit->log('kyc.submitted', $user, $kyc);

        $this->notifier->notify(
            user: $user,
            category: 'kyc',
            title: 'تم استلام طلب توثيق الهوية',
            body: 'طلب توثيق الهوية الخاص بك قيد المراجعة، وسيصلك إشعار فور الانتهاء.',
            url: route('kyc.index'),
            sendEmail: false,
        );

        return $kyc;
    }

    public function approve(KycVerification $kyc, User $admin): KycVerification
    {
        $retentionDays = (int) config('shagalni.media.kyc_retention_days', 365);

        return DB::transaction(function () use ($kyc, $admin, $retentionDays): KycVerification {
            $locked = KycVerification::query()->whereKey($kyc->id)->lockForUpdate()->firstOrFail();

            $locked->update([
                'status' => KycStatus::Approved,
                'rejection_reason' => null,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'retention_delete_at' => now()->addDays($retentionDays),
            ]);

            $locked->user()->update(['is_verified' => true]);

            MediaAsset::query()
                ->whereIn('id', [$locked->front_asset_id, $locked->back_asset_id, $locked->selfie_asset_id])
                ->update(['retain_until' => now()->addDays($retentionDays)]);

            $this->audit->log('admin.kyc_approved', $admin, $locked);

            $this->notifier->notify(
                user: $locked->user,
                category: 'kyc',
                title: 'تم توثيق هويتك بنجاح',
                body: 'حصل حسابك الآن على شارة «موثّق»، وأصبح بإمكانك سحب الأرباح بأمان.',
                url: route('kyc.index'),
                sendEmail: true,
            );

            return $locked;
        });
    }

    public function reject(KycVerification $kyc, User $admin, string $reason): KycVerification
    {
        $retentionDays = 30;

        return DB::transaction(function () use ($kyc, $admin, $reason, $retentionDays): KycVerification {
            $locked = KycVerification::query()->whereKey($kyc->id)->lockForUpdate()->firstOrFail();

            $locked->update([
                'status' => KycStatus::Rejected,
                'rejection_reason' => trim($reason),
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'retention_delete_at' => now()->addDays($retentionDays),
            ]);

            MediaAsset::query()
                ->whereIn('id', [$locked->front_asset_id, $locked->back_asset_id, $locked->selfie_asset_id])
                ->update(['retain_until' => now()->addDays($retentionDays)]);

            $this->audit->log('admin.kyc_rejected', $admin, $locked, ['reason' => $reason]);

            $this->notifier->notify(
                user: $locked->user,
                category: 'kyc',
                title: 'تم رفض طلب توثيق الهوية',
                body: "تعذّر قبول طلب التوثيق. السبب: {$reason}. يمكنك إعادة رفع صور واضحة.",
                url: route('kyc.index'),
                sendEmail: true,
            );

            return $locked;
        });
    }

    private function validateAsset(User $user, int $assetId, MediaPurpose $purpose): MediaAsset
    {
        $asset = MediaAsset::query()
            ->whereKey($assetId)
            ->where('owner_id', $user->id)
            ->where('purpose', $purpose)
            ->first();

        if (! $asset) {
            throw ValidationException::withMessages([
                'kyc' => 'يرجى التأكد من اكتمال رفع الصور الثلاث بشكل صحيح.',
            ]);
        }

        return $asset;
    }
}
