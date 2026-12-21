<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_documentation_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->unique()->constrained('projects')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->json('checklist')->nullable();
            $table->text('feedback')->nullable();
            $table->string('review_status', 32)->default('pending_review');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index('review_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_documentation_reviews');
    }
};
