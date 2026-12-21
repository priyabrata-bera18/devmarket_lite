<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payout_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('withdrawal_request_id')->constrained('withdrawal_requests')->onDelete('restrict');
            $table->string('provider', 50)->default('sandbox');
            $table->string('provider_payout_id', 120)->nullable()->unique();
            $table->string('idempotency_key', 120)->unique();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('INR');
            $table->string('status', 30)->default('initiated'); // initiated, processing, completed, failed, reversed
            $table->string('failure_reason', 255)->nullable();
            $table->string('provider_reference', 120)->nullable();
            $table->timestamp('initiated_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['withdrawal_request_id', 'status'], 'pt_wr_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_transactions');
    }
};
