<?php

namespace App\Actions\Auth;

use App\Mail\OtpVerificationMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class SendEmailOtpAction
{
    public function execute(User $user, string $email, string $purpose = 'verify_email'): EmailVerificationCode
    {
        $cooldownSeconds = (int) config('shagalni.auth.otp_resend_cooldown_seconds', 60);
        $expiryMinutes = (int) config('shagalni.auth.otp_expiry_minutes', 10);

        $latest = EmailVerificationCode::query()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest('sent_at')
            ->first();

        if ($latest && $latest->sent_at->copy()->addSeconds($cooldownSeconds)->isFuture()) {
            $remaining = max(1, (int) now()->diffInSeconds($latest->sent_at->copy()->addSeconds($cooldownSeconds), false));

            throw ValidationException::withMessages([
                'code' => "يرجى الانتظار {$remaining} ثانية قبل إعادة إرسال رمز التحقق.",
            ]);
        }

        EmailVerificationCode::query()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $key = (string) config('app.key');

        $record = EmailVerificationCode::query()->create([
            'user_id' => $user->id,
            'email' => strtolower(trim($email)),
            'purpose' => $purpose,
            'code_hash' => hash_hmac('sha256', $code.'|'.$user->id.'|'.$purpose, $key),
            'attempts' => 0,
            'expires_at' => now()->addMinutes($expiryMinutes),
            'sent_at' => now(),
        ]);

        $purposeLabel = $purpose === 'change_email' ? 'تأكيد البريد الجديد' : 'تأكيد البريد الإلكتروني';

        Mail::to($record->email)->queue(new OtpVerificationMail(
            code: $code,
            expiryMinutes: $expiryMinutes,
            purposeLabel: $purposeLabel,
        ));

        return $record;
    }
}
