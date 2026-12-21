<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'support_status')) {
                $table->string('support_status', 20)->default('open')->index()->after('last_message_at');
            }
            if (!Schema::hasColumn('conversations', 'priority')) {
                $table->string('priority', 20)->default('normal')->index()->after('support_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('conversations', 'support_status')) {
                $drops[] = 'support_status';
            }
            if (Schema::hasColumn('conversations', 'priority')) {
                $drops[] = 'priority';
            }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
