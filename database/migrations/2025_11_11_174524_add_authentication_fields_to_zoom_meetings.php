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
        Schema::table('zoom_meetings', function (Blueprint $table) {
            if (!Schema::hasColumn('zoom_meetings', 'authentication_required')) {
                $table->boolean('authentication_required')->default(true)->after('settings');
            }
            if (!Schema::hasColumn('zoom_meetings', 'authentication_domains')) {
                $table->json('authentication_domains')->nullable()->after('authentication_required');
            }
            if (!Schema::hasColumn('zoom_meetings', 'waiting_room_enabled')) {
                $table->boolean('waiting_room_enabled')->default(false)->after('authentication_domains');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            $table->dropColumn([
                'authentication_required',
                'authentication_domains',
                'waiting_room_enabled',
            ]);
        });
    }
};
