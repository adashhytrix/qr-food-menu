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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

               $table->foreignId('restaurant_id')
            ->constrained()
            ->cascadeOnDelete();

        // One successful payment per order in this MVP
        $table->foreignId('order_id')
            ->unique()
            ->constrained()
            ->cascadeOnDelete();

        $table->enum('payment_method', ['cash', 'upi']);
        $table->decimal('amount', 10, 2);

        $table->string('reference')->nullable(); // UPI transaction ID
        $table->text('notes')->nullable();
        $table->timestamp('paid_at');
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
