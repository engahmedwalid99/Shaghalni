<?php

use App\Services\AntiCircumventionFilter;
use App\Services\BusinessDayCalculator;
use App\ValueObjects\Money;
use Carbon\CarbonImmutable;

it('performs exact integer money and commission calculations without floats', function (): void {
    $amount = Money::fromDecimalString('125.50');
    expect($amount->toCents())->toBe(12550)
        ->and($amount->formatUsd())->toBe('$125.50');

    $split = $amount->splitCommission(1000);
    expect($split)->toBe([
        'gross_cents' => 12550,
        'commission_rate_bps' => 1000,
        'commission_cents' => 1255,
        'net_cents' => 11295,
    ]);

    expect($amount->toEgpPiasters(5000))->toBe(627500);
});

it('rejects negative or invalid monetary values', function (): void {
    expect(fn () => Money::fromCents(-1))->toThrow(InvalidArgumentException::class);
    expect(fn () => Money::fromDecimalString('12.345'))->toThrow(InvalidArgumentException::class);
});

it('adds 14 business days excluding friday and saturday', function (): void {
    $calculator = new BusinessDayCalculator;
    $thursday = CarbonImmutable::parse('2026-01-01');
    $release = $calculator->addBusinessDays($thursday, 14, [5, 6]);

    expect($release->toDateString())->toBe('2026-01-21');
    expect(in_array($release->dayOfWeek, [5, 6], true))->toBeFalse();
});

it('detects phone numbers, arabic digits, emails, social handles, and off-platform payments', function (): void {
    $filter = new AntiCircumventionFilter;

    expect($filter->inspect('تواصل معي على ٠١٠١٢٣٤٥٦٧٨')['detected_types'])->toContain('phone');
    expect($filter->inspect('راسلني على test@example.com')['detected_types'])->toContain('email');
    expect($filter->inspect('كلمني على واتساب أو t.me/abc')['detected_types'])->toContain('social');
    expect($filter->inspect('يفضل الدفع عبر فودافون كاش خارج المنصة')['detected_types'])->toContain('off_platform_payment');
    expect($filter->inspect('سأنفّذ المشروع خلال أسبوعين مع اختبارات كاملة.')['flagged'])->toBeFalse();
});
