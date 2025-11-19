<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('amount')->nullable()->after('razorpay_order_id');
            $table->string('currency', 10)->nullable()->after('amount');
            $table->string('payment_method', 50)->nullable()->after('currency');
            $table->string('error_code')->nullable()->after('captured_at');
            $table->text('error_description')->nullable()->after('error_code');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['amount', 'currency', 'payment_method', 'error_code', 'error_description']);
        });
    }
};
