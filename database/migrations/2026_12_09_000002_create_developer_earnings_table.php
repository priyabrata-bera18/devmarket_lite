<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('developer_earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('developer_id')->constrained('registrations')->onDelete('restrict');
            $table->foreignId('order_id')->constrained('orders')->onDelete('restrict');
            $table->foreignId('order_item_id')->constrained('order_items')->onDelete('restrict');
            $table->string('entry_type', 30)->default('sale'); // sale, refund, reversal, adjustment
            $table->decimal('gross_amount', 12, 2);
            $table->decimal('commission_rate', 5, 2)->default(15.00);
            $table->decimal('commission_amount', 12, 2)->default(0.00);
            $table->decimal('net_amount', 12, 2);
            $table->string('currency', 10)->default('INR');
            $table->string('reference', 120)->nullable();
            $table->timestamps();

            $table->unique(['order_item_id', 'entry_type'], 'dev_earnings_item_type_unique');
            $table->index(['developer_id', 'currency', 'entry_type'], 'dev_earnings_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('developer_earnings');
    }
};
