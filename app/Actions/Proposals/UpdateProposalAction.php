<?php

namespace App\Actions\Proposals;

use App\Models\Proposal;
use App\Models\User;
use App\Services\AntiCircumventionFilter;
use App\Services\AuditLogger;
use App\Services\SettingsService;
use App\ValueObjects\Money;
use Illuminate\Validation\ValidationException;

class UpdateProposalAction
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly AntiCircumventionFilter $filter,
        private readonly AuditLogger $audit,
    ) {}

    public function execute(Proposal $proposal, User $freelancer, array $data): Proposal
    {
        if (! $proposal->canBeEdited()) {
            throw ValidationException::withMessages([
                'cover_letter' => 'انتهت مهلة تعديل العرض (15 دقيقة) أو تم الرد عليه من قِبل العميل.',
            ]);
        }

        $check = $this->filter->enforceAndRecord($freelancer, (string) $data['cover_letter'], 'proposal', $proposal->project_id);

        if (! $check['allowed']) {
            throw ValidationException::withMessages([
                'cover_letter' => $check['message'],
            ]);
        }

        $amount = Money::fromDecimalString((string) $data['amount']);
        $split = $amount->splitCommission($this->settings->commissionRateBps());

        $proposal->update([
            'amount_cents' => $split['gross_cents'],
            'commission_rate_bps' => $split['commission_rate_bps'],
            'commission_cents' => $split['commission_cents'],
            'net_amount_cents' => $split['net_cents'],
            'duration_days' => (int) $data['duration_days'],
            'cover_letter' => trim($data['cover_letter']),
        ]);

        $this->audit->log('proposal.updated', $freelancer, $proposal);

        return $proposal;
    }
}
