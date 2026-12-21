<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('developer_payout_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('developer_id')->constrained('registrations')->onDelete('cascade');
            $table->string('provider', 50)->default('razorpayx');
            $table->string('provider_account_reference', 120)->nullable();
            $table->string('account_holder_name', 150);
            $table->string('account_type', 40)->default('bank_account'); // bank_account, vpa
            $table->string('masked_account_reference', 100);
            $table->string('ifsc_or_routing', 40)->nullable();
            $table->string('verification_status', 30)->default('verified'); // pending, verified, rejected
            $table->boolean('is_default')->default(true);
            $table->timestamps();

            $table->index(['developer_id', 'verification_status'], 'dpa_dev_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('developer_payout_accounts');
    }
};
