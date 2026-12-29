<?php

namespace Database\Factories;

use App\Enums\ExperienceLevel;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $title = 'تطوير نظام إدارة مهام ومشاريع متكامل للشركات';

        return [
            'client_id' => User::factory()->client(),
            'title' => $title,
            'slug' => 'project-'.Str::lower(Str::random(10)),
            'description' => 'نحتاج إلى مطوّر محترف لبناء نظام متكامل لإدارة المهام والمشاريع بواجهة عربية سهلة الاستخدام وسريعة الأداء مع تقارير دورية.',
            'budget_min_cents' => 15000,
            'budget_max_cents' => 45000,
            'duration_days' => 21,
            'experience_level' => ExperienceLevel::Intermediate,
            'status' => ProjectStatus::Open,
            'published_at' => now(),
        ];
    }

    public function pendingReview(): static
    {
        return $this->state(fn (): array => [
            'status' => ProjectStatus::PendingReview,
            'published_at' => null,
        ]);
    }
}
