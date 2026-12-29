<?php

namespace App\Actions\Proposals;

use App\Enums\ProposalStatus;
use App\Models\Proposal;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Notifier;
use Illuminate\Validation\ValidationException;

class RejectProposalAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function execute(Proposal $proposal, User $client): Proposal
    {
        if ($proposal->status === ProposalStatus::Accepted) {
            throw ValidationException::withMessages([
                'proposal' => 'لا يمكن رفض عرض تم قبوله بالفعل.',
            ]);
        }

        $proposal->update([
            'status' => ProposalStatus::Rejected,
            'client_responded_at' => now(),
        ]);

        $this->audit->log('proposal.rejected', $client, $proposal, [
            'project_id' => $proposal->project_id,
        ]);

        $this->notifier->notify(
            user: $proposal->freelancer,
            category: 'proposal_decision',
            title: 'تم رفض عرضك',
            body: "قام العميل برفض عرضك على مشروع «{$proposal->project->title}». يمكن للعميل قبوله لاحقًا ما دام المشروع مفتوحًا.",
            url: route('freelancer.proposals.index'),
            sendEmail: false,
        );

        return $proposal;
    }
}
