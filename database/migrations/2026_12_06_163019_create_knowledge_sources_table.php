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
    Schema::create('knowledge_sources', function (Blueprint $table) {
        $table->id();

        $table->foreignId('chatbot_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('name');
        $table->string('source_type');
        $table->text('source_url')->nullable();
        $table->text('storage_path')->nullable();
        $table->string('mime_type')->nullable();
        $table->unsignedBigInteger('file_size')->nullable();

        $table->string('status')->default('pending');

        $table->json('metadata')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_sources');
    }
};
