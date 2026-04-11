<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix: sync_status column was too small for 'pending_attendance' value
     */
    public function up(): void
    {
        // Change sync_status from ENUM to VARCHAR(50) to accommodate longer status values
        DB::statement("ALTER TABLE zoom_meetings MODIFY COLUMN sync_status VARCHAR(50) DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep as VARCHAR, don't revert to ENUM
    }
};
