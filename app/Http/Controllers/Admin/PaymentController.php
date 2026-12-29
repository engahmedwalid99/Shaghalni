<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Models\Violation;
use App\Services\AuditLogger;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request, SettingsService $settings): View
    {
        $status = trim((string) $request->query('status', ''));

        $payments = Payment::query()
            ->with(['user:id,name,email', 'project:id,title'])
            ->when($status !== '' && PaymentStatus::tryFrom($status) !== null, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->cursorPaginate(25)
            ->withQueryString();

        $events = PaymentEvent::query()->latest('id')->limit(15)->get();
        $violations = Violation::query()->with('user:id,name,email')->latest('id')->limit(15)->get();
        $auditLogs = AuditLog::query()->with('actor:id,name')->latest('id')->limit(20)->get();

        $platformSettings = [
            'commission_rate_bps' => $settings->commissionRateBps(),
            'egp_rate_piasters' => $settings->egpRatePiasters(),
            'earnings_hold_business_days' => $settings->holdBusinessDays(),
            'withdrawal_min_cents' => $settings->withdrawalMinCents(),
            'withdrawal_daily_limit_cents' => $settings->withdrawalDailyLimitCents(),
            'security_cooldown_hours' => $settings->securityCooldownHours(),
            'require_kyc_for_first_withdrawal' => $settings->requireKycForFirstWithdrawal(),
        ];

        return view('admin.payments.index', compact('payments', 'events', 'violations', 'auditLogs', 'status', 'platformSettings'));
    }

    public function updateSettings(Request $request, SettingsService $settings, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'commission_rate_bps' => ['required', 'integer', 'min:0', 'max:5000'],
            'egp_rate_piasters' => ['required', 'integer', 'min:100', 'max:500000'],
            'earnings_hold_business_days' => ['required', 'integer', 'min:0', 'max:90'],
            'withdrawal_min_cents' => ['required', 'integer', 'min:100', 'max:100000'],
            'withdrawal_daily_limit_cents' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'security_cooldown_hours' => ['required', 'integer', 'min:0', 'max:720'],
            'require_kyc_for_first_withdrawal' => ['nullable', 'boolean'],
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'require_kyc_for_first_withdrawal') {
                continue;
            }

            $settings->set($key, (int) $value, $request->user()->id);
        }

        $settings->set('require_kyc_for_first_withdrawal', $request->boolean('require_kyc_for_first_withdrawal'), $request->user()->id);
        $audit->log('admin.settings_updated', $request->user(), null, $validated);

        return back()->with('status', 'تم حفظ إعدادات المنصة المالية بنجاح.');
    }
}
