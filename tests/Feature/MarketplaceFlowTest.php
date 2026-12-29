<?php

use App\Enums\ProjectStatus;
use App\Enums\ProposalStatus;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Skill;
use App\Models\User;
use App\Models\Wallet;

it('runs project creation, admin review, proposal submission, anti-circumvention, editing, and rejection', function (): void {
    $skill = Skill::query()->create(['name' => 'Laravel', 'slug' => 'laravel', 'group' => 'برمجة']);
    $client = User::factory()->client()->create();
    $freelancer = User::factory()->freelancer()->create();
    $admin = User::factory()->admin(['review_projects'])->create();
    Wallet::query()->create(['user_id' => $client->id]);
    Wallet::query()->create(['user_id' => $freelancer->id]);

    $this->actingAs($client)
        ->post(route('client.projects.store'), [
            'title' => 'بناء متجر إلكتروني عربي سريع',
            'description' => 'مطلوب تطوير متجر إلكتروني سريع جدًا باستخدام Laravel مع لوحة تحكم عربية وبوابة دفع محلية.',
            'budget_min' => 300,
            'budget_max' => 600,
            'duration_days' => 20,
            'experience_level' => 'intermediate',
            'skills' => [$skill->id],
        ])
        ->assertRedirect();

    $project = Project::query()->firstOrFail();
    expect($project->status)->toBe(ProjectStatus::PendingReview);

    $this->actingAs($freelancer)
        ->get(route('projects.show', $project))
        ->assertForbidden();

    $this->actingAs($admin)
        ->patch(route('admin.projects.approve', $project))
        ->assertRedirect();

    expect($project->fresh()->status)->toBe(ProjectStatus::Open);

    $this->actingAs($freelancer)
        ->post(route('freelancer.proposals.store', $project), [
            'amount' => 400,
            'duration_days' => 15,
            'cover_letter' => 'تواصل معي على واتساب 01012345678 للتفاصيل الكاملة حول المشروع.',
        ])
        ->assertSessionHasErrors('cover_letter');

    expect($freelancer->fresh()->violation_count)->toBe(1);

    $this->actingAs($freelancer)
        ->post(route('freelancer.proposals.store', $project), [
            'amount' => 400,
            'duration_days' => 15,
            'cover_letter' => 'سأقوم ببناء المتجر مع اختبارات كاملة وتحسين السرعة وفق أفضل معايير الأمان والأداء.',
        ])
        ->assertRedirect(route('projects.show', $project));

    $proposal = Proposal::query()->firstOrFail();
    expect($proposal->amount_cents)->toBe(40000)
        ->and($proposal->commission_rate_bps)->toBe(1000)
        ->and($proposal->commission_cents)->toBe(4000)
        ->and($proposal->net_amount_cents)->toBe(36000)
        ->and($proposal->canBeEdited())->toBeTrue();

    $this->actingAs($freelancer)
        ->patch(route('freelancer.proposals.update', $proposal), [
            'amount' => 500,
            'duration_days' => 18,
            'cover_letter' => 'تحديث قيمة العرض لتشمل إعداد بيئة الإنتاج والنسخ الاحتياطي التلقائي واختبارات الأداء.',
        ])
        ->assertRedirect();

    expect($proposal->fresh()->net_amount_cents)->toBe(45000);

    $this->actingAs($client)
        ->post(route('client.proposals.reject', $proposal))
        ->assertRedirect();

    expect($proposal->fresh()->status)->toBe(ProposalStatus::Rejected);
});
