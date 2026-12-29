<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DealStatus;
use App\Enums\KycStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProjectStatus;
use App\Enums\ReportStatus;
use App\Enums\WithdrawalStatus;
use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\KycVerification;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Report;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::query()->count(),
            'pending_projects' => Project::query()->where('status', ProjectStatus::PendingReview)->count(),
            'open_projects' => Project::query()->where('status', ProjectStatus::Open)->count(),
            'active_deals' => Deal::query()->where('status', DealStatus::Active)->count(),
            'pending_kyc' => KycVerification::query()->where('status', KycStatus::Pending)->count(),
            'pending_withdrawals' => Withdrawal::query()->where('status', WithdrawalStatus::PendingReview)->count(),
            'open_reports' => Report::query()->where('status', ReportStatus::Open)->count(),
            'paid_volume_cents' => (int) Payment::query()->where('status', PaymentStatus::Paid)->sum('amount_usd_cents'),
        ];

        $recentPayments = Payment::query()
            ->with('user:id,name,email')
            ->latest('id')
            ->limit(8)
            ->get();

        return view('admin.overview', compact('stats', 'recentPayments'));
    }
}
