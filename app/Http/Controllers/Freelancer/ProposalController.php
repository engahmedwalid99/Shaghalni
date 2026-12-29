<?php

namespace App\Http\Controllers\Freelancer;

use App\Actions\Proposals\SubmitProposalAction;
use App\Actions\Proposals\UpdateProposalAction;
use App\Enums\ProposalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProposalRequest;
use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProposalController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));

        $proposals = $request->user()->proposals()
            ->with([
                'project:id,client_id,title,slug,status,budget_min_cents,budget_max_cents',
                'project.client:id,name,is_verified',
                'deal.conversation:id,deal_id',
            ])
            ->when($status !== '' && ProposalStatus::tryFrom($status) !== null, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->cursorPaginate(15)
            ->withQueryString();

        return view('freelancer.proposals.index', compact('proposals', 'status'));
    }

    public function store(ProposalRequest $request, Project $project, SubmitProposalAction $action): RedirectResponse
    {
        Gate::authorize('create', [Proposal::class, $project]);

        $action->execute($project, $request->user(), $request->validated());

        return redirect()->route('projects.show', $project)
            ->with('status', 'تم إرسال عرضك بنجاح! يمكنك تعديله خلال 15 دقيقة ما لم يرد العميل.');
    }

    public function update(ProposalRequest $request, Proposal $proposal, UpdateProposalAction $action): RedirectResponse
    {
        Gate::authorize('update', $proposal);

        $action->execute($proposal, $request->user(), $request->validated());

        return back()->with('status', 'تم تعديل عرضك بنجاح.');
    }
}
