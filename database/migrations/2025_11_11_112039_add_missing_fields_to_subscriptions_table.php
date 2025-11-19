<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('subscriptions', 'remaining_sessions')) {
                $table->integer('remaining_sessions')->default(0);
            }
            if (!Schema::hasColumn('subscriptions', 'confirmed_sent')) {
                $table->boolean('confirmed_sent')->default(false);
                $table->boolean('expiry_reminder_sent')->default(false);
                $table->boolean('expired_sent')->default(false);
                $table->boolean('post_expiry_2_sent')->default(false);
                $table->boolean('post_expiry_7_sent')->default(false);
                $table->timestamp('last_unused_reminder_sent_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'confirmed_sent',
                'expiry_reminder_sent',
                'expired_sent',
                'post_expiry_2_sent',
                'post_expiry_7_sent',
                'last_unused_reminder_sent_at',
            ]);
        });
    }
};
