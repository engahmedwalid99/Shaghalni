<?php

namespace App\Jobs;

use App\Enums\MediaStatus;
use App\Models\MediaAsset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class CleanupExpiredKycJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        $this->onQueue((string) config('shagalni.queues.default', 'default'));
    }

    public function handle(): void
    {
        MediaAsset::query()
            ->where('status', '!=', MediaStatus::Deleted)
            ->whereNotNull('retain_until')
            ->where('retain_until', '<=', now())
            ->limit(100)
            ->get()
            ->each(function (MediaAsset $asset): void {
                $disk = Storage::disk($asset->disk);
                $disk->delete($asset->path);

                if ($asset->thumbnail_path) {
                    $disk->delete($asset->thumbnail_path);
                }

                $asset->update(['status' => MediaStatus::Deleted]);
            });
    }
}
