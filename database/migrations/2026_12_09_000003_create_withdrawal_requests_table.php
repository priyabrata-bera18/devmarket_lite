<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('withdrawal_requests', function (Blueprint $table) {
            $table->id();
            $table->string('withdrawal_number', 40)->unique();
            $table->foreignId('developer_id')->constrained('registrations')->onDelete('restrict');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('INR');
            $table->string('status', 30)->default('pending'); // pending, approved, processing, completed, rejected, failed, reversed
            $table->foreignId('payout_account_id')->constrained('developer_payout_accounts')->onDelete('restrict');
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('set null');
            $table->text('admin_note')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->decimal('available_balance_snapshot', 12, 2)->default(0.00);
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['developer_id', 'status'], 'wr_dev_status_idx');
            $table->index(['status', 'created_at'], 'wr_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawal_requests');
    }
};
