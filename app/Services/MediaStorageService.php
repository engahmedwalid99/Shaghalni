<?php

namespace App\Services;

use App\Enums\MediaPurpose;
use App\Models\MediaAsset;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Throwable;

class MediaStorageService
{
    private const ALLOWED_MIMES_BY_PURPOSE = [
        'kyc_front' => ['image/jpeg', 'image/png', 'image/webp'],
        'kyc_back' => ['image/jpeg', 'image/png', 'image/webp'],
        'kyc_selfie' => ['image/jpeg', 'image/png', 'image/webp'],
        'avatar' => ['image/jpeg', 'image/png', 'image/webp'],
        'chat_attachment' => ['image/jpeg', 'image/png', 'image/webp', 'application/pdf', 'text/plain', 'application/zip'],
    ];

    public function allowedMimes(MediaPurpose $purpose): array
    {
        return self::ALLOWED_MIMES_BY_PURPOSE[$purpose->value] ?? [];
    }

    public function maxSizeBytes(MediaPurpose $purpose): int
    {
        return match ($purpose) {
            MediaPurpose::KycFront, MediaPurpose::KycBack, MediaPurpose::KycSelfie => (int) config('shagalni.media.max_kyc_bytes', 5 * 1024 * 1024),
            MediaPurpose::Avatar => (int) config('shagalni.media.max_avatar_bytes', 3 * 1024 * 1024),
            MediaPurpose::ChatAttachment => (int) config('shagalni.media.max_attachment_bytes', 15 * 1024 * 1024),
        };
    }

    public function generatePath(int $ownerId, MediaPurpose $purpose, string $mime): string
    {
        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            'text/plain' => 'txt',
            'application/zip' => 'zip',
            default => 'bin',
        };

        $prefix = match ($purpose) {
            MediaPurpose::KycFront, MediaPurpose::KycBack, MediaPurpose::KycSelfie => 'kyc',
            MediaPurpose::ChatAttachment => 'chat',
            MediaPurpose::Avatar => 'avatars',
        };

        return $prefix.'/'.$ownerId.'/'.Str::uuid()->toString().'.'.$extension;
    }

    public function diskForPurpose(MediaPurpose $purpose): string
    {
        return $purpose->isPrivate()
            ? (string) config('shagalni.media.private_disk', 'local')
            : (string) config('shagalni.media.public_disk', 'public');
    }

    public function createUploadTarget(MediaAsset $asset): array
    {
        $ttlMinutes = (int) config('shagalni.media.upload_url_ttl_minutes', 10);
        $expiresAt = now()->addMinutes($ttlMinutes);
        $disk = Storage::disk($asset->disk);

        if (config("filesystems.disks.{$asset->disk}.driver") === 's3') {
            try {
                $temporary = $disk->temporaryUploadUrl($asset->path, $expiresAt, [
                    'ContentType' => $asset->declared_mime,
                ]);

                return [
                    'method' => 'PUT',
                    'url' => $temporary['url'],
                    'headers' => $temporary['headers'] ?? ['Content-Type' => $asset->declared_mime],
                    'expires_at' => $expiresAt->toIso8601String(),
                    'direct' => true,
                ];
            } catch (Throwable) {
            }
        }

        return [
            'method' => 'PUT',
            'url' => URL::temporarySignedRoute('media.upload', $expiresAt, ['mediaAsset' => $asset->id]),
            'headers' => ['Content-Type' => $asset->declared_mime],
            'expires_at' => $expiresAt->toIso8601String(),
            'direct' => false,
        ];
    }

    public function createTemporaryViewUrl(MediaAsset $asset, ?int $ttlMinutes = null): string
    {
        $minutes = $ttlMinutes ?? (int) config('shagalni.media.signed_url_ttl_minutes', 5);
        $expiresAt = now()->addMinutes($minutes);

        if (! $asset->is_private) {
            return Storage::disk($asset->disk)->url($asset->path);
        }

        if (config("filesystems.disks.{$asset->disk}.driver") === 's3') {
            try {
                return Storage::disk($asset->disk)->temporaryUrl($asset->path, $expiresAt);
            } catch (Throwable) {
            }
        }

        return URL::temporarySignedRoute('media.view', $expiresAt, ['mediaAsset' => $asset->id]);
    }

    public function detectMimeFromBytes(string $bytes): ?string
    {
        if (str_starts_with($bytes, "\xFF\xD8\xFF")) {
            return 'image/jpeg';
        }

        if (str_starts_with($bytes, "\x89PNG\r\n\x1A\n")) {
            return 'image/png';
        }

        if (strlen($bytes) >= 12 && substr($bytes, 0, 4) === 'RIFF' && substr($bytes, 8, 4) === 'WEBP') {
            return 'image/webp';
        }

        if (str_starts_with($bytes, '%PDF-')) {
            return 'application/pdf';
        }

        if (str_starts_with($bytes, "PK\x03\x04")) {
            return 'application/zip';
        }

        if ($bytes !== '' && ! str_contains($bytes, "\0") && mb_check_encoding($bytes, 'UTF-8')) {
            return 'text/plain';
        }

        return null;
    }

    public function stripMetadata(string $bytes, string $mime): string
    {
        if ($mime === 'image/jpeg') {
            return $this->stripJpegMetadata($bytes);
        }

        if ($mime === 'image/png') {
            return $this->stripPngMetadata($bytes);
        }

        return $bytes;
    }

    private function stripJpegMetadata(string $bytes): string
    {
        $length = strlen($bytes);

        if ($length < 4 || substr($bytes, 0, 2) !== "\xFF\xD8") {
            return $bytes;
        }

        $result = "\xFF\xD8";
        $offset = 2;

        while ($offset + 4 <= $length) {
            if ($bytes[$offset] !== "\xFF") {
                return $bytes;
            }

            $marker = ord($bytes[$offset + 1]);

            if ($marker === 0xDA || $marker === 0xD9) {
                $result .= substr($bytes, $offset);

                break;
            }

            if ($marker === 0x01 || ($marker >= 0xD0 && $marker <= 0xD7)) {
                $result .= substr($bytes, $offset, 2);
                $offset += 2;

                continue;
            }

            $segmentLength = unpack('n', substr($bytes, $offset + 2, 2))[1];

            if ($segmentLength < 2 || ($offset + 2 + $segmentLength) > $length) {
                return $bytes;
            }

            $isMetadata = ($marker >= 0xE1 && $marker <= 0xEF) || $marker === 0xFE;

            if (! $isMetadata) {
                $result .= substr($bytes, $offset, 2 + $segmentLength);
            }

            $offset += 2 + $segmentLength;
        }

        return $result;
    }

    private function stripPngMetadata(string $bytes): string
    {
        $signature = "\x89PNG\r\n\x1A\n";
        $length = strlen($bytes);

        if (! str_starts_with($bytes, $signature)) {
            return $bytes;
        }

        $keepChunks = ['IHDR', 'PLTE', 'IDAT', 'IEND', 'tRNS', 'gAMA', 'sRGB'];
        $result = $signature;
        $offset = 8;

        while ($offset + 12 <= $length) {
            $chunkLength = unpack('N', substr($bytes, $offset, 4))[1];
            $chunkType = substr($bytes, $offset + 4, 4);
            $totalChunk = 12 + $chunkLength;

            if (($offset + $totalChunk) > $length) {
                return $bytes;
            }

            if (in_array($chunkType, $keepChunks, true)) {
                $result .= substr($bytes, $offset, $totalChunk);
            }

            $offset += $totalChunk;

            if ($chunkType === 'IEND') {
                break;
            }
        }

        return $result;
    }
}
