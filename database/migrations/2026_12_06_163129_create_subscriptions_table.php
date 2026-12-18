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
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('workspace_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('plan_id')
            ->constrained()
            ->restrictOnDelete();

        $table->string('status')->default('active');

        $table->timestamp('starts_at');
        $table->timestamp('ends_at')->nullable();

        $table->string('payment_provider')->nullable();
        $table->string('provider_subscription_id')->nullable();

        $table->timestamps();

        $table->index(['workspace_id', 'status']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
