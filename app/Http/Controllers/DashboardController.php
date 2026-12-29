<?php

namespace App\Http\Controllers;

use App\Actions\Wallet\EnsureWalletAction;
use App\Enums\DealStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\LedgerEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, EnsureWalletAction $wallets): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.overview');
        }

        $wallet = $wallets->execute($user);
        $unreadNotifications = $user->unreadNotifications()->count();
        $recentLedger = LedgerEntry::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(6)
            ->get();

        if ($user->isClient()) {
            $unreadMessages = (int) Conversation::query()
                ->where('client_id', $user->id)
                ->sum('client_unread_count');

            $activeDeals = Deal::query()
                ->where('client_id', $user->id)
                ->where('status', DealStatus::Active)
                ->with(['project:id,title', 'freelancer:id,name', 'conversation:id,deal_id'])
                ->latest('id')
                ->limit(5)
                ->get();

            $recentProjects = $user->projects()
                ->select(['id', 'title', 'status', 'budget_min_cents', 'budget_max_cents', 'proposals_count', 'created_at'])
                ->latest('id')
                ->limit(5)
                ->get();

            return view('dashboards.client', [
                'user' => $user,
                'wallet' => $wallet,
                'unreadMessages' => $unreadMessages,
                'unreadNotifications' => $unreadNotifications,
                'activeDeals' => $activeDeals,
                'recentProjects' => $recentProjects,
                'recentLedger' => $recentLedger,
                'projectsCount' => $user->projects()->count(),
                'completedDealsCount' => $user->clientDeals()->where('status', DealStatus::Completed)->count(),
            ]);
        }

        $unreadMessages = (int) Conversation::query()
            ->where('freelancer_id', $user->id)
            ->sum('freelancer_unread_count');

        $activeDeals = Deal::query()
            ->where('freelancer_id', $user->id)
            ->where('status', DealStatus::Active)
            ->with(['project:id,title', 'client:id,name', 'conversation:id,deal_id'])
            ->latest('id')
            ->limit(5)
            ->get();

        $recentProposals = $user->proposals()
            ->with('project:id,title,status,budget_min_cents,budget_max_cents')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboards.freelancer', [
            'user' => $user,
            'wallet' => $wallet,
            'unreadMessages' => $unreadMessages,
            'unreadNotifications' => $unreadNotifications,
            'activeDeals' => $activeDeals,
            'recentProposals' => $recentProposals,
            'recentLedger' => $recentLedger,
            'proposalsCount' => $user->proposals()->count(),
            'completedDealsCount' => $user->freelancerDeals()->where('status', DealStatus::Completed)->count(),
        ]);
    }
}
