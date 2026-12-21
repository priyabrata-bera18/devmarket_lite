<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('developer_payout_accounts', function (Blueprint $table) {
            $table->text('encrypted_account_reference')->nullable()->after('masked_account_reference');
        });
    }

    public function down(): void
    {
        Schema::table('developer_payout_accounts', function (Blueprint $table) {
            $table->dropColumn('encrypted_account_reference');
        });
    }
};
