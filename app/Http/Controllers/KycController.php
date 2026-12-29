<?php

namespace App\Http\Controllers;

use App\Actions\Kyc\SubmitKycAction;
use App\Models\KycVerification;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KycController extends Controller
{
    public function index(Request $request, MediaStorageService $mediaStorage): View
    {
        $user = $request->user();
        $latest = KycVerification::query()
            ->where('user_id', $user->id)
            ->with(['frontAsset', 'backAsset', 'selfieAsset'])
            ->latest('id')
            ->first();

        $previewUrls = [];

        if ($latest) {
            foreach (['front' => $latest->frontAsset, 'back' => $latest->backAsset, 'selfie' => $latest->selfieAsset] as $key => $asset) {
                if ($asset && $asset->status->value !== 'deleted') {
                    $previewUrls[$key] = $mediaStorage->createTemporaryViewUrl($asset, 5);
                }
            }
        }

        return view('settings.kyc', [
            'user' => $user,
            'latest' => $latest,
            'previewUrls' => $previewUrls,
        ]);
    }

    public function store(Request $request, SubmitKycAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'front_asset_id' => ['required', 'integer', 'exists:media_assets,id'],
            'back_asset_id' => ['required', 'integer', 'exists:media_assets,id'],
            'selfie_asset_id' => ['required', 'integer', 'exists:media_assets,id'],
        ], [
            'front_asset_id.required' => 'يرجى رفع صورة وجه الهوية.',
            'back_asset_id.required' => 'يرجى رفع صورة ظهر الهوية.',
            'selfie_asset_id.required' => 'يرجى رفع صورة السيلفي مع الهوية.',
        ]);

        $action->execute(
            $request->user(),
            (int) $validated['front_asset_id'],
            (int) $validated['back_asset_id'],
            (int) $validated['selfie_asset_id'],
        );

        return back()->with('status', 'تم إرسال طلب توثيق الهوية بنجاح، وسيتم مراجعته قريبًا.');
    }
}
