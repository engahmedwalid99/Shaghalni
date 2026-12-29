<?php

namespace App\Http\Controllers;

use App\Actions\Wallet\EnsureWalletAction;
use App\Actions\Wallet\RequestWithdrawalAction;
use App\Enums\LedgerStatus;
use App\Enums\LedgerType;
use App\Enums\WithdrawalMethod;
use App\Http\Requests\WithdrawalRequest;
use App\Models\LedgerEntry;
use App\Models\Payment;
use App\Models\Withdrawal;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(Request $request, EnsureWalletAction $wallets, SettingsService $settings): View
    {
        $user = $request->user();
        $wallet = $wallets->execute($user);

        $pendingSchedules = LedgerEntry::query()
            ->where('user_id', $user->id)
            ->where('type', LedgerType::Earning)
            ->where('balance_bucket', 'pending')
            ->where('status', LedgerStatus::Pending)
            ->whereNotIn('id', function ($sub) use ($user): void {
                $sub->select('reversal_of_id')
                    ->from('ledger_entries')
                    ->where('user_id', $user->id)
                    ->where('status', LedgerStatus::Released->value)
                    ->whereNotNull('reversal_of_id');
            })
            ->orderBy('available_at')
            ->limit(20)
            ->get();

        $ledger = LedgerEntry::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->cursorPaginate(20);

        $deposits = Payment::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(15)
            ->get();

        $withdrawals = Withdrawal::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(15)
            ->get();

        return view('wallet.index', [
            'user' => $user,
            'wallet' => $wallet,
            'pendingSchedules' => $pendingSchedules,
            'ledger' => $ledger,
            'deposits' => $deposits,
            'withdrawals' => $withdrawals,
            'methods' => WithdrawalMethod::cases(),
            'minWithdrawalCents' => $settings->withdrawalMinCents(),
            'dailyLimitCents' => $settings->withdrawalDailyLimitCents(),
            'egpRatePiasters' => $settings->egpRatePiasters(),
            'requireKyc' => $settings->requireKycForFirstWithdrawal(),
        ]);
    }

    public function storeWithdrawal(WithdrawalRequest $request, RequestWithdrawalAction $action): RedirectResponse
    {
        $method = WithdrawalMethod::from((string) $request->validated('method'));

        $withdrawal = $action->execute(
            user: $request->user(),
            amountDollars: (string) $request->validated('amount'),
            method: $method,
            accountDetails: (string) $request->validated('account_details'),
            idempotencyKey: $request->validated('idempotency_key'),
        );

        return back()->with('status', "تم إرسال طلب السحب {$withdrawal->reference} وحجز {$withdrawal->formattedAmount()} للمراجعة.");
    }
}
