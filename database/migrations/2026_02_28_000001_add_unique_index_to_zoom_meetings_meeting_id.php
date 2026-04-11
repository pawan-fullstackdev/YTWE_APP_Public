<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds a UNIQUE index on zoom_meetings.meeting_id to prevent duplicate
     * Zoom meeting rows from being created by concurrent sync runs.
     * 
     * Root cause: the original migration created meeting_id as a plain string
     * with no uniqueness constraint, so updateOrCreate() was not atomic and
     * two simultaneous syncs could both INSERT the same meeting_id.
     */
    public function up(): void
    {
        // Only add the index if it doesn't already exist (idempotent)
        $indexExists = collect(DB::select("SHOW INDEX FROM zoom_meetings WHERE Key_name = 'zoom_meetings_meeting_id_unique'"))->isNotEmpty();

        if (!$indexExists) {
            Schema::table('zoom_meetings', function (Blueprint $table) {
                $table->unique('meeting_id', 'zoom_meetings_meeting_id_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('zoom_meetings', function (Blueprint $table) {
            $table->dropUnique('zoom_meetings_meeting_id_unique');
        });
    }
};
