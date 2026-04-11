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
        Schema::table('users', function (Blueprint $table) {
            $table->integer('current_streak')->default(0)->after('profile_photo_path');
            $table->integer('max_streak')->default(0)->after('current_streak');
            $table->date('last_class_attended_at')->nullable()->after('max_streak');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['current_streak', 'max_streak', 'last_class_attended_at']);
        });
    }
};
