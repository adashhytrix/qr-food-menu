<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->string('upi_id')->nullable()->after('phone');
            $table->string('upi_qr_code')->nullable()->after('upi_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->default('counter')->change();
        });

        Schema::create('upi_payment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('reference', 255);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('submitted_at');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upi_payment_submissions');

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', ['counter'])->default('counter')->change();
        });

        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn(['upi_id', 'upi_qr_code']);
        });
    }
};
