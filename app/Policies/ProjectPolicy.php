<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Project $project): bool
    {
        if (in_array($project->status->value, ['open', 'in_progress', 'completed', 'closed'], true)) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $project->client_id === $user->id || $user->hasAdminPermission('review_projects');
    }

    public function create(User $user): bool
    {
        return $user->isClient() && $user->is_active;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->isClient() && $project->client_id === $user->id && $project->canBeEditedByClient();
    }

    public function toggleStatus(User $user, Project $project): bool
    {
        return $user->isClient() && $project->client_id === $user->id && $project->accepted_proposal_id === null;
    }

    public function manageProposals(User $user, Project $project): bool
    {
        return $project->client_id === $user->id;
    }
}
