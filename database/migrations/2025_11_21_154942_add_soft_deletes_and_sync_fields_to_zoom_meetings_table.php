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
            // Add soft deletes
            $table->softDeletes();
            
            // Add sync status tracking
            $table->enum('sync_status', ['synced', 'deleted_on_zoom', 'error'])
                  ->default('synced')
                  ->after('created_by');
            
            // Add last sync timestamp
            $table->timestamp('last_synced_at')
                  ->nullable()
                  ->after('sync_status');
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
            $table->dropSoftDeletes();
            $table->dropColumn(['sync_status', 'last_synced_at']);
        });
    }
};
