<?php

namespace App\Http\Controllers;

use App\Enums\MediaPurpose;
use App\Enums\MediaStatus;
use App\Http\Requests\MediaPresignRequest;
use App\Jobs\ProcessMediaAssetJob;
use App\Models\MediaAsset;
use App\Services\AuditLogger;
use App\Services\MediaStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function presign(MediaPresignRequest $request, MediaStorageService $storageService): JsonResponse
    {
        $purpose = MediaPurpose::from((string) $request->validated('purpose'));
        $mime = (string) $request->validated('mime');
        $size = (int) $request->validated('size');

        $allowedMimes = $storageService->allowedMimes($purpose);

        if (! in_array($mime, $allowedMimes, true)) {
            throw ValidationException::withMessages([
                'mime' => 'نوع الملف غير مدعوم لهذا الغرض.',
            ]);
        }

        $maxBytes = $storageService->maxSizeBytes($purpose);

        if ($size > $maxBytes) {
            throw ValidationException::withMessages([
                'size' => 'حجم الملف يتجاوز الحد الأقصى المسموح به.',
            ]);
        }

        $disk = $storageService->diskForPurpose($purpose);
        $path = $storageService->generatePath($request->user()->id, $purpose, $mime);

        $asset = MediaAsset::query()->create([
            'owner_id' => $request->user()->id,
            'purpose' => $purpose,
            'disk' => $disk,
            'path' => $path,
            'original_name' => mb_substr(basename((string) $request->validated('filename')), 0, 200),
            'declared_mime' => $mime,
            'size_bytes' => $size,
            'status' => MediaStatus::PendingUpload,
            'is_private' => $purpose->isPrivate(),
        ]);

        $target = $storageService->createUploadTarget($asset);

        return response()->json([
            'asset_id' => $asset->id,
            'upload' => $target,
        ], 201);
    }

    public function uploadLocal(Request $request, MediaAsset $mediaAsset, MediaStorageService $storageService): Response
    {
        abort_unless($request->hasValidSignature(), 403);
        Gate::authorize('upload', $mediaAsset);

        $content = (string) $request->getContent();
        $maxBytes = $storageService->maxSizeBytes($mediaAsset->purpose);

        if ($content === '' || strlen($content) > $maxBytes) {
            abort(422, 'حجم الملف غير صالح.');
        }

        Storage::disk($mediaAsset->disk)->put($mediaAsset->path, $content, [
            'visibility' => $mediaAsset->is_private ? 'private' : 'public',
        ]);

        $mediaAsset->update([
            'status' => MediaStatus::Uploaded,
            'size_bytes' => strlen($content),
        ]);

        return response()->noContent();
    }

    public function confirm(Request $request, MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('upload', $mediaAsset);

        if ($mediaAsset->status === MediaStatus::PendingUpload && ! Storage::disk($mediaAsset->disk)->exists($mediaAsset->path)) {
            return response()->json(['message' => 'لم يصل الملف إلى وحدة التخزين بعد.'], 422);
        }

        if (in_array($mediaAsset->status, [MediaStatus::PendingUpload, MediaStatus::Uploaded], true)) {
            $mediaAsset->update(['status' => MediaStatus::Uploaded]);
            ProcessMediaAssetJob::dispatch($mediaAsset->id);
        }

        return response()->json([
            'asset_id' => $mediaAsset->id,
            'status' => $mediaAsset->fresh()?->status->value ?? $mediaAsset->status->value,
        ]);
    }

    public function view(Request $request, MediaAsset $mediaAsset, AuditLogger $audit): StreamedResponse
    {
        abort_unless($request->hasValidSignature(), 403);
        Gate::authorize('view', $mediaAsset);

        $disk = Storage::disk($mediaAsset->disk);
        abort_unless($disk->exists($mediaAsset->path), 404);

        if (str_starts_with($mediaAsset->purpose->value, 'kyc_')) {
            $audit->log('media.kyc_viewed', $request->user(), $mediaAsset);
        }

        $mime = $mediaAsset->detected_mime ?? $mediaAsset->declared_mime;

        return $disk->response($mediaAsset->path, $mediaAsset->original_name, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
