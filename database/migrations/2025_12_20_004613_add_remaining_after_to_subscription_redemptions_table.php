<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subscription_redemptions', function (Blueprint $table) {
            $table->integer('remaining_after')->nullable()->after('sessions_used');
        });
    }

    public function down()
    {
        Schema::table('subscription_redemptions', function (Blueprint $table) {
            $table->dropColumn('remaining_after');
        });
    }
};
