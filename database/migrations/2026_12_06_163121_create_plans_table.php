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
    Schema::create('plans', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->decimal('price', 10, 2)->default(0);

        $table->unsignedInteger('message_limit')->default(1000);
        $table->unsignedInteger('chatbot_limit')->default(1);
        $table->unsignedBigInteger('storage_limit')->default(104857600);

        $table->json('features')->nullable();

        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
