<?php

namespace App\Jobs;

use App\Actions\Wallet\ReleasePendingEarningsAction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ReleasePendingEarningsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [30, 120];

    public function __construct()
    {
        $this->onQueue((string) config('shagalni.queues.payments', 'payments'));
    }

    public function handle(ReleasePendingEarningsAction $action): void
    {
        $action->execute();
    }
}
