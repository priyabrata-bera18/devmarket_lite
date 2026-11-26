<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('b2_multipart_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('developer_id')->constrained('registrations')->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->string('upload_id', 255)->index();
            $table->string('object_key', 500)->unique();
            $table->string('client_filename', 255);
            $table->unsignedBigInteger('file_size');
            $table->unsignedInteger('part_size');
            $table->unsignedInteger('total_parts');
            $table->enum('status', ['initiated', 'uploading', 'completed', 'aborted', 'expired'])->default('initiated')->index();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('consumed_at')->nullable()->index();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('b2_multipart_uploads');
    }
};
