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
            // ✅ Add the participants_count column after the status column
            if (!Schema::hasColumn('zoom_meetings', 'participants_count')) {
                $table->unsignedInteger('participants_count')->default(0)->after('status');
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
            // ✅ Remove the column when rolling back
            if (Schema::hasColumn('zoom_meetings', 'participants_count')) {
                $table->dropColumn('participants_count');
            }
        });
    }
};
