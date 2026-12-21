<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('registrations')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['buyer_id', 'project_id'], 'wishlists_buyer_project_unique');
            $table->index('buyer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
