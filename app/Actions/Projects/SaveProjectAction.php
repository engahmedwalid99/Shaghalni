<?php

namespace App\Actions\Projects;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\CacheInvalidator;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaveProjectAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly CacheInvalidator $cache,
    ) {}

    public function create(User $client, array $data): Project
    {
        return DB::transaction(function () use ($client, $data): Project {
            $minCents = Money::fromDecimalString((string) $data['budget_min'])->toCents();
            $maxCents = Money::fromDecimalString((string) $data['budget_max'])->toCents();

            $project = Project::query()->create([
                'client_id' => $client->id,
                'title' => trim($data['title']),
                'slug' => Str::slug(mb_substr($data['title'], 0, 60)).'-'.Str::lower(Str::random(8)),
                'description' => trim($data['description']),
                'budget_min_cents' => $minCents,
                'budget_max_cents' => $maxCents,
                'duration_days' => (int) $data['duration_days'],
                'deadline_at' => $data['deadline_at'] ?? null,
                'experience_level' => $data['experience_level'],
                'status' => ProjectStatus::PendingReview,
            ]);

            if (! empty($data['skills'])) {
                $project->skills()->sync($data['skills']);
            }

            $this->audit->log('project.created', $client, $project, [
                'budget_min_cents' => $minCents,
                'budget_max_cents' => $maxCents,
            ]);

            $this->cache->invalidateProjects();

            return $project;
        });
    }

    public function update(Project $project, User $client, array $data): Project
    {
        return DB::transaction(function () use ($project, $client, $data): Project {
            $minCents = Money::fromDecimalString((string) $data['budget_min'])->toCents();
            $maxCents = Money::fromDecimalString((string) $data['budget_max'])->toCents();

            $nextStatus = $project->status === ProjectStatus::Rejected
                ? ProjectStatus::PendingReview
                : $project->status;

            $project->update([
                'title' => trim($data['title']),
                'description' => trim($data['description']),
                'budget_min_cents' => $minCents,
                'budget_max_cents' => $maxCents,
                'duration_days' => (int) $data['duration_days'],
                'deadline_at' => $data['deadline_at'] ?? null,
                'experience_level' => $data['experience_level'],
                'status' => $nextStatus,
                'rejection_reason' => $nextStatus === ProjectStatus::PendingReview ? null : $project->rejection_reason,
            ]);

            if (array_key_exists('skills', $data)) {
                $project->skills()->sync($data['skills'] ?? []);
            }

            $this->audit->log('project.updated', $client, $project);
            $this->cache->invalidateProjects();

            return $project->fresh() ?? $project;
        });
    }
}
