<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscription_order_id')->constrained('subscription_orders')->cascadeOnDelete();
            $table->string('razorpay_payment_id')->unique();
            $table->string('razorpay_order_id');
            $table->string('razorpay_signature')->nullable();
            $table->enum('status', ['created', 'authorized', 'captured', 'failed'])->default('created');
            $table->timestamp('captured_at')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();

            $table->index(['razorpay_order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
