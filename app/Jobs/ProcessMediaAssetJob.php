<?php

namespace App\Jobs;

use App\Enums\MediaStatus;
use App\Models\MediaAsset;
use App\Services\MediaStorageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ProcessMediaAssetJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 60];

    public function __construct(
        public readonly int $mediaAssetId,
    ) {
        $this->onQueue((string) config('shagalni.queues.media', 'media'));
    }

    public function handle(MediaStorageService $storageService): void
    {
        $asset = MediaAsset::query()->find($this->mediaAssetId);

        if (! $asset || in_array($asset->status, [MediaStatus::Verified, MediaStatus::Rejected, MediaStatus::Deleted], true)) {
            return;
        }

        $asset->update(['status' => MediaStatus::Processing]);
        $disk = Storage::disk($asset->disk);

        if (! $disk->exists($asset->path)) {
            $asset->update([
                'status' => MediaStatus::Rejected,
                'rejection_reason' => 'الملف غير موجود على وحدة التخزين.',
            ]);

            return;
        }

        $bytes = $disk->get($asset->path);
        $maxBytes = $storageService->maxSizeBytes($asset->purpose);

        if (strlen($bytes) > $maxBytes || strlen($bytes) === 0) {
            $disk->delete($asset->path);
            $asset->update([
                'status' => MediaStatus::Rejected,
                'rejection_reason' => 'حجم الملف خارج الحدود المسموح بها.',
            ]);

            return;
        }

        $detectedMime = $storageService->detectMimeFromBytes($bytes);
        $allowedMimes = $storageService->allowedMimes($asset->purpose);

        if ($detectedMime === null || ! in_array($detectedMime, $allowedMimes, true)) {
            $disk->delete($asset->path);
            $asset->update([
                'status' => MediaStatus::Rejected,
                'detected_mime' => $detectedMime,
                'rejection_reason' => 'نوع الملف الفعلي غير مسموح به.',
            ]);

            return;
        }

        $sanitized = $storageService->stripMetadata($bytes, $detectedMime);
        $disk->put($asset->path, $sanitized, [
            'visibility' => $asset->is_private ? 'private' : 'public',
            'ContentType' => $detectedMime,
        ]);

        $thumbnailPath = null;

        if (extension_loaded('gd') && str_starts_with($detectedMime, 'image/')) {
            $thumbnailPath = $this->createThumbnail($sanitized, $asset->path, $disk, $asset->is_private);
        }

        $asset->update([
            'detected_mime' => $detectedMime,
            'size_bytes' => strlen($sanitized),
            'sha256' => hash('sha256', $sanitized),
            'thumbnail_path' => $thumbnailPath,
            'status' => MediaStatus::Verified,
            'verified_at' => now(),
        ]);
    }

    private function createThumbnail(string $bytes, string $originalPath, mixed $disk, bool $isPrivate): ?string
    {
        $source = @imagecreatefromstring($bytes);

        if (! $source) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= 0 || $height <= 0) {
            imagedestroy($source);

            return null;
        }

        $maxDim = 480;
        $ratio = min($maxDim / $width, $maxDim / $height, 1.0);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $thumb = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        imagejpeg($thumb, null, 78);
        $thumbBytes = (string) ob_get_clean();

        imagedestroy($thumb);
        imagedestroy($source);

        if ($thumbBytes === '') {
            return null;
        }

        $thumbPath = preg_replace('/\.[^.]+$/', '_thumb.jpg', $originalPath) ?? ($originalPath.'_thumb.jpg');
        $disk->put($thumbPath, $thumbBytes, [
            'visibility' => $isPrivate ? 'private' : 'public',
            'ContentType' => 'image/jpeg',
        ]);

        return $thumbPath;
    }
}
