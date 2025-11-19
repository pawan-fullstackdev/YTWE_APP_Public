<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            if (!Schema::hasColumn('zoom_meetings', 'uuid')) {
                $table->string('uuid')->nullable()->after('meeting_id');
            }
        });
    }

    public function down()
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            if (Schema::hasColumn('zoom_meetings', 'uuid')) {
                $table->dropColumn('uuid');
            }
        });
    }
};
