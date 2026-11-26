<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects')->restrictOnDelete();
            $table->foreignId('developer_id')->constrained('registrations')->restrictOnDelete();
            $table->string('project_title_snapshot');
            $table->decimal('unit_price', 10, 2);
            $table->string('currency', 3)->default('INR');
            $table->timestamps();

            $table->unique(['order_id', 'project_id']);
            $table->index('project_id');
            $table->index('developer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
