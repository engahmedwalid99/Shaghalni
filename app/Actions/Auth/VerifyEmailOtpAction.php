<?php

namespace App\Actions\Auth;

use App\Models\EmailVerificationCode;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\SettingsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerifyEmailOtpAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly SettingsService $settings,
        private readonly RevokeUserSessionsAction $revokeSessions,
    ) {}

    public function execute(User $user, string $code, string $purpose = 'verify_email'): bool
    {
        $maxAttempts = (int) config('shagalni.auth.otp_max_attempts', 5);
        $key = (string) config('app.key');
        $normalized = preg_replace('/\D/', '', $code) ?? '';

        $errorMessage = DB::transaction(function () use ($user, $normalized, $purpose, $maxAttempts, $key): ?string {
            $record = EmailVerificationCode::query()
                ->where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->whereNull('consumed_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $record) {
                return 'لا يوجد رمز تحقق نشط. اطلب رمزًا جديدًا.';
            }

            if ($record->isExpired()) {
                $record->update(['consumed_at' => now()]);

                return 'انتهت صلاحية رمز التحقق. يرجى طلب رمز جديد.';
            }

            if ($record->attempts >= $maxAttempts) {
                $record->update(['consumed_at' => now()]);

                return 'تم تجاوز الحد الأقصى للمحاولات (5 محاولات). اطلب رمزًا جديدًا.';
            }

            $expectedHash = hash_hmac('sha256', $normalized.'|'.$user->id.'|'.$purpose, $key);

            if (! hash_equals($record->code_hash, $expectedHash)) {
                $newAttempts = $record->attempts + 1;
                $record->update([
                    'attempts' => $newAttempts,
                    'consumed_at' => $newAttempts >= $maxAttempts ? now() : null,
                ]);

                $remaining = max(0, $maxAttempts - $newAttempts);

                return $remaining > 0
                    ? "رمز التحقق غير صحيح. المحاولات المتبقية: {$remaining}."
                    : 'تم تجاوز الحد الأقصى للمحاولات. يرجى طلب رمز جديد.';
            }

            $record->update(['consumed_at' => now()]);

            if ($purpose === 'verify_email') {
                $user->forceFill(['email_verified_at' => now()])->save();
                $this->audit->log('auth.email_verified', $user, $user);

                return null;
            }

            if ($purpose === 'change_email') {
                $oldEmail = $user->email;
                $cooldownHours = $this->settings->securityCooldownHours();

                $exists = User::query()
                    ->where('email', $record->email)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if ($exists) {
                    return 'هذا البريد مستخدم بالفعل لدى حساب آخر.';
                }

                $user->forceFill([
                    'email' => $record->email,
                    'pending_email' => null,
                    'email_verified_at' => now(),
                    'email_changed_at' => now(),
                    'security_cooldown_until' => $cooldownHours > 0 ? now()->addHours($cooldownHours) : $user->security_cooldown_until,
                    'security_cooldown_reason' => $cooldownHours > 0 ? 'تغيير البريد الإلكتروني' : $user->security_cooldown_reason,
                ])->save();

                $this->revokeSessions->execute($user, session()->getId());
                $this->audit->log('auth.email_changed', $user, $user, [
                    'old_email_hash' => hash('sha256', $oldEmail),
                    'new_email_hash' => hash('sha256', $record->email),
                ]);

                return null;
            }

            return null;
        });

        if ($errorMessage !== null) {
            throw ValidationException::withMessages([
                'code' => $errorMessage,
            ]);
        }

        return true;
    }
}
