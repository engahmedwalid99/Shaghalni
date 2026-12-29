<?php

namespace Database\Factories;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => Str::lower(Str::random(10)),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('Password123!'),
            'remember_token' => Str::random(10),
            'role' => UserRole::Client,
            'is_active' => true,
            'is_verified' => false,
            'is_top_rated' => false,
            'locale' => 'ar',
        ];
    }

    public function client(): static
    {
        return $this->state(fn (): array => ['role' => UserRole::Client]);
    }

    public function freelancer(): static
    {
        return $this->state(fn (): array => [
            'role' => UserRole::Freelancer,
            'title' => 'مطوّر تطبيقات ويب Laravel',
            'nationality' => 'مصر',
            'hourly_rate_cents' => 2500,
            'bio' => 'خبير في تطوير منصات الويب عالية الأداء والأمان.',
            'skill_verified_at' => now(),
        ]);
    }

    public function verified(): static
    {
        return $this->state(fn (): array => ['is_verified' => true]);
    }

    public function admin(array $permissions = ['*']): static
    {
        return $this->state(fn (): array => [
            'role' => UserRole::Admin,
            'admin_permissions' => $permissions,
            'is_verified' => true,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (): array => ['email_verified_at' => null]);
    }
}
