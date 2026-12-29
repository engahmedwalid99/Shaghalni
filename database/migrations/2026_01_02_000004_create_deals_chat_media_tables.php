<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('purpose', 32)->index();
            $table->string('disk', 32);
            $table->string('path', 512)->unique();
            $table->string('thumbnail_path', 512)->nullable();
            $table->string('original_name', 255);
            $table->string('declared_mime', 100);
            $table->string('detected_mime', 100)->nullable();
            $table->unsignedBigInteger('size_bytes');
            $table->string('sha256', 64)->nullable();
            $table->string('status', 24)->default('pending_upload')->index();
            $table->boolean('is_private')->default(true);
            $table->string('rejection_reason', 255)->nullable();
            $table->timestamp('retain_until')->nullable()->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['owner_id', 'purpose', 'status'], 'media_owner_purpose_idx');
        });

        Schema::create('kyc_verifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('front_asset_id')->constrained('media_assets')->restrictOnDelete();
            $table->foreignId('back_asset_id')->constrained('media_assets')->restrictOnDelete();
            $table->foreignId('selfie_asset_id')->constrained('media_assets')->restrictOnDelete();
            $table->string('status', 24)->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('retention_delete_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'status', 'id'], 'kyc_user_status_idx');
        });

        Schema::create('deals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('proposal_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('payment_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('freelancer_id')->constrained('users')->restrictOnDelete();
            $table->unsignedBigInteger('gross_amount_cents');
            $table->unsignedSmallInteger('commission_rate_bps');
            $table->unsignedBigInteger('commission_cents');
            $table->unsignedBigInteger('net_amount_cents');
            $table->string('status', 24)->default('active')->index();
            $table->string('pending_action', 24)->nullable();
            $table->foreignId('pending_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('pending_at')->nullable();
            $table->text('pending_note')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('earnings_available_at')->nullable();
            $table->timestamp('earnings_released_at')->nullable();
            $table->timestamps();

            $table->index(['client_id', 'status', 'id'], 'deals_client_idx');
            $table->index(['freelancer_id', 'status', 'id'], 'deals_freelancer_idx');
        });

        Schema::create('conversations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('deal_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('freelancer_id')->constrained('users')->restrictOnDelete();
            $table->unsignedBigInteger('last_message_id')->nullable();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->unsignedBigInteger('client_last_read_message_id')->nullable();
            $table->unsignedBigInteger('freelancer_last_read_message_id')->nullable();
            $table->unsignedInteger('client_unread_count')->default(0);
            $table->unsignedInteger('freelancer_unread_count')->default(0);
            $table->timestamps();

            $table->index(['client_id', 'last_message_at'], 'conv_client_recent_idx');
            $table->index(['freelancer_id', 'last_message_at'], 'conv_freelancer_recent_idx');
        });

        Schema::create('messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 24)->default('text');
            $table->text('body')->nullable();
            $table->foreignId('attachment_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->boolean('is_flagged')->default(false);
            $table->string('system_event', 64)->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['conversation_id', 'id'], 'messages_conv_cursor_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('deals');
        Schema::dropIfExists('kyc_verifications');
        Schema::dropIfExists('media_assets');
    }
};
