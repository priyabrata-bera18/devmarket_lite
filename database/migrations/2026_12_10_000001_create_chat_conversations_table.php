<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_conversations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_guard', 20)->default('guest'); // test | admin | guest
            $table->string('user_role', 30)->default('guest');  // buyer | developer | admin | guest
            $table->string('guest_session_id', 120)->nullable();
            $table->string('title', 160)->default('New AI Chat');
            $table->string('status', 20)->default('active');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'user_guard']);
            $table->index(['guest_session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_conversations');
    }
};
