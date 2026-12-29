<?php

namespace App\Http\Controllers\Client;

use App\Actions\Proposals\RejectProposalAction;
use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProposalController extends Controller
{
    public function reject(Request $request, Proposal $proposal, RejectProposalAction $action): RedirectResponse
    {
        Gate::authorize('decide', $proposal);

        $action->execute($proposal, $request->user());

        return back()->with('status', 'تم رفض العرض. يظل بإمكانك قبوله لاحقًا ما دام المشروع مفتوحًا.');
    }
}
