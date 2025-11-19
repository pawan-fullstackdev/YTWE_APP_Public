<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->string('razorpay_order_id')->unique();
            $table->unsignedBigInteger('amount');
            $table->string('currency', 10)->default('INR');
            $table->enum('status', ['created', 'processing', 'paid', 'failed', 'cancelled'])->default('created');
            $table->enum('activation_mode', ['queue', 'upgrade'])->default('queue');
            $table->string('receipt')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'plan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_orders');
    }
};
