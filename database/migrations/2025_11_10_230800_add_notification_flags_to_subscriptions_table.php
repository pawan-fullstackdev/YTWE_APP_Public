<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNotificationFlagsToSubscriptionsTable extends Migration
{
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->boolean('confirmed_sent')->default(false)->after('status');
            $table->boolean('expiry_reminder_sent')->default(false)->after('confirmed_sent'); // 3 days before
            $table->boolean('expired_sent')->default(false)->after('expiry_reminder_sent'); // on expiry
            $table->boolean('post_expiry_2_sent')->default(false)->after('expired_sent'); // 2 days after
            $table->boolean('post_expiry_7_sent')->default(false)->after('post_expiry_2_sent'); // 7 days after
            $table->timestamp('last_unused_reminder_sent_at')->nullable()->after('post_expiry_7_sent'); // weekly unused sessions
        });
    }

    public function down()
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
}
