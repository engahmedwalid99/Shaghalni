<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_specialties', function (Blueprint $table): void {
            $table->id();
            $table->string('name_ar', 140);
            $table->string('name_en', 140);
            $table->string('slug', 160)->unique();
            $table->string('category_ar', 100)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('assessment_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('specialty_id')->constrained('assessment_specialties')->cascadeOnDelete();
            $table->text('question');
            $table->json('options');
            $table->unsignedTinyInteger('correct_index');
            $table->string('difficulty', 16)->default('medium');
            $table->timestamps();

            $table->index(['specialty_id', 'difficulty'], 'assessment_q_spec_diff_idx');
        });

        Schema::create('assessment_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialty_id')->constrained('assessment_specialties')->cascadeOnDelete();
            $table->json('question_ids');
            $table->json('answers')->nullable();
            $table->unsignedTinyInteger('correct_count')->default(0);
            $table->unsignedTinyInteger('total_count')->default(0);
            $table->unsignedTinyInteger('score_percent')->default(0);
            $table->boolean('passed')->default(false)->index();
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'passed'], 'assessment_att_user_passed_idx');
            $table->index(['user_id', 'specialty_id', 'id'], 'assessment_att_user_spec_idx');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->timestamp('skill_verified_at')->nullable()->after('is_top_rated');
            $table->foreignId('verified_specialty_id')->nullable()->after('skill_verified_at')->constrained('assessment_specialties')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('verified_specialty_id');
            $table->dropColumn('skill_verified_at');
        });

        Schema::dropIfExists('assessment_attempts');
        Schema::dropIfExists('assessment_questions');
        Schema::dropIfExists('assessment_specialties');
    }
};
