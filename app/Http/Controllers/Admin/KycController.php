<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Kyc\SubmitKycAction;
use App\Enums\KycStatus;
use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use App\Services\AuditLogger;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KycController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', KycStatus::Pending->value);

        $requests = KycVerification::query()
            ->with(['user:id,name,email,role,is_verified'])
            ->when($status !== 'all' && KycStatus::tryFrom($status) !== null, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->cursorPaginate(20)
            ->withQueryString();

        return view('admin.kyc.index', compact('requests', 'status'));
    }

    public function show(Request $request, KycVerification $kyc, MediaStorageService $mediaStorage, AuditLogger $audit): View
    {
        $kyc->load(['user:id,name,email,role,is_verified,created_at', 'frontAsset', 'backAsset', 'selfieAsset', 'reviewer:id,name']);

        $urls = [
            'front' => $kyc->frontAsset && $kyc->frontAsset->status->value !== 'deleted'
                ? $mediaStorage->createTemporaryViewUrl($kyc->frontAsset, 5)
                : null,
            'back' => $kyc->backAsset && $kyc->backAsset->status->value !== 'deleted'
                ? $mediaStorage->createTemporaryViewUrl($kyc->backAsset, 5)
                : null,
            'selfie' => $kyc->selfieAsset && $kyc->selfieAsset->status->value !== 'deleted'
                ? $mediaStorage->createTemporaryViewUrl($kyc->selfieAsset, 5)
                : null,
        ];

        $audit->log('admin.kyc_opened', $request->user(), $kyc);

        return view('admin.kyc.show', compact('kyc', 'urls'));
    }

    public function approve(Request $request, KycVerification $kyc, SubmitKycAction $action): RedirectResponse
    {
        $action->approve($kyc, $request->user());

        return back()->with('status', 'تم قبول توثيق الهوية ومنح شارة «موثّق» للمستخدم.');
    }

    public function reject(Request $request, KycVerification $kyc, SubmitKycAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:6', 'max:1000'],
        ]);

        $action->reject($kyc, $request->user(), (string) $validated['reason']);

        return back()->with('status', 'تم رفض طلب التوثيق وإشعار المستخدم بالسبب.');
    }
}
