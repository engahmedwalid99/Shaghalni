<?php

namespace App\Http\Controllers;

use App\Actions\Auth\RevokeUserSessionsAction;
use App\Actions\Auth\SendEmailOtpAction;
use App\Actions\Auth\SwitchUserRoleAction;
use App\Actions\Auth\VerifyEmailOtpAction;
use App\Enums\MediaPurpose;
use App\Enums\UserRole;
use App\Enums\WithdrawalMethod;
use App\Http\Requests\SettingsPasswordRequest;
use App\Http\Requests\SettingsPayoutRequest;
use App\Http\Requests\SettingsProfileRequest;
use App\Models\MediaAsset;
use App\Models\Skill;
use App\Models\UserSession;
use App\Services\AuditLogger;
use App\Services\SettingsService;
use App\ValueObjects\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('skills:id');
        $skills = Skill::query()->where('is_active', true)->orderBy('group')->orderBy('name')->get();
        $sessions = $user->sessions()->whereNull('revoked_at')->latest('last_active_at')->get();
        $methods = WithdrawalMethod::cases();
        $currentSessionId = $request->session()->getId();

        return view('settings.index', compact('user', 'skills', 'sessions', 'methods', 'currentSessionId'));
    }

    public function updateProfile(SettingsProfileRequest $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $hourlyRateCents = isset($data['hourly_rate']) && $data['hourly_rate'] !== '' && $data['hourly_rate'] !== null
            ? Money::fromDecimalString((string) $data['hourly_rate'])->toCents()
            : null;

        $user->update([
            'name' => trim((string) $data['name']),
            'title' => isset($data['title']) ? trim((string) $data['title']) : null,
            'nationality' => isset($data['nationality']) ? trim((string) $data['nationality']) : null,
            'hourly_rate_cents' => $hourlyRateCents,
            'bio' => isset($data['bio']) ? trim((string) $data['bio']) : null,
        ]);

        if (array_key_exists('skills', $data)) {
            $user->skills()->sync($data['skills'] ?? []);
        }

        $audit->log('settings.profile_updated', $user, $user);

        return back()->with('status', 'تم تحديث بيانات ملفك الشخصي بنجاح.');
    }

    public function updateAvatar(Request $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        if ($request->hasFile('avatar')) {
            $request->validate([
                'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            ], [
                'avatar.image' => 'يرجى اختيار ملف صورة صالح.',
                'avatar.mimes' => 'الصيغ المدعومة هي JPG أو PNG أو WebP.',
                'avatar.max' => 'الحد الأقصى لحجم الصورة هو 3 ميجابايت.',
            ]);

            $disk = (string) config('shagalni.media.public_disk', 'public');
            $previousPath = $user->avatar_path;
            $newPath = $request->file('avatar')->store('avatars/'.$user->id, $disk);

            if ($previousPath && Storage::disk($disk)->exists($previousPath)) {
                Storage::disk($disk)->delete($previousPath);
            }

            $user->update(['avatar_path' => $newPath]);
            $audit->log('settings.avatar_updated', $user, $user);

            return back()->with('status', 'تم تحديث صورتك الشخصية بنجاح.');
        }

        $validated = $request->validate([
            'avatar_asset_id' => ['required', 'integer', 'exists:media_assets,id'],
        ]);

        $asset = MediaAsset::query()
            ->whereKey($validated['avatar_asset_id'])
            ->where('owner_id', $user->id)
            ->where('purpose', MediaPurpose::Avatar)
            ->firstOrFail();

        $user->update(['avatar_path' => $asset->path]);
        $audit->log('settings.avatar_updated', $user, $user);

        return back()->with('status', 'تم تحديث الصورة الشخصية.');
    }

    public function updatePassword(
        SettingsPasswordRequest $request,
        SettingsService $settings,
        RevokeUserSessionsAction $revokeSessions,
        AuditLogger $audit,
    ): RedirectResponse {
        $user = $request->user();
        $cooldownHours = $settings->securityCooldownHours();

        $user->forceFill([
            'password' => $request->validated('password'),
            'password_changed_at' => now(),
            'security_cooldown_until' => $cooldownHours > 0 ? now()->addHours($cooldownHours) : $user->security_cooldown_until,
            'security_cooldown_reason' => $cooldownHours > 0 ? 'تغيير كلمة المرور' : $user->security_cooldown_reason,
        ])->save();

        $revokeSessions->execute($user, $request->session()->getId());
        $audit->log('settings.password_updated', $user, $user);

        return back()->with('status', 'تم تحديث كلمة المرور وتسجيل الخروج من بقية الأجهزة. تم تفعيل قفل أمان مؤقت للسحب لمدة 72 ساعة.');
    }

    public function updatePayout(SettingsPayoutRequest $request, SettingsService $settings, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();
        $cooldownHours = $settings->securityCooldownHours();

        $user->forceFill([
            'payout_method' => $request->validated('payout_method'),
            'payout_details_encrypted' => trim((string) $request->validated('payout_details')),
            'payout_changed_at' => now(),
            'security_cooldown_until' => $cooldownHours > 0 ? now()->addHours($cooldownHours) : $user->security_cooldown_until,
            'security_cooldown_reason' => $cooldownHours > 0 ? 'تحديث بيانات حساب السحب' : $user->security_cooldown_reason,
        ])->save();

        $audit->log('settings.payout_updated', $user, $user);

        return back()->with('status', 'تم تحديث بيانات حساب السحب وتشفيرها. تم تفعيل قفل أمان مؤقت للسحب لمدة 72 ساعة.');
    }

    public function switchRole(Request $request, SwitchUserRoleAction $action): RedirectResponse
    {
        $request->validate([
            'role' => ['required', Rule::in(['client', 'freelancer'])],
        ]);

        $action->execute($request->user(), UserRole::from((string) $request->input('role')));

        return redirect()->route('dashboard')->with('status', 'تم تبديل وضع حسابك بنجاح مع الاحتفاظ بكافة بياناتك.');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $keys = [
            'proposal_new', 'proposal_decision', 'payment', 'message',
            'deal_delivery', 'deal_cancel', 'earnings', 'withdrawal',
            'project_status', 'kyc',
        ];

        $prefs = [];

        foreach ($keys as $key) {
            $prefs[$key] = $request->boolean('prefs.'.$key);
        }

        $request->user()->update(['notification_preferences' => $prefs]);

        return back()->with('status', 'تم حفظ تفضيلات الإشعارات.');
    }

    public function requestEmailChange(Request $request, SendEmailOtpAction $sendOtp): RedirectResponse
    {
        $validated = $request->validate([
            'new_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
        ], [
            'new_email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل.',
        ]);

        $user = $request->user();
        $newEmail = strtolower(trim((string) $validated['new_email']));

        $user->forceFill(['pending_email' => $newEmail])->save();
        $sendOtp->execute($user, $newEmail, 'change_email');

        return back()->with('status', 'تم إرسال رمز تحقق من 6 أرقام إلى بريدك الجديد. يبقى البريد الحالي فعّالًا حتى التأكيد.');
    }

    public function confirmEmailChange(Request $request, VerifyEmailOtpAction $verifyOtp): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $verifyOtp->execute($request->user(), (string) $request->input('code'), 'change_email');

        return back()->with('status', 'تم تحديث بريدك الإلكتروني بنجاح وتسجيل الخروج من بقية الأجهزة.');
    }

    public function logoutAllDevices(Request $request, RevokeUserSessionsAction $revokeSessions, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();
        $revokeSessions->execute($user, $request->session()->getId());
        $audit->log('settings.logout_all_devices', $user, $user);

        return back()->with('status', 'تم تسجيل الخروج من جميع الأجهزة الأخرى.');
    }

    public function revokeSession(Request $request, UserSession $userSession, RevokeUserSessionsAction $revokeSessions): RedirectResponse
    {
        $revokeSessions->revokeSingle($request->user(), $userSession);

        return back()->with('status', 'تم إنهاء الجلسة المحددة.');
    }
}
