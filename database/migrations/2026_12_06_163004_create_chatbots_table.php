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
    Schema::create('chatbots', function (Blueprint $table) {
        $table->id();

        $table->foreignId('workspace_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('name');
        $table->text('description')->nullable();
        $table->longText('system_prompt')->nullable();
        $table->text('welcome_message')->nullable();

        $table->string('primary_color', 20)->default('#8b5cf6');

        $table->boolean('is_active')->default(true);

        $table->json('settings')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbots');
    }
};
