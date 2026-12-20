<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProposalRequest;
use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function index(Request $request)
    {
        $proposals = $request->user()->proposals()
            ->with('project.category')
            ->latest()->paginate(10);

        return view('freelancer.proposals.index', compact('proposals'));
    }

    public function store(ProposalRequest $request, Project $project): RedirectResponse
    {
        abort_unless($project->status === Project::APPROVED, 403, 'المشروع ده مش متاح لاستقبال عروض.');

        $user = $request->user();

        if ($project->proposals()->where('freelancer_id', $user->id)->exists()) {
            return back()->with('error', 'إنت قدمت عرض على المشروع ده قبل كده.');
        }

        $project->proposals()->create($request->validated() + ['freelancer_id' => $user->id]);

        return back()->with('success', 'اتبعت عرضك لصاحب المشروع.');
    }

    public function destroy(Proposal $proposal): RedirectResponse
    {
        abort_unless($proposal->freelancer_id === auth()->id(), 403);
        abort_unless($proposal->status === Proposal::PENDING, 403);

        $proposal->delete();

        return back()->with('success', 'اتسحب العرض.');
    }
}
