<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use DateTimeInterface;

class BusinessDayCalculator
{
    public function addBusinessDays(DateTimeInterface $start, int $businessDays, ?array $weekendDays = null): CarbonImmutable
    {
        $date = CarbonImmutable::instance($start);
        $weekends = $weekendDays ?? config('shagalni.wallet.weekend_days', [5, 6]);

        if ($businessDays <= 0) {
            return $date;
        }

        $remaining = $businessDays;

        while ($remaining > 0) {
            $date = $date->addDay();

            if (! in_array($date->dayOfWeek, $weekends, true)) {
                $remaining--;
            }
        }

        return $date;
    }
}
