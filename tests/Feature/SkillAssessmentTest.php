<?php

use App\Enums\ProjectStatus;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentSpecialty;
use App\Models\Project;
use App\Models\User;
use App\Models\Wallet;
use Database\Seeders\AssessmentSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('shows the dashboard on homepage when authenticated', function (): void {
    $client = User::factory()->client()->create();
    Wallet::query()->create(['user_id' => $client->id]);

    $this->actingAs($client)
        ->get('/')
        ->assertOk()
        ->assertSee('لوحة العميل');
});

it('allows users to upload an avatar image and persists avatar_path', function (): void {
    Storage::fake('public');
    $user = User::factory()->client()->create();
    Wallet::query()->create(['user_id' => $user->id]);

    $file = UploadedFile::fake()->create('avatar.png', 120, 'image/png');

    $this->actingAs($user)
        ->patch(route('settings.avatar'), ['avatar' => $file])
        ->assertRedirect();

    $user->refresh();
    expect($user->avatar_path)->not->toBeNull();
    Storage::disk('public')->assertExists($user->avatar_path);
});

it('seeds 50 english specialties with questions and enforces 70 percent pass gate for proposals', function (): void {
    $this->seed(AssessmentSeeder::class);

    expect(AssessmentSpecialty::query()->count())->toBe(50)
        ->and(AssessmentQuestion::query()->count())->toBe(250);

    $client = User::factory()->client()->create();
    $freelancer = User::factory()->freelancer()->create(['skill_verified_at' => null]);
    Wallet::query()->create(['user_id' => $client->id]);
    Wallet::query()->create(['user_id' => $freelancer->id]);

    $project = Project::factory()->create(['client_id' => $client->id, 'status' => ProjectStatus::Open]);

    $this->actingAs($freelancer)
        ->post(route('freelancer.proposals.store', $project), [
            'amount' => 200,
            'duration_days' => 10,
            'cover_letter' => 'سأقوم بتنفيذ المشروع بجودة عالية وضمن المدة المحددة وبأفضل الممارسات.',
        ])
        ->assertSessionHasErrors('amount');

    $specialty = AssessmentSpecialty::query()->where('slug', 'laravel')->firstOrFail();

    $this->actingAs($freelancer)
        ->post(route('assessments.start', $specialty))
        ->assertRedirect();

    $attempt = AssessmentAttempt::query()->firstOrFail();
    $questions = AssessmentQuestion::query()->whereIn('id', $attempt->question_ids)->get();

    $wrongAnswers = [];
    foreach ($questions as $q) {
        $wrongAnswers[$q->id] = ($q->correct_index + 1) % 4;
    }

    $this->actingAs($freelancer)
        ->post(route('assessments.attempts.submit', $attempt), ['answers' => $wrongAnswers])
        ->assertRedirect(route('assessments.attempts.show', $attempt));

    expect($attempt->fresh()->passed)->toBeFalse()
        ->and($freelancer->fresh()->hasPassedSkillAssessment())->toBeFalse();

    $this->actingAs($freelancer)
        ->post(route('assessments.start', $specialty))
        ->assertRedirect();

    $passAttempt = AssessmentAttempt::query()->latest('id')->firstOrFail();
    $passQuestions = AssessmentQuestion::query()->whereIn('id', $passAttempt->question_ids)->get();

    $correctAnswers = [];
    foreach ($passQuestions as $i => $q) {
        $correctAnswers[$q->id] = $i < 4 ? $q->correct_index : (($q->correct_index + 1) % 4);
    }

    $this->actingAs($freelancer)
        ->post(route('assessments.attempts.submit', $passAttempt), ['answers' => $correctAnswers])
        ->assertRedirect(route('assessments.attempts.show', $passAttempt));

    expect($passAttempt->fresh()->passed)->toBeTrue()
        ->and($passAttempt->fresh()->score_percent)->toBe(80)
        ->and($freelancer->fresh()->hasPassedSkillAssessment())->toBeTrue();

    $this->actingAs($freelancer)
        ->post(route('freelancer.proposals.store', $project), [
            'amount' => 200,
            'duration_days' => 10,
            'cover_letter' => 'سأقوم بتنفيذ المشروع بجودة عالية وضمن المدة المحددة وبأفضل الممارسات.',
        ])
        ->assertRedirect(route('projects.show', $project));
});
