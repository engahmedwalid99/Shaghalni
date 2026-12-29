<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->string('group', 80)->nullable()->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('skill_user', function (Blueprint $table): void {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'skill_id']);
            $table->index(['skill_id', 'user_id'], 'skill_user_reverse_idx');
        });

        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->text('description');
            $table->unsignedBigInteger('budget_min_cents');
            $table->unsignedBigInteger('budget_max_cents');
            $table->unsignedSmallInteger('duration_days');
            $table->date('deadline_at')->nullable();
            $table->string('experience_level', 24)->index();
            $table->string('status', 24)->default('pending_review')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedBigInteger('accepted_proposal_id')->nullable()->unique();
            $table->unsignedInteger('proposals_count')->default(0);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['status', 'published_at', 'id'], 'projects_public_feed_idx');
            $table->index(['status', 'experience_level', 'budget_min_cents', 'budget_max_cents'], 'projects_filter_idx');
            $table->index(['client_id', 'status', 'id'], 'projects_client_idx');

            if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $table->fullText(['title', 'description'], 'projects_search_fulltext');
            }
        });

        Schema::create('project_skill', function (Blueprint $table): void {
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->primary(['project_id', 'skill_id']);
            $table->index(['skill_id', 'project_id'], 'project_skill_reverse_idx');
        });

        Schema::create('proposals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('freelancer_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('amount_cents');
            $table->unsignedSmallInteger('commission_rate_bps');
            $table->unsignedBigInteger('commission_cents');
            $table->unsignedBigInteger('net_amount_cents');
            $table->unsignedSmallInteger('duration_days');
            $table->text('cover_letter');
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('client_responded_at')->nullable();
            $table->timestamp('editable_until');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'freelancer_id'], 'proposals_project_freelancer_unique');
            $table->index(['freelancer_id', 'status', 'id'], 'proposals_freelancer_idx');
            $table->index(['project_id', 'status', 'id'], 'proposals_project_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposals');
        Schema::dropIfExists('project_skill');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('skill_user');
        Schema::dropIfExists('skills');
    }
};
