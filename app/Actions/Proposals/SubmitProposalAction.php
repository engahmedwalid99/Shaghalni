<?php

namespace App\Actions\Proposals;

use App\Enums\ProposalStatus;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use App\Services\AntiCircumventionFilter;
use App\Services\AuditLogger;
use App\Services\Notifier;
use App\Services\SettingsService;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubmitProposalAction
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly AntiCircumventionFilter $filter,
        private readonly AuditLogger $audit,
        private readonly Notifier $notifier,
    ) {}

    public function execute(Project $project, User $freelancer, array $data): Proposal
    {
        if (! $project->canAcceptProposals()) {
            throw ValidationException::withMessages([
                'amount' => 'هذا المشروع لا يستقبل عروضًا حاليًا.',
            ]);
        }

        if ($project->client_id === $freelancer->id) {
            throw ValidationException::withMessages([
                'amount' => 'لا يمكنك تقديم عرض على مشروعك الخاص.',
            ]);
        }

        if (! $freelancer->hasPassedSkillAssessment()) {
            throw ValidationException::withMessages([
                'amount' => 'يجب اجتياز اختبار التحقق من الخبرة (70% على الأقل في تخصصك) قبل تقديم العروض.',
            ]);
        }

        $exists = Proposal::query()
            ->where('project_id', $project->id)
            ->where('freelancer_id', $freelancer->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'amount' => 'لقد قدّمت عرضًا على هذا المشروع مسبقًا.',
            ]);
        }

        $check = $this->filter->enforceAndRecord($freelancer, (string) $data['cover_letter'], 'proposal', $project->id);

        if (! $check['allowed']) {
            throw ValidationException::withMessages([
                'cover_letter' => $check['message'],
            ]);
        }

        $amount = Money::fromDecimalString((string) $data['amount']);
        $rateBps = $this->settings->commissionRateBps();
        $split = $amount->splitCommission($rateBps);
        $editMinutes = (int) config('shagalni.proposal_edit_window_minutes', 15);

        $proposal = DB::transaction(function () use ($project, $freelancer, $data, $split, $editMinutes): Proposal {
            $proposal = Proposal::query()->create([
                'project_id' => $project->id,
                'freelancer_id' => $freelancer->id,
                'amount_cents' => $split['gross_cents'],
                'commission_rate_bps' => $split['commission_rate_bps'],
                'commission_cents' => $split['commission_cents'],
                'net_amount_cents' => $split['net_cents'],
                'duration_days' => (int) $data['duration_days'],
                'cover_letter' => trim($data['cover_letter']),
                'status' => ProposalStatus::Pending,
                'editable_until' => now()->addMinutes($editMinutes),
            ]);

            $project->increment('proposals_count');

            $this->audit->log('proposal.submitted', $freelancer, $proposal, [
                'project_id' => $project->id,
                'amount_cents' => $split['gross_cents'],
                'commission_rate_bps' => $split['commission_rate_bps'],
                'net_amount_cents' => $split['net_cents'],
            ]);

            return $proposal;
        });

        $this->notifier->notify(
            user: $project->client,
            category: 'proposal_new',
            title: 'عرض جديد على مشروعك',
            body: "قدّم {$freelancer->name} عرضًا بقيمة {$proposal->formattedAmount()} على مشروع «{$project->title}».",
            url: route('client.projects.show', $project),
            sendEmail: false,
        );

        return $proposal;
    }
}
