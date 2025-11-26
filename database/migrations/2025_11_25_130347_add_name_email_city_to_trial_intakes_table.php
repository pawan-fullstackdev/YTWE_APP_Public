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
        Schema::table('trial_intakes', function (Blueprint $table) {
            $table->string('name', 100)->after('user_id')->nullable();
            $table->string('email', 100)->after('name')->nullable();
            $table->string('city', 100)->after('phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trial_intakes', function (Blueprint $table) {
            $table->dropColumn(['name', 'email', 'city']);
        });
    }
};
