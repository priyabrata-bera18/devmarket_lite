<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('announcements')) {
            Schema::create('announcements', function (Blueprint $table) {
                $table->id();
                $table->string('title', 140);
                $table->text('message');
                $table->string('type', 40)->default('general_announcement');
                $table->string('audience', 30)->default('everyone'); // everyone | buyers | developers | user
                $table->unsignedBigInteger('target_user_id')->nullable()->index();
                $table->string('display_location', 20)->default('banner'); // banner | bell | both
                $table->string('priority', 20)->default('normal'); // normal | important | urgent
                $table->string('action_url', 255)->nullable();
                $table->timestamp('starts_at')->nullable()->index();
                $table->timestamp('expires_at')->nullable()->index();
                $table->boolean('is_dismissible')->default(true);
                $table->string('status', 20)->default('draft')->index(); // draft | scheduled | published
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
