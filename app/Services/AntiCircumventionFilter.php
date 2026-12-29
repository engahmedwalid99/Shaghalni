<?php

namespace App\Services;

use App\Models\User;
use App\Models\Violation;

class AntiCircumventionFilter
{
    private const ARABIC_DIGITS = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    private const LATIN_DIGITS = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    public function inspect(string $text): array
    {
        $normalized = str_replace(self::ARABIC_DIGITS, self::LATIN_DIGITS, mb_strtolower($text));
        $compact = preg_replace('/[\s.\-_*]+/u', '', $normalized) ?? $normalized;
        $detected = [];

        if (preg_match('/[a-z0-9._%+\-]+\s*(?:@|\(at\)|\[at\]|\s+at\s+)\s*[a-z0-9.\-]+\s*(?:\.|\(dot\)|\[dot\]|\s+dot\s+)\s*[a-z]{2,}/iu', $normalized)) {
            $detected[] = 'email';
        }

        if (preg_match('/(?:\+?\d[\d\s().\-]{7,}\d)/u', $normalized) || preg_match('/(?:01[0125]\d{8}|05\d{8}|9665\d{8}|201[0125]\d{8}|9715\d{8})/u', $compact)) {
            $detected[] = 'phone';
        }

        $socialPattern = '/(?:whatsapp|wa\.me|واتس(?:اب)?|تليجرام|تيليجرام|telegram|t\.me|instagram|انست[اج]رام|facebook|فيسب[وو]ك|fb\.com|linkedin|discord|twitter|x\.com|snapchat|سناب\s*شات|skype|@[a-z0-9_]{4,})/iu';

        if (preg_match($socialPattern, $normalized)) {
            $detected[] = 'social';
        }

        $offPlatformPaymentPattern = '/(?:خارج\s*المنص[ةه]|دفع\s*مباشر|تحويل\s*مباشر|تحويل\s*بنكي\s*خارج|فودافون\s*كاش|انستا\s*باي|instapay|vodafone\s*cash|western\s*union|paypal\.me|binance|usdt|crypto|ويسترن\s*يونيون)/iu';

        if (preg_match($offPlatformPaymentPattern, $normalized)) {
            $detected[] = 'off_platform_payment';
        }

        return [
            'flagged' => $detected !== [],
            'detected_types' => array_values(array_unique($detected)),
            'excerpt_masked' => $this->maskExcerpt($text),
        ];
    }

    public function enforceAndRecord(User $user, string $text, string $context, ?int $contextId = null): array
    {
        $result = $this->inspect($text);

        if (! $result['flagged']) {
            return [
                'allowed' => true,
                'severity' => 'none',
                'detected_types' => [],
                'message' => null,
            ];
        }

        $isRepeat = $user->violation_count >= 1;
        $severity = $isRepeat ? 'blocked' : 'warning';

        Violation::query()->create([
            'user_id' => $user->id,
            'context' => $context,
            'context_id' => $contextId,
            'detected_types' => $result['detected_types'],
            'severity' => $severity,
            'excerpt_masked' => $result['excerpt_masked'],
            'created_at' => now(),
        ]);

        $user->increment('violation_count');

        $message = $severity === 'warning'
            ? 'تحذير: يمنع مشاركة أرقام الهواتف أو البريد الإلكتروني أو حسابات التواصل الاجتماعي أو طلب الدفع خارج منصة شغلني. يرجى تعديل النص لإرساله بأمان داخل المنصة.'
            : 'تم حظر المحتوى وتسجيل مخالفة: تكرار مشاركة بيانات التواصل أو طلب الدفع خارج المنصة يخالف سياسة الضمان وقد يؤدي إلى إيقاف الحساب.';

        return [
            'allowed' => false,
            'severity' => $severity,
            'detected_types' => $result['detected_types'],
            'message' => $message,
        ];
    }

    private function maskExcerpt(string $text): string
    {
        $trimmed = mb_substr(trim($text), 0, 180);
        $normalized = str_replace(self::ARABIC_DIGITS, self::LATIN_DIGITS, $trimmed);
        $masked = preg_replace('/[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}/iu', '[بريد محجوب]', $normalized) ?? $normalized;
        $masked = preg_replace('/\+?\d[\d\s().\-]{6,}\d/u', '[رقم محجوب]', $masked) ?? $masked;

        return mb_substr($masked, 0, 250);
    }
}
