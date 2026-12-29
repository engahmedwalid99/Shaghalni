<?php

use App\Actions\Auth\SendEmailOtpAction;
use App\Actions\Auth\VerifyEmailOtpAction;
use App\Enums\UserRole;
use App\Mail\PasswordResetMail;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

it('registers a user directly without email OTP verification, enforces security headers, and supports role switching', function (): void {
    $response = $this->post(route('register'), [
        'name' => 'خالد العتيبي',
        'email' => 'khaled@example.com',
        'role' => 'client',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
        'terms' => '1',
    ]);

    $response->assertRedirect(route('dashboard'));
    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('Content-Security-Policy');

    $user = User::query()->where('email', 'khaled@example.com')->firstOrFail();
    expect($user->role)->toBe(UserRole::Client)
        ->and($user->email_verified_at)->not->toBeNull()
        ->and(Wallet::query()->where('user_id', $user->id)->exists())->toBeTrue();

    $this->actingAs($user)
        ->post(route('settings.role'), ['role' => 'freelancer'])
        ->assertRedirect(route('dashboard'));

    expect($user->fresh()->role)->toBe(UserRole::Freelancer);
});

it('enforces OTP resend cooldown and max 5 verification attempts', function (): void {
    Mail::fake();
    $user = User::factory()->unverified()->create();

    $send = app(SendEmailOtpAction::class);
    $verify = app(VerifyEmailOtpAction::class);

    $send->execute($user, $user->email, 'verify_email');

    expect(fn () => $send->execute($user, $user->email, 'verify_email'))
        ->toThrow(ValidationException::class);

    for ($i = 1; $i <= 5; $i++) {
        expect(fn () => $verify->execute($user, '000000', 'verify_email'))
            ->toThrow(ValidationException::class);
    }

    $latest = $user->emailCodes()->latest('id')->first();
    expect($latest?->consumed_at)->not->toBeNull()
        ->and($latest?->attempts)->toBe(5);
});

it('locks user account after repeated failed logins', function (): void {
    $user = User::factory()->create(['password' => 'CorrectPass123!']);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPass999!',
        ]);
    }

    expect($user->fresh()->isLocked())->toBeTrue();

    $this->travel(2)->minutes();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'CorrectPass123!',
    ])->assertSessionHasErrors('email');
});

it('supports signed password reset and activates 72h withdrawal cooldown', function (): void {
    Mail::fake();
    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHas('status');

    $resetUrl = null;
    Mail::assertQueued(PasswordResetMail::class, function (PasswordResetMail $mail) use (&$resetUrl): bool {
        $resetUrl = $mail->resetUrl;

        return true;
    });

    expect($resetUrl)->not->toBeNull();

    $this->post($resetUrl, [
        'password' => 'NewSecurePass456!',
        'password_confirmation' => 'NewSecurePass456!',
    ])->assertRedirect(route('login'));

    expect($user->fresh()->isInWithdrawalCooldown())->toBeTrue();
});
