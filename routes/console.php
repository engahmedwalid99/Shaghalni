<?php

use App\Jobs\CleanupExpiredKycJob;
use App\Jobs\ReleasePendingEarningsJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new ReleasePendingEarningsJob)->hourly();
Schedule::job(new CleanupExpiredKycJob)->dailyAt('03:00');
