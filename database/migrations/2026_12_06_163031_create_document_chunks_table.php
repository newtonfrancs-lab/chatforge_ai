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
    Schema::create('document_chunks', function (Blueprint $table) {
        $table->id();

        $table->foreignId('knowledge_source_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->unsignedInteger('chunk_index');
        $table->longText('content');
        $table->string('vector_id')->nullable()->unique();

        $table->timestamps();

        $table->unique(['knowledge_source_id', 'chunk_index']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_chunks');
    }
};
