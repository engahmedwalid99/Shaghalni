<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('available_cents')->default(0);
            $table->unsignedBigInteger('pending_cents')->default(0);
            $table->unsignedBigInteger('held_withdrawal_cents')->default(0);
            $table->unsignedBigInteger('total_earned_cents')->default(0);
            $table->unsignedBigInteger('total_withdrawn_cents')->default(0);
            $table->unsignedBigInteger('total_deposited_cents')->default(0);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('purpose', 32);
            $table->foreignId('project_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('proposal_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('gateway', 24);
            $table->string('reference', 128)->unique();
            $table->string('idempotency_key', 128)->nullable()->unique();
            $table->string('gateway_order_id', 191)->nullable()->index();
            $table->string('gateway_transaction_id', 191)->nullable()->index();
            $table->unsignedBigInteger('amount_usd_cents');
            $table->string('currency_charged', 3);
            $table->unsignedInteger('exchange_rate_piasters')->nullable();
            $table->unsignedBigInteger('amount_charged_minor');
            $table->string('status', 24)->default('pending')->index();
            $table->text('checkout_url')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'id'], 'payments_user_status_idx');
            $table->index(['proposal_id', 'status'], 'payments_proposal_status_idx');
        });

        Schema::create('payment_events', function (Blueprint $table): void {
            $table->id();
            $table->string('gateway', 24);
            $table->string('event_key', 191);
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type', 64);
            $table->boolean('signature_valid')->default(false);
            $table->string('status', 24)->default('received')->index();
            $table->json('payload')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['gateway', 'event_key'], 'payment_events_gateway_key_unique');
        });

        Schema::create('ledger_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('wallet_id')->constrained()->restrictOnDelete();
            $table->string('type', 24);
            $table->string('direction', 12);
            $table->unsignedBigInteger('amount_cents');
            $table->string('balance_bucket', 24);
            $table->string('status', 24)->index();
            $table->string('reference', 191)->index();
            $table->string('idempotency_key', 191)->unique();
            $table->string('related_type', 100)->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->foreignId('reversal_of_id')->nullable()->constrained('ledger_entries')->restrictOnDelete();
            $table->timestamp('available_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->string('description', 255);
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'type', 'created_at'], 'ledger_user_type_idx');
            $table->index(['status', 'available_at'], 'ledger_pending_release_idx');
        });

        Schema::create('withdrawals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('wallet_id')->constrained()->restrictOnDelete();
            $table->string('reference', 128)->unique();
            $table->string('idempotency_key', 128)->nullable()->unique();
            $table->unsignedBigInteger('amount_cents');
            $table->string('method', 32);
            $table->text('account_details_encrypted');
            $table->string('status', 24)->default('pending_review')->index();
            $table->boolean('requires_enhanced_review')->default(false);
            $table->text('rejection_reason')->nullable();
            $table->string('transfer_reference', 191)->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('transferred_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('transferred_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'id'], 'withdrawals_user_status_idx');
            $table->index(['status', 'created_at'], 'withdrawals_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('payment_events');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('wallets');
    }
};
