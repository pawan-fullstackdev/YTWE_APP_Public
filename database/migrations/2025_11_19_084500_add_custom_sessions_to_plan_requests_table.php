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
        Schema::table('plan_requests', function (Blueprint $table) {
            $table->foreignId('subscription_id')
                ->nullable()
                ->after('plan_id')
                ->constrained('subscriptions')
                ->nullOnDelete();

            $table->unsignedTinyInteger('custom_sessions')
                ->nullable()
                ->after('message');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plan_requests', function (Blueprint $table) {
            $table->dropForeign(['subscription_id']);
            $table->dropColumn(['subscription_id', 'custom_sessions']);
        });
    }
};
