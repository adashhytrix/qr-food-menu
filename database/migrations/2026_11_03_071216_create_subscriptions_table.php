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
           $table->foreignId('restaurant_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('plan_id')
            ->constrained()
            ->restrictOnDelete();

        $table->enum('billing_cycle', ['monthly', 'yearly', 'trial'])
            ->default('monthly');

        $table->decimal('amount', 10, 2)->default(0);

        $table->dateTime('starts_at');
        $table->dateTime('ends_at')->nullable();

        $table->enum('status', ['trial', 'active', 'expired', 'cancelled'])
            ->default('trial');

        $table->timestamp('cancelled_at')->nullable();

        $table->timestamps();

        $table->index(['restaurant_id', 'status']);
        $table->index('ends_at');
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
