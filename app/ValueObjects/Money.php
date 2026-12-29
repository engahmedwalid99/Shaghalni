<?php

namespace App\ValueObjects;

use InvalidArgumentException;

final readonly class Money
{
    public function __construct(
        private int $cents,
        private string $currency = 'USD',
    ) {
        if ($cents < 0) {
            throw new InvalidArgumentException('Amount cannot be negative.');
        }
    }

    public static function fromCents(int $cents, string $currency = 'USD'): self
    {
        return new self($cents, strtoupper($currency));
    }

    public static function fromDecimalString(string $amount, string $currency = 'USD'): self
    {
        $normalized = trim(str_replace([',', ' '], '', $amount));

        if (! preg_match('/^\d+(\.\d{1,2})?$/', $normalized)) {
            throw new InvalidArgumentException('Invalid monetary amount format.');
        }

        $parts = explode('.', $normalized);
        $whole = (int) $parts[0];
        $fraction = str_pad($parts[1] ?? '0', 2, '0', STR_PAD_RIGHT);

        return new self(($whole * 100) + (int) $fraction, strtoupper($currency));
    }

    public function toCents(): int
    {
        return $this->cents;
    }

    public function currency(): string
    {
        return $this->currency;
    }

    public function toDecimalString(): string
    {
        $whole = intdiv($this->cents, 100);
        $fraction = str_pad((string) ($this->cents % 100), 2, '0', STR_PAD_LEFT);

        return $whole.'.'.$fraction;
    }

    public function formatUsd(): string
    {
        $whole = number_format(intdiv($this->cents, 100));
        $fraction = $this->cents % 100;

        if ($fraction === 0) {
            return '$'.$whole;
        }

        return '$'.$whole.'.'.str_pad((string) $fraction, 2, '0', STR_PAD_LEFT);
    }

    public function formatEgp(): string
    {
        $whole = number_format(intdiv($this->cents, 100));
        $fraction = str_pad((string) ($this->cents % 100), 2, '0', STR_PAD_LEFT);

        return $whole.'.'.$fraction.' ج.م';
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->cents + $other->cents, $this->currency);
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);

        if ($other->cents > $this->cents) {
            throw new InvalidArgumentException('Insufficient monetary value.');
        }

        return new self($this->cents - $other->cents, $this->currency);
    }

    public function multiplyBasisPoints(int $basisPoints): self
    {
        if ($basisPoints < 0) {
            throw new InvalidArgumentException('Basis points cannot be negative.');
        }

        $product = $this->cents * $basisPoints;
        $rounded = intdiv($product + 5000, 10000);

        return new self($rounded, $this->currency);
    }

    public function toEgpPiasters(int $ratePiastersPerUsd): int
    {
        if ($ratePiastersPerUsd <= 0) {
            throw new InvalidArgumentException('Exchange rate must be positive.');
        }

        return intdiv(($this->cents * $ratePiastersPerUsd) + 50, 100);
    }

    public function splitCommission(int $rateBasisPoints): array
    {
        $commission = $this->multiplyBasisPoints($rateBasisPoints);
        $net = $this->subtract($commission);

        return [
            'gross_cents' => $this->cents,
            'commission_rate_bps' => $rateBasisPoints,
            'commission_cents' => $commission->toCents(),
            'net_cents' => $net->toCents(),
        ];
    }

    public static function formatUsdCents(int $cents): string
    {
        return self::fromCents($cents, 'USD')->formatUsd();
    }

    public static function formatEgpPiasters(int $piasters): string
    {
        return self::fromCents($piasters, 'EGP')->formatEgp();
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException('Currency mismatch.');
        }
    }
}
