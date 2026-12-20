<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return match (true) {
            $user->isAdmin() => $this->admin(),
            $user->isClient() => $this->client($user),
            default => $this->freelancer($user),
        };
    }

    private function admin()
    {
        $byStatus = Project::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboards.admin', [
            'byStatus' => $byStatus,
            'clients' => User::where('role', User::ROLE_CLIENT)->count(),
            'freelancers' => User::where('role', User::ROLE_FREELANCER)->count(),
            'latestPending' => Project::with(['client', 'category'])->where('status', Project::PENDING)->latest()->take(5)->get(),
        ]);
    }

    private function client(User $user)
    {
        return view('dashboards.client', [
            'byStatus' => $user->projects()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'newProposals' => Proposal::where('status', Proposal::PENDING)
                ->whereHas('project', fn ($q) => $q->where('client_id', $user->id))->count(),
            'projects' => $user->projects()->with('category')->withCount('proposals')->latest()->take(5)->get(),
        ]);
    }

    private function freelancer(User $user)
    {
        return view('dashboards.freelancer', [
            'byStatus' => $user->proposals()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'jobs' => $user->assignedProjects()->with('client:id,name')->latest()->take(10)->get(),
            'suggested' => Project::approved()->with('category')->withCount('proposals')->latest('approved_at')->take(5)->get(),
        ]);
    }
}
