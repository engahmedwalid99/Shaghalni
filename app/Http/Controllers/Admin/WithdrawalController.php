<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Wallet\ReviewWithdrawalAction;
use App\Enums\WithdrawalStatus;
use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\LedgerEntry;
use App\Models\Payment;
use App\Models\Withdrawal;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', WithdrawalStatus::PendingReview->value);

        $withdrawals = Withdrawal::query()
            ->with(['user:id,name,email,is_verified'])
            ->when($status !== 'all' && WithdrawalStatus::tryFrom($status) !== null, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->cursorPaginate(20)
            ->withQueryString();

        return view('admin.withdrawals.index', compact('withdrawals', 'status'));
    }

    public function show(Request $request, Withdrawal $withdrawal, AuditLogger $audit): View
    {
        $withdrawal->load(['user.wallet', 'reviewer:id,name', 'transferrer:id,name']);
        $user = $withdrawal->user;

        $dealEarnings = Deal::query()
            ->where('freelancer_id', $user->id)
            ->with('project:id,title')
            ->latest('id')
            ->limit(25)
            ->get();

        $deposits = Payment::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(25)
            ->get();

        $history = Withdrawal::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(25)
            ->get();

        $ledger = LedgerEntry::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(40)
            ->get();

        $audit->log('admin.withdrawal_inspected', $request->user(), $withdrawal);

        return view('admin.withdrawals.show', compact('withdrawal', 'user', 'dealEarnings', 'deposits', 'history', 'ledger'));
    }

    public function approve(Request $request, Withdrawal $withdrawal, ReviewWithdrawalAction $action): RedirectResponse
    {
        $action->approve($withdrawal, $request->user());

        return back()->with('status', 'تمت الموافقة على طلب السحب.');
    }

    public function transfer(Request $request, Withdrawal $withdrawal, ReviewWithdrawalAction $action): RedirectResponse
    {
        $action->markTransferred($withdrawal, $request->user(), $request->input('transfer_reference'));

        return back()->with('status', 'تم تسجيل إتمام التحويل وتحديث السجل المالي.');
    }

    public function reject(Request $request, Withdrawal $withdrawal, ReviewWithdrawalAction $action): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:6', 'max:1000'],
        ]);

        $action->reject($withdrawal, $request->user(), (string) $validated['reason']);

        return back()->with('status', 'تم رفض طلب السحب وإرجاع المبلغ لرصيد المستخدم المتاح.');
    }
}
