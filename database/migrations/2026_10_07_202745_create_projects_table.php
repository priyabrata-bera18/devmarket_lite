<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('developer_id');
            $table->unsignedBigInteger('category_id');

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('description')->nullable();

            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('INR');

            $table->string('thumbnail')->nullable();
            $table->string('demo_url')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'inactive'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
