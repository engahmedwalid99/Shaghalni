<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;

class ProposalPolicy
{
    public function create(User $user, Project $project): bool
    {
        return $user->isFreelancer()
            && $user->is_active
            && $project->client_id !== $user->id
            && $project->canAcceptProposals();
    }

    public function update(User $user, Proposal $proposal): bool
    {
        return $user->isFreelancer()
            && $proposal->freelancer_id === $user->id
            && $proposal->canBeEdited();
    }

    public function decide(User $user, Proposal $proposal): bool
    {
        return $user->id === $proposal->project->client_id
            && $proposal->project->canAcceptProposals();
    }
}
