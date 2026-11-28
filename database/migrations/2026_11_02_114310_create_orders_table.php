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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
             $table->foreignId('restaurant_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('restaurant_table_id')
            ->nullable()
            ->constrained('restaurant_tables')
            ->nullOnDelete();

        $table->string('order_number')->unique();
        $table->string('customer_name')->nullable();
        $table->string('customer_phone', 20)->nullable();

        $table->decimal('subtotal', 10, 2)->default(0);
        $table->decimal('tax', 10, 2)->default(0);
        $table->decimal('total', 10, 2)->default(0);

        $table->enum('payment_method', ['counter'])
            ->default('counter');

        $table->enum('payment_status', ['pending', 'paid'])
            ->default('pending');

        $table->enum('status', [
            'pending',
            'accepted',
            'preparing',
            'ready',
            'completed',
            'cancelled',
            'served'
        ])->default('pending');

        $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
