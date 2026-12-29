<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('password')->nullable()->change();
            $table->string('username', 64)->nullable()->unique()->after('name');
            $table->string('google_id', 128)->nullable()->unique()->after('remember_token');
            $table->string('role', 24)->default('client')->after('google_id');
            $table->json('admin_permissions')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('admin_permissions');
            $table->text('suspended_reason')->nullable()->after('is_active');
            $table->boolean('is_verified')->default(false)->after('suspended_reason');
            $table->boolean('is_top_rated')->default(false)->after('is_verified');
            $table->string('avatar_path', 512)->nullable()->after('is_top_rated');
            $table->string('title', 160)->nullable()->after('avatar_path');
            $table->string('nationality', 64)->nullable()->after('title');
            $table->unsignedBigInteger('hourly_rate_cents')->nullable()->after('nationality');
            $table->text('bio')->nullable()->after('hourly_rate_cents');
            $table->unsignedSmallInteger('rating_avg_x100')->default(0)->after('bio');
            $table->unsignedInteger('rating_count')->default(0)->after('rating_avg_x100');
            $table->unsignedInteger('completed_deals_count')->default(0)->after('rating_count');
            $table->unsignedSmallInteger('client_rating_avg_x100')->default(0)->after('completed_deals_count');
            $table->unsignedInteger('client_rating_count')->default(0)->after('client_rating_avg_x100');
            $table->unsignedInteger('violation_count')->default(0)->after('client_rating_count');
            $table->string('payout_method', 32)->nullable()->after('violation_count');
            $table->text('payout_details_encrypted')->nullable()->after('payout_method');
            $table->timestamp('security_cooldown_until')->nullable()->after('payout_details_encrypted');
            $table->string('security_cooldown_reason', 255)->nullable()->after('security_cooldown_until');
            $table->timestamp('password_changed_at')->nullable()->after('security_cooldown_reason');
            $table->timestamp('email_changed_at')->nullable()->after('password_changed_at');
            $table->timestamp('payout_changed_at')->nullable()->after('email_changed_at');
            $table->unsignedSmallInteger('failed_login_attempts')->default(0)->after('payout_changed_at');
            $table->timestamp('locked_until')->nullable()->after('failed_login_attempts');
            $table->string('pending_email')->nullable()->after('locked_until');
            $table->json('notification_preferences')->nullable()->after('pending_email');
            $table->string('locale', 10)->default('ar')->after('notification_preferences');
            $table->timestamp('last_seen_at')->nullable()->after('locale');

            $table->index(['role', 'is_active'], 'users_role_active_idx');
            $table->index(['role', 'is_active', 'is_verified', 'is_top_rated'], 'users_freelancer_badges_idx');
            $table->index(['role', 'rating_avg_x100', 'completed_deals_count'], 'users_freelancer_rank_idx');
        });

        Schema::create('user_sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('session_id', 191)->unique();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device_label', 120)->nullable();
            $table->timestamp('last_active_at')->nullable()->index();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'revoked_at'], 'user_sessions_user_revoked_idx');
        });

        Schema::create('email_verification_codes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->string('purpose', 32);
            $table->string('code_hash', 128);
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamp('sent_at');
            $table->timestamps();

            $table->index(['user_id', 'purpose', 'consumed_at'], 'email_codes_user_purpose_idx');
        });

        Schema::create('app_settings', function (Blueprint $table): void {
            $table->string('key', 100)->primary();
            $table->text('value');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('updated_at')->nullable();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100)->index();
            $table->string('target_type', 100)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['target_type', 'target_id', 'created_at'], 'audit_target_idx');
            $table->index(['actor_id', 'created_at'], 'audit_actor_idx');
        });

        Schema::create('violations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('context', 32);
            $table->unsignedBigInteger('context_id')->nullable();
            $table->json('detected_types');
            $table->string('severity', 24);
            $table->string('excerpt_masked', 255);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at'], 'violations_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violations');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('email_verification_codes');
        Schema::dropIfExists('user_sessions');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex('users_role_active_idx');
            $table->dropIndex('users_freelancer_badges_idx');
            $table->dropIndex('users_freelancer_rank_idx');
            $table->dropColumn([
                'username', 'google_id', 'role', 'admin_permissions', 'is_active', 'suspended_reason',
                'is_verified', 'is_top_rated', 'avatar_path', 'title', 'nationality', 'hourly_rate_cents',
                'bio', 'rating_avg_x100', 'rating_count', 'completed_deals_count', 'client_rating_avg_x100',
                'client_rating_count', 'violation_count', 'payout_method', 'payout_details_encrypted',
                'security_cooldown_until', 'security_cooldown_reason', 'password_changed_at',
                'email_changed_at', 'payout_changed_at', 'failed_login_attempts', 'locked_until',
                'pending_email', 'notification_preferences', 'locale', 'last_seen_at',
            ]);
        });
    }
};
