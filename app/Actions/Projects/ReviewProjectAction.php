<?php

namespace App\Actions\Projects;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\CacheInvalidator;
use App\Services\Notifier;

class ReviewProjectAction
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly CacheInvalidator $cache,
        private readonly Notifier $notifier,
    ) {}

    public function approve(Project $project, User $admin): Project
    {
        $project->update([
            'status' => ProjectStatus::Open,
            'rejection_reason' => null,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'published_at' => $project->published_at ?? now(),
        ]);

        $this->audit->log('admin.project_approved', $admin, $project);
        $this->cache->invalidateProjects();

        $this->notifier->notify(
            user: $project->client,
            category: 'project_status',
            title: 'تمت الموافقة على مشروعك',
            body: "تم نشر مشروع «{$project->title}» وأصبح متاحًا لاستقبال عروض المستقلين.",
            url: route('projects.show', $project),
            sendEmail: true,
        );

        return $project;
    }

    public function reject(Project $project, User $admin, string $reason): Project
    {
        $project->update([
            'status' => ProjectStatus::Rejected,
            'rejection_reason' => trim($reason),
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        $this->audit->log('admin.project_rejected', $admin, $project, ['reason' => $reason]);
        $this->cache->invalidateProjects();

        $this->notifier->notify(
            user: $project->client,
            category: 'project_status',
            title: 'تم رفض مشروعك',
            body: "تعذّر نشر مشروع «{$project->title}». السبب: {$reason}",
            url: route('client.projects.show', $project),
            sendEmail: true,
        );

        return $project;
    }
}
