<?php

use App\Actions\Payments\StartProposalPaymentAction;
use App\Enums\PaymentGateway;
use App\Enums\ProjectStatus;
use App\Enums\ProposalStatus;
use App\Models\Conversation;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use App\Models\Wallet;

it('renders all public pages with 200 status and RTL arabic', function (string $path): void {
    $response = $this->get($path);
    $response->assertOk();
    $response->assertSee('dir="rtl"', false);
})->with([
    '/',
    '/projects',
    '/freelancers',
    '/how-it-works',
    '/pricing',
    '/faq',
    '/about',
    '/escrow',
    '/terms',
    '/privacy',
    '/contact',
]);

it('returns readiness status as JSON', function (): void {
    $this->getJson('/health/ready')
        ->assertOk()
        ->assertJson([
            'status' => 'ready',
            'checks' => [
                'database' => true,
                'cache' => true,
            ],
        ]);
});

it('handles deal chat messaging, anti-circumvention, IDOR denial, and catch-up history', function (): void {
    $client = User::factory()->client()->create();
    $freelancer = User::factory()->freelancer()->create();
    $stranger = User::factory()->client()->create();
    Wallet::query()->create(['user_id' => $client->id, 'available_cents' => 50000]);
    Wallet::query()->create(['user_id' => $freelancer->id]);

    $project = Project::factory()->create(['client_id' => $client->id, 'status' => ProjectStatus::Open]);
    $proposal = Proposal::query()->create([
        'project_id' => $project->id, 'freelancer_id' => $freelancer->id,
        'amount_cents' => 20000, 'commission_rate_bps' => 1000, 'commission_cents' => 2000, 'net_amount_cents' => 18000,
        'duration_days' => 10, 'cover_letter' => 'تنفيذ كامل للمشروع المطلوب.', 'status' => ProposalStatus::Pending, 'editable_until' => now()->addMinutes(15),
    ]);

    app(StartProposalPaymentAction::class)->execute($proposal, $client, PaymentGateway::Wallet, 'CHAT-TEST-1');
    $conversation = Conversation::query()->firstOrFail();

    $this->actingAs($stranger)->get(route('messages.show', $conversation))->assertForbidden();

    $this->actingAs($client)
        ->postJson(route('messages.store', $conversation), ['body' => 'أرسل لي رقمك 01099887766'])
        ->assertUnprocessable();

    $sent = $this->actingAs($client)
        ->postJson(route('messages.store', $conversation), ['body' => 'مرحبًا، لنبدأ بتنفيذ المرحلة الأولى داخل المنصة.'])
        ->assertCreated()
        ->json('message');

    $this->actingAs($freelancer)
        ->getJson(route('messages.history', [$conversation, 'after' => 0]))
        ->assertOk()
        ->assertJsonFragment(['id' => $sent['id']]);
});

it('enforces admin section permissions strictly', function (): void {
    $limitedAdmin = User::factory()->admin(['review_projects'])->create();
    $superAdmin = User::factory()->admin(['*'])->create();

    $this->actingAs($limitedAdmin)->get(route('admin.projects.index'))->assertOk();
    $this->actingAs($limitedAdmin)->get(route('admin.withdrawals.index'))->assertForbidden();
    $this->actingAs($limitedAdmin)->get(route('admin.kyc.index'))->assertForbidden();

    $this->actingAs($superAdmin)->get(route('admin.withdrawals.index'))->assertOk();
    $this->actingAs($superAdmin)->get(route('admin.kyc.index'))->assertOk();
    $this->actingAs($superAdmin)->get(route('admin.payments.index'))->assertOk();
});

it('allows an admin with users permission to promote and demote other users', function (): void {
    $superAdmin = User::factory()->admin(['*'])->create();
    $member = User::factory()->client()->create();

    $this->actingAs($superAdmin)
        ->patch(route('admin.users.role', $member), [
            'role' => 'admin',
            'permissions' => ['review_projects', 'kyc'],
        ])
        ->assertRedirect();

    expect($member->fresh()->isAdmin())->toBeTrue()
        ->and($member->fresh()->hasAdminPermission('review_projects'))->toBeTrue()
        ->and($member->fresh()->hasAdminPermission('withdrawals'))->toBeFalse();

    $this->actingAs($superAdmin)
        ->patch(route('admin.users.role', $member), ['role' => 'client'])
        ->assertRedirect();

    expect($member->fresh()->isAdmin())->toBeFalse()
        ->and($member->fresh()->admin_permissions)->toBeNull();

    $this->actingAs($superAdmin)
        ->patch(route('admin.users.role', $superAdmin), ['role' => 'client'])
        ->assertSessionHasErrors('user');
});
