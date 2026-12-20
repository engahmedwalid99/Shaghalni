<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProposalController extends Controller
{
    public function accept(Proposal $proposal): RedirectResponse
    {
        $project = $this->authorizeOwner($proposal);
        abort_unless($project->status === Project::APPROVED, 403);

        DB::transaction(function () use ($proposal, $project) {
            $proposal->forceFill(['status' => Proposal::ACCEPTED])->save();

            $project->proposals()
                ->where('id', '!=', $proposal->id)
                ->update(['status' => Proposal::REJECTED]);

            $project->forceFill([
                'status' => Project::IN_PROGRESS,
                'freelancer_id' => $proposal->freelancer_id,
            ])->save();
        });

        return back()->with('success', 'اتقبل العرض وبدأ تنفيذ المشروع.');
    }

    public function reject(Proposal $proposal): RedirectResponse
    {
        $this->authorizeOwner($proposal);

        $proposal->forceFill(['status' => Proposal::REJECTED])->save();

        return back()->with('success', 'اترفض العرض.');
    }

    private function authorizeOwner(Proposal $proposal): Project
    {
        $project = $proposal->project;

        abort_unless($project->client_id === auth()->id(), 403);
        abort_unless($proposal->status === Proposal::PENDING, 403);

        return $project;
    }
}
